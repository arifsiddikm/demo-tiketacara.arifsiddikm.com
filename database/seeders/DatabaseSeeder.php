<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🌱 Seeding TiketAcara database...');

        // ─── 1. Users ────────────────────────────────────────────────────────
        $this->command->info('  → Users...');

        User::firstOrCreate(
            ['email' => 'admin@tiketacara.com'],
            [
                'name'     => 'Admin TiketAcara',
                'password' => Hash::make('password'),
                'role'     => 'admin',
                'phone'    => '6289514392694',
            ]
        );

        User::firstOrCreate(
            ['email' => 'demo@tiketacara.com'],
            [
                'name'     => 'Demo User',
                'password' => Hash::make('password'),
                'role'     => 'user',
                'phone'    => '6281234567890',
            ]
        );

        $dummyUsers = [
            ['name' => 'Rizky Firmansyah',  'email' => 'rizky.firmansyah@gmail.com'],
            ['name' => 'Siti Nurhaliza',     'email' => 'siti.nurhaliza@gmail.com'],
            ['name' => 'Budi Santoso',       'email' => 'budi.santoso@gmail.com'],
            ['name' => 'Dewi Rahayu',        'email' => 'dewi.rahayu@gmail.com'],
            ['name' => 'Andi Wijaya',        'email' => 'andi.wijaya@gmail.com'],
            ['name' => 'Nur Indah Lestari',  'email' => 'nurindah.lestari@gmail.com'],
            ['name' => 'Fajar Nugroho',      'email' => 'fajar.nugroho@gmail.com'],
            ['name' => 'Kartika Sari',       'email' => 'kartika.sari@gmail.com'],
            ['name' => 'Hendra Kusuma',      'email' => 'hendra.kusuma@gmail.com'],
            ['name' => 'Mira Octavia',       'email' => 'mira.octavia@gmail.com'],
            ['name' => 'Yoga Pratama',       'email' => 'yoga.pratama@gmail.com'],
            ['name' => 'Fitri Handayani',    'email' => 'fitri.handayani@gmail.com'],
            ['name' => 'Reza Aditya',        'email' => 'reza.aditya@gmail.com'],
            ['name' => 'Laila Maharani',     'email' => 'laila.maharani@gmail.com'],
            ['name' => 'Galih Wicaksono',    'email' => 'galih.wicaksono@gmail.com'],
        ];
        foreach ($dummyUsers as $u) {
            User::firstOrCreate(
                ['email' => $u['email']],
                [
                    'name'     => $u['name'],
                    'password' => Hash::make('password'),
                    'role'     => 'user',
                    'phone'    => '628' . rand(100000000, 999999999),
                ]
            );
        }

        // ─── 2. Categories ───────────────────────────────────────────────────
        $this->command->info('  → Categories...');

        $categories = [
            ['name' => 'Seminar',       'slug' => 'seminar',     'icon' => '🎤', 'sort_order' => 1],
            ['name' => 'Workshop',      'slug' => 'workshop',    'icon' => '🛠️', 'sort_order' => 2],
            ['name' => 'Konser',        'slug' => 'konser',      'icon' => '🎵', 'sort_order' => 3],
            ['name' => 'Festival',      'slug' => 'festival',    'icon' => '🎪', 'sort_order' => 4],
            ['name' => 'Teknologi',     'slug' => 'teknologi',   'icon' => '💻', 'sort_order' => 5],
            ['name' => 'Bisnis',        'slug' => 'bisnis',      'icon' => '💼', 'sort_order' => 6],
            ['name' => 'Pendidikan',    'slug' => 'pendidikan',  'icon' => '📚', 'sort_order' => 7],
            ['name' => 'Seni & Budaya', 'slug' => 'seni-budaya', 'icon' => '🎨', 'sort_order' => 8],
            ['name' => 'Olahraga',      'slug' => 'olahraga',    'icon' => '⚽', 'sort_order' => 9],
            ['name' => 'Hiburan',       'slug' => 'hiburan',     'icon' => '🎭', 'sort_order' => 10],
        ];
        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => $cat['slug']],
                array_merge($cat, ['is_active' => true])
            );
        }

        // ─── 3. Bank Accounts ────────────────────────────────────────────────
        $this->command->info('  → Bank Accounts...');

        $banks = [
            ['bank_name' => 'BCA',     'account_number' => '8880012345', 'account_name' => 'TiketAcara Indonesia', 'sort_order' => 1],
            ['bank_name' => 'BNI',     'account_number' => '0123456789', 'account_name' => 'TiketAcara Indonesia', 'sort_order' => 2],
            ['bank_name' => 'Mandiri', 'account_number' => '1400098765', 'account_name' => 'TiketAcara Indonesia', 'sort_order' => 3],
        ];
        foreach ($banks as $bank) {
            BankAccount::firstOrCreate(
                ['account_number' => $bank['account_number']],
                array_merge($bank, ['is_active' => true])
            );
        }

        // ─── 4. Events + Tickets + Speakers ──────────────────────────────────
        $this->command->info('  → Events (20 events with tickets & speakers)...');
        $this->call(EventSeeder::class);

        // ─── 5. Orders + OrderItems + Attendees ──────────────────────────────
        $this->command->info('  → Orders (including demo user orders)...');
        $this->call(OrderSeeder::class);

        // ─── 6. Testimonials ─────────────────────────────────────────────────
        $this->command->info('  → Testimonials (20 dummy reviews)...');
        $this->call(TestimonialSeeder::class);

        // ─── Done ─────────────────────────────────────────────────────────────
        $this->command->info('');
        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin',     'admin@tiketacara.com', 'password'],
                ['User Demo', 'demo@tiketacara.com',  'password'],
            ]
        );
        $this->command->info('');
        $this->command->info('  URL Admin : /admin/login');
        $this->command->info('  URL User  : /login');
        $this->command->info('');
    }
}
