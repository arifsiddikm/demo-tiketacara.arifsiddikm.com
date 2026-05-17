<?php
// app/Http/Controllers/PaymentController.php
namespace App\Http\Controllers;

use App\Models\BankAccount;
use App\Models\Order;
use App\Services\EmailService;
use App\Services\MidtransService;
use App\Services\QrCodeService;
use App\Services\TicketPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(
        private MidtransService  $midtransService,
        private EmailService     $emailService,
        private QrCodeService    $qrCodeService,
        private TicketPdfService $ticketPdfService,
    ) {}

    public function show(string $orderNumber)
    {
        $order = Order::with(['items', 'event', 'bankAccount', 'attendees'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $clientKey    = config('midtrans.client_key');
        $snapJsUrl    = config('midtrans.snap_js_url');
        $bankAccounts = BankAccount::where('is_active', true)->orderBy('sort_order')->get();
        $waAdmin      = 'https://wa.me/' . config('midtrans.admin_whatsapp') . '?text=' . urlencode(
            "Halo Admin TiketAcara, saya ingin konfirmasi pembayaran order {$order->order_number} atas nama {$order->buyer_name}"
        );

        return view('payment.show', compact('order', 'clientKey', 'snapJsUrl', 'bankAccounts', 'waAdmin'));
    }

    public function requestSnapToken(Request $request)
    {
        $request->validate(['order_number' => 'required|string|exists:orders,order_number']);
        $order = Order::with('items')->where('order_number', $request->order_number)->firstOrFail();

        if (!in_array($order->status, ['waiting_payment', 'pending'])) {
            return response()->json(['success' => false, 'message' => 'Status order tidak valid.'], 422);
        }

        if ($order->snap_token && $order->status === 'waiting_payment') {
            return response()->json(['success' => true, 'snap_token' => $order->snap_token, 'order_id' => $order->midtrans_order_id]);
        }

        $result = $this->midtransService->requestSnapToken($order);
        if (!$result['success']) {
            return response()->json(['success' => false, 'message' => $result['message']], 500);
        }

        $order->update(['snap_token' => $result['snap_token'], 'midtrans_order_id' => $result['midtrans_order_id']]);
        return response()->json(['success' => true, 'snap_token' => $result['snap_token'], 'order_id' => $result['midtrans_order_id']]);
    }

    public function callback(Request $request)
    {
        $key = $request->input('key', '');
        if ($key !== config('midtrans.callback_key')) {
            Log::warning('Midtrans callback: invalid key');
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $transactionStatus = $request->input('transaction_status', '');
        $paymentType       = $request->input('payment_type', '');
        $midtransOrderId   = $request->input('order_id', '');

        if (!$transactionStatus || !$midtransOrderId) {
            return response()->json(['success' => false, 'message' => 'Parameter tidak lengkap'], 422);
        }

        $order = Order::with('items')->where('midtrans_order_id', $midtransOrderId)->first();
        if (!$order) return response()->json(['success' => false, 'message' => 'Order tidak ditemukan'], 404);

        switch ($transactionStatus) {
            case 'settlement':
            case 'capture':
                if ($order->status === 'completed') return response()->json(['success' => true, 'message' => 'Sudah diproses']);
                DB::beginTransaction();
                try {
                    $order->update(['status' => 'completed', 'payment_type' => $paymentType, 'paid_at' => now(), 'completed_at' => now()]);
                    DB::commit();
                    $this->sendSuccessEmail($order);
                } catch (\Exception $e) {
                    DB::rollBack();
                    return response()->json(['success' => false, 'message' => 'DB error'], 500);
                }
                return response()->json(['success' => true, 'message' => 'Pembayaran berhasil dikonfirmasi']);

            case 'pending':
                $order->update(['status' => 'processing', 'payment_type' => $paymentType]);
                return response()->json(['success' => true, 'message' => 'On-progress']);

            case 'deny':
            case 'cancel':
                $order->update(['status' => 'failed']);
                return response()->json(['success' => true, 'message' => 'Dibatalkan']);

            case 'expire':
                $order->update(['status' => 'expired']);
                return response()->json(['success' => true, 'message' => 'Kadaluarsa']);

            default:
                return response()->json(['success' => true, 'message' => 'Status tidak dikenal']);
        }
    }

    public function midtransSuccess(Request $request)
    {
        $orderId   = $request->input('order_id', '');
        $snapToken = $request->input('snap_token', '');

        $order = Order::with('items')
            ->when($orderId,   fn($q) => $q->where('midtrans_order_id', $orderId))
            ->when(!$orderId && $snapToken, fn($q) => $q->where('snap_token', $snapToken))
            ->first();

        if (!$order) return response()->json(['success' => false, 'message' => 'Order tidak ditemukan'], 404);

        if ($order->status === 'completed') {
            return response()->json(['success' => true, 'already' => true, 'redirect_to' => route('checkout.finish', $order->order_number)]);
        }

        DB::beginTransaction();
        try {
            $order->update(['status' => 'completed', 'paid_at' => now(), 'completed_at' => now()]);
            DB::commit();
            $this->sendSuccessEmail($order);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'DB error'], 500);
        }

        return response()->json(['success' => true, 'redirect_to' => route('checkout.finish', $order->order_number)]);
    }

    public function finish(Request $request)
    {
        $midtransOrderId = $request->query('order_id', '');
        if (!$midtransOrderId) return redirect()->route('home');
        $order = Order::where('midtrans_order_id', $midtransOrderId)->first();
        if (!$order) return redirect()->route('home')->with('error', 'Order tidak ditemukan.');
        return redirect()->route('checkout.finish', $order->order_number);
    }

    /**
     * Upload bukti transfer (by customer OR admin)
     */
    public function uploadProof(Request $request)
    {
        $request->validate([
            'order_number' => 'required|exists:orders,order_number',
            'proof'        => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $order = Order::where('order_number', $request->order_number)->firstOrFail();

        if ($order->payment_method !== 'bank_transfer') {
            return response()->json(['success' => false, 'message' => 'Order ini bukan transfer bank.'], 422);
        }

        if (!in_array($order->status, ['waiting_payment', 'processing', 'pending'])) {
            return response()->json(['success' => false, 'message' => 'Status order tidak valid untuk upload bukti.'], 422);
        }

        $proofPath = $request->file('proof')->store('transfer-proofs', 'public');
        $autoConfirm = $request->boolean('auto_confirm', false);

        if ($autoConfirm) {
            // Admin confirm immediately
            $order->update([
                'transfer_proof' => $proofPath,
                'status'         => 'completed',
                'paid_at'        => now(),
                'completed_at'   => now(),
            ]);
            $this->sendSuccessEmail($order);
            return response()->json(['success' => true, 'message' => 'Bukti transfer diupload dan pesanan berhasil dikonfirmasi! Email tiket dikirim ke pembeli.']);
        } else {
            $order->update(['transfer_proof' => $proofPath, 'status' => 'processing']);
            try {
                $this->emailService->sendTransferProofNotification($order->fresh(['items', 'event']));
            } catch (\Throwable $e) {
                Log::warning('Email TF notif: ' . $e->getMessage());
            }
            return response()->json(['success' => true, 'message' => 'Bukti transfer berhasil diupload! Admin akan memverifikasi dalam 1x24 jam.']);
        }
    }

    /**
     * Download PDF tiket
     */
    public function downloadTicketPdf(string $orderNumber)
    {
        $order = Order::with(['items', 'event', 'attendees.ticket'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if (!in_array($order->status, ['completed', 'paid'])) {
            abort(403, 'Pembayaran belum dikonfirmasi.');
        }

        return $this->ticketPdfService->download($order);
    }

    /**
     * Helper: generate QR + send success email
     */
    private function sendSuccessEmail(Order $order): void
    {
        try {
            set_time_limit(120);
            $fresh = $order->fresh(['items', 'event', 'attendees.ticket']);
            // Generate QR images if not yet
            foreach ($fresh->attendees as $att) {
                if (!$att->qr_image) $this->qrCodeService->generateForAttendee($att);
            }
            $this->emailService->sendPaymentSuccess($fresh);
        } catch (\Throwable $e) {
            Log::warning('sendSuccessEmail failed: ' . $e->getMessage());
        }
    }
}
