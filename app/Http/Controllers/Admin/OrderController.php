<?php
// app/Http/Controllers/Admin/OrderController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function __construct(private EmailService $emailService) {}

    public function index(Request $request)
    {
        $query = Order::with(['event', 'items']);

        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->q . '%')
                  ->orWhere('buyer_name', 'like', '%' . $request->q . '%')
                  ->orWhere('buyer_email', 'like', '%' . $request->q . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        $orders = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['event', 'items', 'attendees.ticket', 'bankAccount', 'user']);
        return view('admin.orders.show', compact('order'));
    }

    public function confirm(Order $order)
    {
        if (!in_array($order->status, ['waiting_payment', 'processing'])) {
            return back()->with('error', 'Status order tidak dapat dikonfirmasi.');
        }

        $order->update([
            'status'       => 'completed',
            'paid_at'      => now(),
            'completed_at' => now(),
        ]);

        try {
            $this->emailService->sendPaymentSuccess($order->fresh(['items', 'event', 'attendees']));
        } catch (\Throwable $e) {
            \Log::warning('Email confirm gagal: ' . $e->getMessage());
        }

        return back()->with('success', 'Pembayaran order ' . $order->order_number . ' berhasil dikonfirmasi!');
    }

    public function confirmAjax(Request $request, Order $order)
    {
        if (!in_array($order->status, ['waiting_payment', 'processing'])) {
            return response()->json(['success' => false, 'message' => 'Status order tidak dapat dikonfirmasi.']);
        }

        $order->update([
            'status'       => 'completed',
            'paid_at'      => now(),
            'completed_at' => now(),
        ]);

        try {
            $this->emailService->sendPaymentSuccess($order->fresh(['items', 'event', 'attendees']));
        } catch (\Throwable $e) {}

        return response()->json(['success' => true, 'message' => 'Pembayaran dikonfirmasi!', 'new_status' => 'completed']);
    }

    public function cancel(Order $order)
    {
        $order->update(['status' => 'cancelled']);
        return back()->with('success', 'Order ' . $order->order_number . ' dibatalkan.');
    }

    public function viewProof(Order $order)
    {
        if (!$order->transfer_proof) abort(404);
        return response()->file(Storage::disk('public')->path($order->transfer_proof));
    }
}
