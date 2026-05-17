<?php
// app/Http/Controllers/ReviewController.php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** Show form to write review */
    public function create(string $orderNumber)
    {
        $order = Order::with(['event', 'items'])
            ->where('order_number', $orderNumber)
            ->where('status', 'completed')
            ->firstOrFail();

        // Must be the buyer
        if (auth()->check()) {
            if ($order->user_id !== auth()->id() && $order->buyer_email !== auth()->user()->email) {
                abort(403, 'Anda tidak memiliki akses ke pesanan ini.');
            }
        }

        // Check if already reviewed
        $existing = Review::where('order_id', $order->id)->first();

        return view('reviews.create', compact('order', 'existing'));
    }

    /** Store review */
    public function store(Request $request)
    {
        $request->validate([
            'order_number' => 'required|exists:orders,order_number',
            'rating'       => 'required|integer|min:1|max:5',
            'content'      => 'required|string|min:10|max:1000',
        ]);

        $order = Order::where('order_number', $request->order_number)
            ->where('status', 'completed')
            ->firstOrFail();

        // Check duplicate
        if (Review::where('order_id', $order->id)->exists()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        Review::create([
            'order_id'       => $order->id,
            'event_id'       => $order->event_id,
            'user_id'        => auth()->id(),
            'reviewer_name'  => $order->buyer_name,
            'reviewer_email' => $order->buyer_email,
            'rating'         => $request->rating,
            'content'        => $request->content,
            'status'         => 'pending',
        ]);

        return redirect()->route('checkout.finish', $order->order_number)
            ->with('success', 'Ulasan berhasil dikirim! Menunggu persetujuan admin sebelum ditampilkan.');
    }
}
