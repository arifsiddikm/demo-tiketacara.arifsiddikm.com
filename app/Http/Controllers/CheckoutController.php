<?php
// app/Http/Controllers/CheckoutController.php
namespace App\Http\Controllers;

use App\Models\Attendee;
use App\Models\BankAccount;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Services\EmailService;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(
        private EmailService  $emailService,
        private QrCodeService $qrCodeService,
    ) {}

    public function index(Request $request, string $eventSlug)
    {
        $event = Event::with(['tickets' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
            ->where('slug', $eventSlug)
            ->where('status', 'published')
            ->firstOrFail();

        $bankAccounts = BankAccount::where('is_active', true)->orderBy('sort_order')->get();

        return view('checkout.index', compact('event', 'bankAccounts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'event_id'         => 'required|exists:events,id',
            'ticket_id'        => 'required|exists:tickets,id',
            'quantity'         => 'required|integer|min:1|max:10',
            'buyer_name'       => 'required|string|max:255',
            'buyer_email'      => 'required|email',
            'buyer_phone'      => 'nullable|string|max:20',
            'payment_method'   => 'required|in:midtrans,bank_transfer',
            'bank_account_id'  => 'nullable|exists:bank_accounts,id',
            'attendee_names'   => 'nullable|array',
            'attendee_names.*' => 'nullable|string|max:255',
        ]);

        $ticket = Ticket::with('event')->findOrFail($request->ticket_id);
        $event  = Event::findOrFail($request->event_id);

        // Check ticket availability
        if (!$ticket->isAvailable()) {
            return back()->with('error', 'Maaf, tiket ini sudah tidak tersedia atau sudah habis.')->withInput();
        }
        if ($ticket->available < $request->quantity) {
            return back()->with('error', "Maaf, tiket tersisa hanya {$ticket->available} buah.")->withInput();
        }

        DB::beginTransaction();
        try {
            $subtotal    = $ticket->price * $request->quantity;
            $orderNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6));

            $order = Order::create([
                'order_number'    => $orderNumber,
                'user_id'         => auth()->id(),
                'event_id'        => $event->id,
                'bank_account_id' => $request->payment_method === 'bank_transfer' ? $request->bank_account_id : null,
                'buyer_name'      => $request->buyer_name,
                'buyer_email'     => $request->buyer_email,
                'buyer_phone'     => $request->buyer_phone,
                'payment_method'  => $request->payment_method,
                'subtotal'        => $subtotal,
                'tax'             => 0,
                'total'           => $subtotal,
                'status'          => 'waiting_payment',
            ]);

            $orderItem = OrderItem::create([
                'order_id'    => $order->id,
                'ticket_id'   => $ticket->id,
                'ticket_name' => $ticket->name,
                'event_title' => $event->title,
                'price'       => $ticket->price,
                'quantity'    => $request->quantity,
                'subtotal'    => $subtotal,
            ]);

            // Create attendees with QR codes
            $attendeeNames = $request->input('attendee_names', []);
            for ($i = 0; $i < $request->quantity; $i++) {
                $qrCode = 'TA-' . strtoupper(Str::random(12));
                // Use provided name or fallback to buyer name
                $attendeeName = !empty($attendeeNames[$i]) ? $attendeeNames[$i] : $request->buyer_name . ($i > 0 ? ' (' . ($i + 1) . ')' : '');
                $attendee = Attendee::create([
                    'order_id'      => $order->id,
                    'order_item_id' => $orderItem->id,
                    'ticket_id'     => $ticket->id,
                    'event_id'      => $event->id,
                    'name'          => $attendeeName,
                    'email'         => $request->buyer_email,
                    'phone'         => $request->buyer_phone,
                    'qr_code'       => $qrCode,
                ]);
                $this->qrCodeService->generateForAttendee($attendee);
            }

            // Increment ticket sold count (reserve)
            $ticket->increment('sold', $request->quantity);

            DB::commit();

            // Send emails
            try {
                $this->emailService->sendOrderReceived($order->fresh(['items', 'event', 'attendees']));
                $this->emailService->sendNewOrderToAdmin($order->fresh(['items', 'event']));
            } catch (\Throwable $e) {
                Log::warning('Email order received gagal: ' . $e->getMessage());
            }

            return redirect()->route('payment.show', $order->order_number)
                ->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout error: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.')->withInput();
        }
    }

    public function finish(string $orderNumber)
    {
        $order = Order::with(['items', 'event', 'attendees.ticket'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('checkout.finish', compact('order'));
    }

    public function myOrders(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('info', 'Login dulu untuk melihat pesanan Anda.');
        }

        $orders = Order::with(['event', 'items'])
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('checkout.my-orders', compact('orders'));
    }

    public function orderDetail(string $orderNumber)
    {
        $order = Order::with(['event', 'items', 'attendees.ticket', 'bankAccount'])
            ->where('order_number', $orderNumber)
            ->where(function($q) {
                $q->where('user_id', auth()->id())
                  ->orWhere('buyer_email', auth()->user()?->email);
            })
            ->firstOrFail();

        return view('checkout.order-detail', compact('order'));
    }
}
