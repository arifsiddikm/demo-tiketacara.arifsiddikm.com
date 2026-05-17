<?php
// database/seeders/OrderSeeder.php
namespace Database\Seeders;

use App\Models\Attendee;
use App\Models\BankAccount;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $events      = Event::with('tickets')->where('status', 'published')->get();
        $bankAccount = BankAccount::where('is_active', true)->first();
        $demoUser    = User::where('email', 'demo@tiketacara.com')->first();
        $otherUsers  = User::where('role', 'user')->where('email', '!=', 'demo@tiketacara.com')->get();

        if ($events->isEmpty()) {
            $this->command->warn('No events found. Run EventSeeder first.');
            return;
        }

        // ── Pesanan untuk USER DEMO ────────────────────────────────────────────
        // 5 pesanan dengan berbagai status agar terlihat variatif di dashboard user
        if ($demoUser) {
            $demoOrders = [
                [
                    'event_index' => 0, // Indonesia Digital Summit
                    'ticket_index' => 1, // Regular
                    'quantity' => 2,
                    'status' => 'completed',
                    'payment_method' => 'midtrans',
                    'days_ago' => 45,
                ],
                [
                    'event_index' => 2, // Workshop Full-Stack
                    'ticket_index' => 0, // Standard
                    'quantity' => 1,
                    'status' => 'completed',
                    'payment_method' => 'bank_transfer',
                    'days_ago' => 30,
                ],
                [
                    'event_index' => 5, // AI Conference
                    'ticket_index' => 0, // Standard
                    'quantity' => 1,
                    'status' => 'processing', // sudah upload bukti, menunggu konfirmasi
                    'payment_method' => 'bank_transfer',
                    'days_ago' => 2,
                ],
                [
                    'event_index' => 14, // Stand-up Comedy
                    'ticket_index' => 0, // Reguler
                    'quantity' => 3,
                    'status' => 'waiting_payment',
                    'payment_method' => 'midtrans',
                    'days_ago' => 0,
                ],
                [
                    'event_index' => 7, // Business Summit Bali
                    'ticket_index' => 0, // General
                    'quantity' => 1,
                    'status' => 'completed',
                    'payment_method' => 'midtrans',
                    'days_ago' => 60,
                ],
            ];

            foreach ($demoOrders as $i => $od) {
                $event = $events->get($od['event_index'] % $events->count());
                $ticket = $event->tickets->get($od['ticket_index'] % max(1, $event->tickets->count()));
                if (!$ticket) continue;

                $qty      = $od['quantity'];
                $subtotal = $ticket->price * $qty;
                $tax      = 0;
                $total    = $subtotal + $tax;

                $order = Order::create([
                    'order_number'   => 'INV-DEMO-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                    'user_id'        => $demoUser->id,
                    'event_id'       => $event->id,
                    'bank_account_id'=> $od['payment_method'] === 'bank_transfer' ? ($bankAccount?->id) : null,
                    'buyer_name'     => $demoUser->name,
                    'buyer_email'    => $demoUser->email,
                    'buyer_phone'    => $demoUser->phone ?? '6281234567890',
                    'payment_method' => $od['payment_method'],
                    'subtotal'       => $subtotal,
                    'tax'            => $tax,
                    'total'          => $total,
                    'status'         => $od['status'],
                    'snap_token'     => $od['payment_method'] === 'midtrans' ? 'snap-' . Str::random(20) : null,
                    'midtrans_order_id' => $od['payment_method'] === 'midtrans'
                        ? 'TIKETACARA-INV-DEMO-' . str_pad($i+1, 4, '0', STR_PAD_LEFT) . '-' . time()
                        : null,
                    'transfer_proof' => $od['status'] === 'processing' ? 'proofs/dummy_proof.jpg' : null,
                    'paid_at'        => in_array($od['status'], ['completed', 'processing'])
                        ? now()->subDays($od['days_ago'])->addHours(2)
                        : null,
                    'completed_at'   => $od['status'] === 'completed'
                        ? now()->subDays($od['days_ago'])->addHours(6)
                        : null,
                    'created_at'     => now()->subDays($od['days_ago']),
                    'updated_at'     => now()->subDays(max(0, $od['days_ago'] - 1)),
                ]);

                // OrderItem
                $orderItem = OrderItem::create([
                    'order_id'    => $order->id,
                    'ticket_id'   => $ticket->id,
                    'ticket_name' => $ticket->name,
                    'event_title' => $event->title,
                    'price'       => $ticket->price,
                    'quantity'    => $qty,
                    'subtotal'    => $subtotal,
                ]);

                // Attendees (QR code) — hanya untuk completed
                if ($od['status'] === 'completed') {
                    for ($a = 0; $a < $qty; $a++) {
                        Attendee::create([
                            'order_id'      => $order->id,
                            'order_item_id' => $orderItem->id,
                            'ticket_id'     => $ticket->id,
                            'event_id'      => $event->id,
                            'name'          => $demoUser->name . ($qty > 1 ? ' #' . ($a + 1) : ''),
                            'email'         => $demoUser->email,
                            'phone'         => $demoUser->phone ?? '6281234567890',
                            'qr_code'       => 'QR-' . strtoupper(Str::random(12)),
                            'qr_image'      => null,
                            'is_attended'   => $a === 0, // attendee pertama sudah check-in
                            'attended_at'   => $a === 0 ? now()->subDays($od['days_ago'])->addHours(8) : null,
                        ]);
                    }
                }
            }
            $this->command->info('✅ Demo user orders: ' . count($demoOrders) . ' orders created.');
        }

        // ── Pesanan DUMMY (random users + guest) ──────────────────────────────
        $buyers = [
            ['name' => 'Rizky Firmansyah',  'email' => 'rizky.firmansyah@gmail.com',  'phone' => '6281111111111'],
            ['name' => 'Siti Nurhaliza',     'email' => 'siti.nurhaliza@gmail.com',     'phone' => '6282222222222'],
            ['name' => 'Budi Santoso',       'email' => 'budi.santoso@gmail.com',       'phone' => '6283333333333'],
            ['name' => 'Dewi Rahayu',        'email' => 'dewi.rahayu@gmail.com',        'phone' => '6284444444444'],
            ['name' => 'Andi Wijaya',        'email' => 'andi.wijaya@gmail.com',        'phone' => '6285555555555'],
            ['name' => 'Nur Indah Lestari',  'email' => 'nurindah.lestari@gmail.com',   'phone' => '6286666666666'],
            ['name' => 'Fajar Nugroho',      'email' => 'fajar.nugroho@gmail.com',      'phone' => '6287777777777'],
            ['name' => 'Kartika Sari',       'email' => 'kartika.sari@gmail.com',       'phone' => '6288888888888'],
            ['name' => 'Hendra Kusuma',      'email' => 'hendra.kusuma@gmail.com',      'phone' => '6289999999999'],
            ['name' => 'Mira Octavia',       'email' => 'mira.octavia@gmail.com',       'phone' => '6280000000001'],
            ['name' => 'Yoga Pratama',       'email' => 'yoga.pratama@gmail.com',       'phone' => '6280000000002'],
            ['name' => 'Fitri Handayani',    'email' => 'fitri.handayani@gmail.com',    'phone' => '6280000000003'],
            ['name' => 'Reza Aditya',        'email' => 'reza.aditya@gmail.com',        'phone' => '6280000000004'],
            ['name' => 'Laila Maharani',     'email' => 'laila.maharani@gmail.com',     'phone' => '6280000000005'],
            ['name' => 'Galih Wicaksono',    'email' => 'galih.wicaksono@gmail.com',    'phone' => '6280000000006'],
        ];

        $statuses = ['completed', 'completed', 'completed', 'processing', 'waiting_payment', 'failed', 'expired'];
        $methods  = ['midtrans', 'midtrans', 'bank_transfer'];

        $orderCount = 0;

        for ($i = 0; $i < 35; $i++) {
            $event   = $events->random();
            $ticket  = $event->tickets->where('is_active', true)->random();
            if (!$ticket) continue;

            $buyer   = $buyers[$i % count($buyers)];
            $status  = $statuses[$i % count($statuses)];
            $method  = $methods[$i % count($methods)];
            $qty     = rand(1, 3);
            $daysAgo = rand(1, 90);

            // Cari user jika ada
            $user = $otherUsers->where('email', $buyer['email'])->first();

            $subtotal = $ticket->price * $qty;
            $total    = $subtotal;

            $order = Order::create([
                'order_number'   => 'INV-' . strtoupper(Str::random(3)) . '-' . str_pad($i + 100, 4, '0', STR_PAD_LEFT),
                'user_id'        => $user?->id,
                'event_id'       => $event->id,
                'bank_account_id'=> $method === 'bank_transfer' ? ($bankAccount?->id) : null,
                'buyer_name'     => $buyer['name'],
                'buyer_email'    => $buyer['email'],
                'buyer_phone'    => $buyer['phone'],
                'payment_method' => $method,
                'subtotal'       => $subtotal,
                'tax'            => 0,
                'total'          => $total,
                'status'         => $status,
                'snap_token'     => $method === 'midtrans' ? 'snap-' . Str::random(20) : null,
                'midtrans_order_id' => $method === 'midtrans'
                    ? 'TIKETACARA-' . strtoupper(Str::random(8)) . '-' . time()
                    : null,
                'transfer_proof' => ($status === 'processing' && $method === 'bank_transfer') ? 'proofs/dummy.jpg' : null,
                'paid_at'        => in_array($status, ['completed', 'processing'])
                    ? now()->subDays($daysAgo)->addHours(rand(1, 5))
                    : null,
                'completed_at'   => $status === 'completed'
                    ? now()->subDays($daysAgo)->addHours(rand(6, 12))
                    : null,
                'created_at'     => now()->subDays($daysAgo),
                'updated_at'     => now()->subDays(max(0, $daysAgo - rand(0, 3))),
            ]);

            $orderItem = OrderItem::create([
                'order_id'    => $order->id,
                'ticket_id'   => $ticket->id,
                'ticket_name' => $ticket->name,
                'event_title' => $event->title,
                'price'       => $ticket->price,
                'quantity'    => $qty,
                'subtotal'    => $subtotal,
            ]);

            // Attendees untuk completed orders
            if ($status === 'completed') {
                for ($a = 0; $a < $qty; $a++) {
                    Attendee::create([
                        'order_id'      => $order->id,
                        'order_item_id' => $orderItem->id,
                        'ticket_id'     => $ticket->id,
                        'event_id'      => $event->id,
                        'name'          => $buyer['name'] . ($qty > 1 ? ' #' . ($a + 1) : ''),
                        'email'         => $buyer['email'],
                        'phone'         => $buyer['phone'],
                        'qr_code'       => 'QR-' . strtoupper(Str::random(12)),
                        'qr_image'      => null,
                        'is_attended'   => (bool) rand(0, 1),
                        'attended_at'   => rand(0, 1) ? now()->subDays($daysAgo)->addHours(rand(7, 10)) : null,
                    ]);
                }
            }

            $orderCount++;
        }

        $this->command->info('✅ OrderSeeder: ' . $orderCount . ' dummy orders + demo user orders created.');
    }
}
