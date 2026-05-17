<?php
// app/Http/Controllers/EventController.php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Review;

class EventController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $query = Event::with(['category', 'tickets'])
            ->where('status', 'published')
            ->where('is_active', true);

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }
        if ($request->filled('price_min')) {
            $query->whereHas('tickets', fn($q) => $q->where('price', '>=', $request->price_min));
        }
        if ($request->filled('price_max')) {
            $query->whereHas('tickets', fn($q) => $q->where('price', '<=', $request->price_max));
        }
        if ($request->filled('sort')) {
            match($request->sort) {
                'newest'    => $query->orderByDesc('created_at'),
                'soonest'   => $query->orderBy('event_start'),
                'cheapest'  => $query->orderBy('id'), // simplified
                default     => $query->orderByDesc('created_at'),
            };
        } else {
            $query->orderByDesc('is_featured')->orderBy('event_start');
        }

        $events     = $query->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->withCount(['events' => fn($q) => $q->where('status', 'published')])->get();
        $cities     = Event::where('status', 'published')->distinct()->pluck('city');

        return view('events.index', compact('events', 'categories', 'cities'));
    }

    public function show(string $slug)
    {
        $event = Event::with(['category', 'tickets', 'speakers'])
            ->where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Load approved user reviews for this event
        $reviews = Review::with('order')
            ->where('event_id', $event->id)
            ->where('status', 'approved')
            ->orderByDesc('approved_at')
            ->take(10)
            ->get();

        $reviewStats = [
            'count' => $reviews->count(),
            'avg'   => $reviews->count() ? round($reviews->avg('rating'), 1) : 0,
        ];

        $relatedEvents = Event::with(['category', 'tickets'])
            ->where('category_id', $event->category_id)
            ->where('id', '!=', $event->id)
            ->where('status', 'published')
            ->take(4)
            ->get();

        return view('events.show', compact('event', 'reviews', 'reviewStats', 'relatedEvents'));
    }
}
