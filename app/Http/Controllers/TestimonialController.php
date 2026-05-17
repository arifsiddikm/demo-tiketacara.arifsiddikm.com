<?php
// app/Http/Controllers/TestimonialController.php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    /** Form submit testimoni (terpisah dari ulasan/review) */
    public function create(string $orderNumber)
    {
        $order = Order::with('event')
            ->where('order_number', $orderNumber)
            ->where('status', 'completed')
            ->firstOrFail();

        // Check access
        if (auth()->check()) {
            if ($order->user_id !== auth()->id() && $order->buyer_email !== auth()->user()->email) {
                abort(403);
            }
        }

        $existing = Testimonial::where('order_id', $order->id)->first();

        return view('testimonials.create', compact('order', 'existing'));
    }

    /** Store testimoni */
    public function store(Request $request)
    {
        $request->validate([
            'order_number' => 'required|exists:orders,order_number',
            'rating'       => 'required|integer|min:1|max:5',
            'content'      => 'required|string|min:15|max:500',
        ]);

        $order = Order::where('order_number', $request->order_number)
            ->where('status', 'completed')
            ->firstOrFail();

        if (Testimonial::where('order_id', $order->id)->exists()) {
            return back()->with('error', 'Anda sudah memberikan testimoni untuk pesanan ini.');
        }

        Testimonial::create([
            'order_id'       => $order->id,
            'event_id'       => $order->event_id,
            'user_id'        => auth()->id(),
            'name'           => $order->buyer_name,
            'reviewer_email' => $order->buyer_email,
            'title'          => 'Peserta Event',
            'rating'         => $request->rating,
            'content'        => $request->content,
            'status'         => 'pending',
            'is_active'      => false,
        ]);

        return redirect()->route('checkout.finish', $order->order_number)
            ->with('success', '🙌 Testimoni berhasil dikirim! Akan tampil di homepage setelah disetujui admin.');
    }
}
