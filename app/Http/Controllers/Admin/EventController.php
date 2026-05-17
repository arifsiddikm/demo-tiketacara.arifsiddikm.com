<?php
// app/Http/Controllers/Admin/EventController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Models\Speaker;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::with(['category'])->withCount('orders');
        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $events     = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        $categories = Category::where('is_active', true)->get();
        return view('admin.events.index', compact('events', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('admin.events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'title'          => 'required|string|max:255',
            'description'    => 'required',
            'city'           => 'required|string|max:100',
            'province'       => 'nullable|string|max:100',
            'address'        => 'required|string',
            'venue_name'     => 'required|string|max:255',
            'event_start'    => 'required|date',
            'event_end'      => 'required|date|after:event_start',
            'organizer_name' => 'nullable|string|max:255',
            'max_attendees'  => 'nullable|integer|min:0',
            'status'         => 'required|in:draft,published,cancelled',
            'is_featured'    => 'nullable|boolean',
            'tags'           => 'nullable|string',
            'thumbnail'      => 'nullable|image|max:2048',
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . time();
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('events', 'public');
        }

        $event = Event::create($data);

        // Handle speakers
        if ($request->filled('speaker_names')) {
            foreach ($request->speaker_names as $i => $name) {
                if (empty($name)) continue;
                $speakerData = [
                    'event_id'   => $event->id,
                    'name'       => $name,
                    'title'      => $request->speaker_titles[$i] ?? '',
                    'bio'        => $request->speaker_bios[$i] ?? '',
                    'sort_order' => $i,
                ];
                if (!empty($request->file('speaker_photos')[$i])) {
                    $speakerData['photo'] = $request->file('speaker_photos')[$i]->store('speakers', 'public');
                }
                Speaker::create($speakerData);
            }
        }

        // Handle tickets
        if ($request->filled('ticket_names')) {
            foreach ($request->ticket_names as $i => $name) {
                if (empty($name)) continue;
                Ticket::create([
                    'event_id'      => $event->id,
                    'name'          => $name,
                    'description'   => $request->ticket_descriptions[$i] ?? '',
                    'price'         => $request->ticket_prices[$i] ?? 0,
                    'quota'         => $request->ticket_quotas[$i] ?? 100,
                    'sale_start'    => $request->ticket_sale_starts[$i],
                    'sale_end'      => $request->ticket_sale_ends[$i],
                    'type'          => $request->ticket_types[$i] ?? 'regular',
                    'max_per_order' => $request->ticket_max_per_orders[$i] ?? 10,
                    'sort_order'    => $i,
                    'is_active'     => true,
                ]);
            }
        }

        return redirect()->route('admin.events.index')
            ->with('success', 'Event "' . $event->title . '" berhasil dibuat!');
    }

    public function edit(Event $event)
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $event->load(['tickets', 'speakers']);
        return view('admin.events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'category_id'    => 'required|exists:categories,id',
            'title'          => 'required|string|max:255',
            'description'    => 'required',
            'city'           => 'required|string|max:100',
            'province'       => 'nullable|string|max:100',
            'address'        => 'required|string',
            'venue_name'     => 'required|string|max:255',
            'event_start'    => 'required|date',
            'event_end'      => 'required|date|after:event_start',
            'organizer_name' => 'nullable|string|max:255',
            'max_attendees'  => 'nullable|integer|min:0',
            'status'         => 'required|in:draft,published,cancelled,completed',
            'is_featured'    => 'nullable|boolean',
            'tags'           => 'nullable|string',
            'thumbnail'      => 'nullable|image|max:2048',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            if ($event->thumbnail) Storage::disk('public')->delete($event->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('events', 'public');
        }

        $event->update($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event "' . $event->title . '" berhasil diupdate!');
    }

    public function destroy(Event $event)
    {
        if ($event->thumbnail) Storage::disk('public')->delete($event->thumbnail);
        $event->delete();
        return redirect()->route('admin.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }

    public function show(Event $event)
    {
        $event->load(['category', 'tickets', 'speakers', 'orders.items']);
        $stats = [
            'total_orders'   => $event->orders->count(),
            'completed'      => $event->orders->where('status', 'completed')->count(),
            'total_revenue'  => $event->orders->where('status', 'completed')->sum('total'),
            'total_attendees'=> $event->attendees()->where('is_attended', true)->count(),
        ];
        return view('admin.events.show', compact('event', 'stats'));
    }
}
