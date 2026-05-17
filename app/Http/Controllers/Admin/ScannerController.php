<?php
// app/Http/Controllers/Admin/ScannerController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendee;
use App\Models\Event;
use Illuminate\Http\Request;

class ScannerController extends Controller
{
    public function index()
    {
        $events = Event::where('status', 'published')
            ->orderBy('event_start')
            ->get();
        return view('admin.scanner', compact('events'));
    }

    public function scan(Request $request)
    {
        $request->validate(['qr_code' => 'required|string']);

        $attendee = Attendee::with(['event', 'ticket', 'order'])
            ->where('qr_code', $request->qr_code)
            ->first();

        if (!$attendee) {
            return response()->json([
                'success' => false,
                'status'  => 'not_found',
                'message' => '❌ QR Code tidak ditemukan dalam sistem.',
            ]);
        }

        if ($attendee->order->status !== 'completed') {
            return response()->json([
                'success' => false,
                'status'  => 'unpaid',
                'message' => '⚠️ Pembayaran belum dikonfirmasi. Status: ' . $attendee->order->status_label,
                'attendee'=> $attendee,
            ]);
        }

        if ($attendee->is_attended) {
            return response()->json([
                'success'  => false,
                'status'   => 'already_attended',
                'message'  => '⚠️ Tiket ini sudah digunakan untuk absensi pada ' . $attendee->attended_at?->format('d M Y H:i'),
                'attendee' => $attendee->load(['event', 'ticket']),
            ]);
        }

        // Check event filter
        if ($request->filled('event_id') && $attendee->event_id != $request->event_id) {
            return response()->json([
                'success' => false,
                'status'  => 'wrong_event',
                'message' => '❌ Tiket ini untuk event: ' . $attendee->event->title,
            ]);
        }

        $attendee->update([
            'is_attended' => true,
            'attended_at' => now(),
        ]);

        return response()->json([
            'success'  => true,
            'status'   => 'success',
            'message'  => '✅ Absensi berhasil dicatat!',
            'attendee' => $attendee->load(['event', 'ticket']),
        ]);
    }

    public function attendees(Request $request)
    {
        $query = Attendee::with(['event', 'ticket', 'order']);

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }
        if ($request->filled('status')) {
            $query->where('is_attended', $request->status === 'attended');
        }
        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->q . '%')
                  ->orWhere('email', 'like', '%' . $request->q . '%')
                  ->orWhere('qr_code', 'like', '%' . $request->q . '%');
            });
        }

        $attendees = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $events = Event::orderBy('event_start')->get();

        return view('admin.attendees', compact('attendees', 'events'));
    }
}
