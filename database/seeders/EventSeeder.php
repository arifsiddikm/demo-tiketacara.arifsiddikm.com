<?php
// database/seeders/EventSeeder.php
namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\Speaker;
use App\Models\Ticket;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $cat = Category::pluck('id', 'slug');

        $events = [
            // ── Seminar ───────────────────────────────────────────────────────
            [
                'title'          => 'Indonesia Digital Summit 2025',
                'category_slug'  => 'seminar',
                'city'           => 'Jakarta',
                'province'       => 'DKI Jakarta',
                'venue_name'     => 'Jakarta Convention Center',
                'address'        => 'Jl. Gatot Subroto, Senayan, Jakarta Pusat',
                'event_start'    => now()->addDays(20),
                'event_end'      => now()->addDays(20)->addHours(8),
                'is_featured'    => true,
                'organizer_name' => 'Asosiasi Digital Indonesia',
                'description'    => '<p>Forum bergengsi tahunan yang mempertemukan para pemimpin industri digital Indonesia. Hadiri sesi panel eksklusif, workshop mendalam, dan networking bersama 500+ profesional teknologi.</p><p>Dapatkan insight terbaru tentang AI, cloud computing, dan transformasi digital untuk bisnis Anda.</p>',
                'tickets' => [
                    ['name' => 'Early Bird', 'price' => 250000,  'quota' => 100, 'sold' => 87],
                    ['name' => 'Regular',    'price' => 500000,  'quota' => 300, 'sold' => 142],
                    ['name' => 'VIP',        'price' => 1500000, 'quota' => 50,  'sold' => 23],
                ],
                'speakers' => [
                    ['name' => 'Dr. Budi Santoso',    'title' => 'Chief Digital Officer',    'company' => 'Kementerian Kominfo'],
                    ['name' => 'Rini Wijayanti',      'title' => 'VP Engineering',           'company' => 'GoTo Group'],
                    ['name' => 'Ahmad Fauzi',         'title' => 'Co-Founder & CEO',         'company' => 'Startup Hub ID'],
                ],
            ],
            [
                'title'          => 'Seminar Nasional Kewirausahaan Pemuda',
                'category_slug'  => 'seminar',
                'city'           => 'Surabaya',
                'province'       => 'Jawa Timur',
                'venue_name'     => 'Grand City Convex Surabaya',
                'address'        => 'Jl. Walikota Mustajab, Surabaya',
                'event_start'    => now()->addDays(35),
                'event_end'      => now()->addDays(35)->addHours(6),
                'is_featured'    => true,
                'organizer_name' => 'Kamar Dagang Indonesia',
                'description'    => '<p>Seminar yang membahas peluang dan tantangan wirausaha muda Indonesia di era digital. Dengarkan kisah sukses entrepreneur yang memulai dari nol.</p>',
                'tickets' => [
                    ['name' => 'Mahasiswa',  'price' => 75000,  'quota' => 200, 'sold' => 167],
                    ['name' => 'Umum',       'price' => 150000, 'quota' => 300, 'sold' => 98],
                    ['name' => 'VIP Table',  'price' => 500000, 'quota' => 20,  'sold' => 8],
                ],
                'speakers' => [
                    ['name' => 'Dito Ariotedjo',   'title' => 'Founder & CEO',    'company' => 'Genflix'],
                    ['name' => 'Putri Tanjung',    'title' => 'Staf Khusus Presiden', 'company' => 'Kantor Presiden RI'],
                ],
            ],

            // ── Workshop ──────────────────────────────────────────────────────
            [
                'title'          => 'Workshop Full-Stack Web Development Bootcamp',
                'category_slug'  => 'workshop',
                'city'           => 'Bandung',
                'province'       => 'Jawa Barat',
                'venue_name'     => 'Bandung Digital Valley',
                'address'        => 'Jl. Diponegoro No. 52, Bandung',
                'event_start'    => now()->addDays(14),
                'event_end'      => now()->addDays(16)->addHours(8),
                'is_featured'    => true,
                'organizer_name' => 'Code Academy Indonesia',
                'description'    => '<p>Bootcamp intensif 3 hari belajar full-stack web development. Mulai dari HTML/CSS, JavaScript, React, Laravel, hingga deployment ke cloud. Materi langsung praktek!</p>',
                'tickets' => [
                    ['name' => 'Standard',  'price' => 800000,  'quota' => 30, 'sold' => 27],
                    ['name' => 'Premium',   'price' => 1200000, 'quota' => 10, 'sold' => 9],
                ],
                'speakers' => [
                    ['name' => 'Eko Kurniawan',    'title' => 'Senior Full-Stack Developer', 'company' => 'Freelance & Mentor'],
                    ['name' => 'Sari Permata',     'title' => 'Frontend Engineer',           'company' => 'Tokopedia'],
                ],
            ],
            [
                'title'          => 'Workshop UI/UX Design Thinking untuk Pemula',
                'category_slug'  => 'workshop',
                'city'           => 'Yogyakarta',
                'province'       => 'DI Yogyakarta',
                'venue_name'     => 'UGM Gelanggang Inovasi',
                'address'        => 'Jl. Bulaksumur, Sleman, Yogyakarta',
                'event_start'    => now()->addDays(28),
                'event_end'      => now()->addDays(28)->addHours(7),
                'is_featured'    => false,
                'organizer_name' => 'UGM Design Lab',
                'description'    => '<p>Pelajari dasar-dasar design thinking, user research, wireframing, hingga prototyping dengan Figma. Cocok untuk mahasiswa dan fresh graduate yang ingin masuk industri UI/UX.</p>',
                'tickets' => [
                    ['name' => 'Mahasiswa UGM', 'price' => 50000,  'quota' => 50, 'sold' => 42],
                    ['name' => 'Umum',          'price' => 150000, 'quota' => 30, 'sold' => 19],
                ],
                'speakers' => [
                    ['name' => 'Rizal Hamdani',   'title' => 'Product Designer', 'company' => 'Gojek'],
                ],
            ],
            [
                'title'          => 'Workshop Fotografi Produk & Content Creator',
                'category_slug'  => 'workshop',
                'city'           => 'Jakarta',
                'province'       => 'DKI Jakarta',
                'venue_name'     => 'Studio Kreasi Kemang',
                'address'        => 'Jl. Kemang Raya No. 5, Jakarta Selatan',
                'event_start'    => now()->addDays(10),
                'event_end'      => now()->addDays(10)->addHours(5),
                'is_featured'    => false,
                'organizer_name' => 'Creative Shoots ID',
                'description'    => '<p>Teknik fotografi produk untuk jualan online dan media sosial. Bawa kamera/smartphone sendiri, praktek langsung dengan produk nyata.</p>',
                'tickets' => [
                    ['name' => 'Reguler', 'price' => 350000, 'quota' => 20, 'sold' => 18],
                ],
                'speakers' => [
                    ['name' => 'Maya Kusuma',   'title' => 'Commercial Photographer', 'company' => 'Maya Studio'],
                ],
            ],

            // ── Teknologi ─────────────────────────────────────────────────────
            [
                'title'          => 'AI & Machine Learning Conference 2025',
                'category_slug'  => 'teknologi',
                'city'           => 'Jakarta',
                'province'       => 'DKI Jakarta',
                'venue_name'     => 'The Ritz-Carlton SCBD',
                'address'        => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta',
                'event_start'    => now()->addDays(45),
                'event_end'      => now()->addDays(45)->addHours(9),
                'is_featured'    => true,
                'organizer_name' => 'Tech Indonesia Foundation',
                'description'    => '<p>Konferensi AI/ML terbesar di Asia Tenggara. 30+ sesi teknikal, hands-on lab, dan demo langsung dari Google, Microsoft, AWS, dan perusahaan AI terkemuka.</p>',
                'tickets' => [
                    ['name' => 'Standard',  'price' => 1000000, 'quota' => 200, 'sold' => 145],
                    ['name' => 'VIP',       'price' => 3000000, 'quota' => 50,  'sold' => 31],
                    ['name' => 'Platinum',  'price' => 8000000, 'quota' => 10,  'sold' => 7],
                ],
                'speakers' => [
                    ['name' => 'Prof. Ir. Warsito P. Taruno', 'title' => 'AI Researcher',          'company' => 'CTECH Laboratories'],
                    ['name' => 'Kevin Zhang',                 'title' => 'Developer Advocate',     'company' => 'Google Cloud'],
                    ['name' => 'Andika Pratama',              'title' => 'Head of Data Science',   'company' => 'Traveloka'],
                ],
            ],
            [
                'title'          => 'Cybersecurity Summit: Lindungi Bisnis Digital Anda',
                'category_slug'  => 'teknologi',
                'city'           => 'Surabaya',
                'province'       => 'Jawa Timur',
                'venue_name'     => 'Shangri-La Hotel Surabaya',
                'address'        => 'Jl. Mayjend Sungkono 120, Surabaya',
                'event_start'    => now()->addDays(60),
                'event_end'      => now()->addDays(60)->addHours(8),
                'is_featured'    => false,
                'organizer_name' => 'BSSN & Aptika',
                'description'    => '<p>Summit khusus membahas ancaman siber terkini dan strategi pertahanan digital untuk korporat dan UKM. Sertifikasi peserta tersedia.</p>',
                'tickets' => [
                    ['name' => 'Corporate',  'price' => 2000000, 'quota' => 100, 'sold' => 62],
                    ['name' => 'Individual', 'price' => 500000,  'quota' => 200, 'sold' => 87],
                ],
                'speakers' => [
                    ['name' => 'Hinsa Siburian',    'title' => 'Kepala BSSN',         'company' => 'BSSN RI'],
                    ['name' => 'Pratama Persadha',  'title' => 'Chairman',            'company' => 'CISSReC'],
                ],
            ],

            // ── Bisnis ────────────────────────────────────────────────────────
            [
                'title'          => 'Business Summit: Skalakan Bisnis ke 10x',
                'category_slug'  => 'bisnis',
                'city'           => 'Bali',
                'province'       => 'Bali',
                'venue_name'     => 'Bali International Convention Centre',
                'address'        => 'Jl. Ngurah Rai, Nusa Dua, Bali',
                'event_start'    => now()->addDays(55),
                'event_end'      => now()->addDays(56)->addHours(8),
                'is_featured'    => true,
                'organizer_name' => 'Entrepreneur Indonesia Network',
                'description'    => '<p>2 hari penuh strategi bisnis dari pengusaha yang sudah membuktikan formula 10x growth. Networking eksklusif, masterclass, dan sesi coaching 1-on-1.</p>',
                'tickets' => [
                    ['name' => 'General',    'price' => 1500000, 'quota' => 200, 'sold' => 134],
                    ['name' => 'Business',   'price' => 3500000, 'quota' => 50,  'sold' => 38],
                    ['name' => 'Executive',  'price' => 10000000,'quota' => 10,  'sold' => 6],
                ],
                'speakers' => [
                    ['name' => 'Bob Sadino',    'title' => 'Pendiri',         'company' => 'Kemchicks Group'],
                    ['name' => 'Sandiaga Uno',  'title' => 'Menteri Pariwisata', 'company' => 'Kementerian Pariwisata RI'],
                    ['name' => 'William Tanuwijaya', 'title' => 'Co-Founder', 'company' => 'Tokopedia'],
                ],
            ],
            [
                'title'          => 'Workshop Digital Marketing & Social Media Ads',
                'category_slug'  => 'bisnis',
                'city'           => 'Medan',
                'province'       => 'Sumatera Utara',
                'venue_name'     => 'Hotel Aryaduta Medan',
                'address'        => 'Jl. Kapten Maulana Lubis, Medan',
                'event_start'    => now()->addDays(22),
                'event_end'      => now()->addDays(22)->addHours(7),
                'is_featured'    => false,
                'organizer_name' => 'Digital Marketer ID',
                'description'    => '<p>Kuasai strategi pemasaran digital dan iklan berbayar di Facebook, Instagram, TikTok, dan Google Ads. Langsung praktek dengan anggaran iklan nyata.</p>',
                'tickets' => [
                    ['name' => 'Basic',    'price' => 300000, 'quota' => 50, 'sold' => 43],
                    ['name' => 'Advanced', 'price' => 600000, 'quota' => 20, 'sold' => 11],
                ],
                'speakers' => [
                    ['name' => 'Dedy Mulyadi',  'title' => 'Digital Marketing Specialist', 'company' => 'Freelance'],
                ],
            ],

            // ── Pendidikan ────────────────────────────────────────────────────
            [
                'title'          => 'Education Tech Forum: Masa Depan Belajar Digital',
                'category_slug'  => 'pendidikan',
                'city'           => 'Jakarta',
                'province'       => 'DKI Jakarta',
                'venue_name'     => 'Kemendikbudristek',
                'address'        => 'Jl. Jend. Sudirman, Senayan, Jakarta',
                'event_start'    => now()->addDays(40),
                'event_end'      => now()->addDays(40)->addHours(7),
                'is_featured'    => false,
                'organizer_name' => 'Kemendikbudristek',
                'description'    => '<p>Diskusi panel tentang teknologi edukasi, adaptasi kurikulum digital, dan inovasi pembelajaran di era post-pandemi. Terbuka untuk pendidik dan tenaga kependidikan.</p>',
                'tickets' => [
                    ['name' => 'Guru/Dosen',  'price' => 0,      'quota' => 300, 'sold' => 241],
                    ['name' => 'Umum',        'price' => 100000, 'quota' => 100, 'sold' => 67],
                ],
                'speakers' => [
                    ['name' => 'Nadiem Makarim',   'title' => 'Menteri Pendidikan',    'company' => 'Kemendikbudristek'],
                    ['name' => 'Anies Baswedan',   'title' => 'Mantan Mendikbud',      'company' => 'Universitas Paramadina'],
                ],
            ],
            [
                'title'          => 'Beasiswa & Studi Luar Negeri Expo 2025',
                'category_slug'  => 'pendidikan',
                'city'           => 'Bandung',
                'province'       => 'Jawa Barat',
                'venue_name'     => 'ITB Sabuga',
                'address'        => 'Jl. Tamansari No. 73, Bandung',
                'event_start'    => now()->addDays(18),
                'event_end'      => now()->addDays(18)->addHours(6),
                'is_featured'    => false,
                'organizer_name' => 'LPDP & British Council',
                'description'    => '<p>Expo beasiswa terbesar! Info lengkap LPDP, Chevening, Fulbright, DAAD, dan 20+ program beasiswa internasional lainnya. Konsultasi langsung dengan alumni penerima beasiswa.</p>',
                'tickets' => [
                    ['name' => 'Free Entry', 'price' => 0, 'quota' => 1000, 'sold' => 732],
                ],
                'speakers' => [
                    ['name' => 'Anindito Aditomo', 'title' => 'Kepala BSKAP',        'company' => 'Kemendikbudristek'],
                    ['name' => 'Mita Rosalinda',   'title' => 'Alumni LPDP Oxford',  'company' => 'Bank Indonesia'],
                ],
            ],

            // ── Seni & Budaya ─────────────────────────────────────────────────
            [
                'title'          => 'Pameran Seni Rupa Kontemporer Nusantara',
                'category_slug'  => 'seni-budaya',
                'city'           => 'Yogyakarta',
                'province'       => 'DI Yogyakarta',
                'venue_name'     => 'Jogja National Museum',
                'address'        => 'Jl. Prof. Ki Amri Yahya No. 1, Yogyakarta',
                'event_start'    => now()->addDays(7),
                'event_end'      => now()->addDays(21)->addHours(10),
                'is_featured'    => true,
                'organizer_name' => 'Dinas Kebudayaan DIY',
                'description'    => '<p>Pameran karya seni rupa kontemporer dari 50 seniman terpilih seluruh Indonesia. Instalasi, lukisan, patung, dan seni digital hadir dalam satu ruang yang megah.</p>',
                'tickets' => [
                    ['name' => 'Weekday', 'price' => 30000,  'quota' => 500, 'sold' => 287],
                    ['name' => 'Weekend', 'price' => 50000,  'quota' => 500, 'sold' => 412],
                ],
                'speakers' => [
                    ['name' => 'Entang Wiharso',   'title' => 'Seniman Internasional', 'company' => 'Independent Artist'],
                ],
            ],
            [
                'title'          => 'Festival Batik Nusantara 2025',
                'category_slug'  => 'seni-budaya',
                'city'           => 'Solo',
                'province'       => 'Jawa Tengah',
                'venue_name'     => 'Balekambang Park Solo',
                'address'        => 'Jl. Balekambang, Manahan, Solo',
                'event_start'    => now()->addDays(30),
                'event_end'      => now()->addDays(32)->addHours(8),
                'is_featured'    => false,
                'organizer_name' => 'Pemkot Solo & Yayasan Batik Indonesia',
                'description'    => '<p>Festival batik terbesar di Jawa Tengah. Pameran batik dari 34 provinsi, workshop membatik, fashion show, dan pertunjukan seni tradisional.</p>',
                'tickets' => [
                    ['name' => 'Harian',  'price' => 25000,  'quota' => 2000, 'sold' => 1243],
                    ['name' => 'Festival Pass (3 Hari)', 'price' => 60000, 'quota' => 500, 'sold' => 298],
                ],
                'speakers' => [
                    ['name' => 'Didik Nini Thowok', 'title' => 'Maestro Tari',   'company' => 'Sanggar Natya Lakshita'],
                ],
            ],

            // ── Festival ──────────────────────────────────────────────────────
            [
                'title'          => 'Bali Spirit Festival 2025 — Yoga, Music & Dance',
                'category_slug'  => 'festival',
                'city'           => 'Ubud',
                'province'       => 'Bali',
                'venue_name'     => 'Arma Museum & Resort Ubud',
                'address'        => 'Jl. Raya Pengosekan, Ubud, Gianyar, Bali',
                'event_start'    => now()->addDays(50),
                'event_end'      => now()->addDays(54)->addHours(10),
                'is_featured'    => true,
                'organizer_name' => 'Bali Spirit',
                'description'    => '<p>Festival internasional yang memadukan yoga, musik world, dance, dan healing arts. Dihadiri 4000+ peserta dari 50+ negara. Suasana spiritual Ubud yang autentik.</p>',
                'tickets' => [
                    ['name' => 'Day Pass',      'price' => 350000,  'quota' => 500,  'sold' => 312],
                    ['name' => 'Full Festival',  'price' => 1200000, 'quota' => 300,  'sold' => 178],
                    ['name' => 'VIP Full',       'price' => 3000000, 'quota' => 50,   'sold' => 29],
                ],
                'speakers' => [
                    ['name' => 'Shiva Rea',     'title' => 'International Yoga Teacher',  'company' => 'Prana Vinyasa'],
                    ['name' => 'Jai Uttal',     'title' => 'World Music Artist',          'company' => 'Independent'],
                ],
            ],
            [
                'title'          => 'Festival Kuliner Nusantara — Rasa Indonesia',
                'category_slug'  => 'festival',
                'city'           => 'Jakarta',
                'province'       => 'DKI Jakarta',
                'venue_name'     => 'Gelora Bung Karno',
                'address'        => 'Jl. Pintu Satu Senayan, Jakarta Pusat',
                'event_start'    => now()->addDays(25),
                'event_end'      => now()->addDays(27)->addHours(10),
                'is_featured'    => false,
                'organizer_name' => 'Kemenparekraf',
                'description'    => '<p>300+ booth kuliner dari 34 provinsi Indonesia. Lomba memasak, demo chef berbintang Michelin, workshop memasak, dan pertunjukan budaya daerah setiap malam.</p>',
                'tickets' => [
                    ['name' => 'Harian',    'price' => 35000,  'quota' => 5000, 'sold' => 3421],
                    ['name' => '3-Day Pass','price' => 90000,  'quota' => 1000, 'sold' => 567],
                ],
                'speakers' => [
                    ['name' => 'Chef Renatta Moeloek', 'title' => 'Head Chef & MasterChef Judge', 'company' => 'Food Traveler'],
                    ['name' => 'Chef Arnold Poernomo', 'title' => 'Restaurateur & Judge',         'company' => 'Gordi & Ko'],
                ],
            ],

            // ── Konser ────────────────────────────────────────────────────────
            [
                'title'          => 'Malam Konser Jazz di Tepi Danau — JGTC 2025',
                'category_slug'  => 'konser',
                'city'           => 'Bandung',
                'province'       => 'Jawa Barat',
                'venue_name'     => 'Situ Patenggang',
                'address'        => 'Jl. Raya Ciwidey-Rancabali, Bandung',
                'event_start'    => now()->addDays(42),
                'event_end'      => now()->addDays(42)->addHours(6),
                'is_featured'    => true,
                'organizer_name' => 'Java Jazz Production',
                'description'    => '<p>Konser jazz outdoor di tepi danau vulkanik Situ Patenggang. 12 penampil dari Indonesia dan mancanegara, VIP dinner dengan pemandangan sunset yang menakjubkan.</p>',
                'tickets' => [
                    ['name' => 'Green Area',   'price' => 150000, 'quota' => 500, 'sold' => 387],
                    ['name' => 'Tribune',      'price' => 350000, 'quota' => 200, 'sold' => 143],
                    ['name' => 'VIP Dinner',   'price' => 1200000,'quota' => 50,  'sold' => 34],
                ],
                'speakers' => [
                    ['name' => 'Tompi',            'title' => 'Jazz Vocalist',      'company' => 'Independent Artist'],
                    ['name' => 'Barry Likumahuwa', 'title' => 'Jazz Bassist',       'company' => 'Barry Likumahuwa Project'],
                ],
            ],
            [
                'title'          => 'Indie Sounds Jakarta — Vol. 5',
                'category_slug'  => 'konser',
                'city'           => 'Jakarta',
                'province'       => 'DKI Jakarta',
                'venue_name'     => 'Tennis Indoor Senayan',
                'address'        => 'Jl. Asia Afrika, Senayan, Jakarta Pusat',
                'event_start'    => now()->addDays(15),
                'event_end'      => now()->addDays(15)->addHours(7),
                'is_featured'    => false,
                'organizer_name' => 'Sounds Good Promotions',
                'description'    => '<p>Konser indie terbesar Jakarta menghadirkan 15 band/artis indie terbaik Indonesia. 6 jam penuh musik, art installation, dan food bazaar indie brand lokal.</p>',
                'tickets' => [
                    ['name' => 'GA Standing', 'price' => 175000, 'quota' => 3000, 'sold' => 2187],
                    ['name' => 'Seated Area',  'price' => 350000, 'quota' => 500,  'sold' => 312],
                    ['name' => 'Backstage',   'price' => 750000, 'quota' => 30,   'sold' => 22],
                ],
                'speakers' => [
                    ['name' => 'Hindia',    'title' => 'Solo Artist',      'company' => 'Hindia Music'],
                    ['name' => 'Barasuara', 'title' => 'Indie Band',       'company' => 'Universal Music ID'],
                    ['name' => 'Pamungkas', 'title' => 'Singer-Songwriter','company' => 'Independent'],
                ],
            ],

            // ── Olahraga ──────────────────────────────────────────────────────
            [
                'title'          => 'Jakarta International Marathon 2025',
                'category_slug'  => 'olahraga',
                'city'           => 'Jakarta',
                'province'       => 'DKI Jakarta',
                'venue_name'     => 'Monas — Jl. MH Thamrin',
                'address'        => 'Kawasan Monumen Nasional, Jakarta Pusat',
                'event_start'    => now()->addDays(65),
                'event_end'      => now()->addDays(65)->addHours(12),
                'is_featured'    => true,
                'organizer_name' => 'Jakarta Marathon Organization',
                'description'    => '<p>Lari maraton internasional bergengsi melintasi jantung Kota Jakarta. Kategori Full Marathon (42 km), Half Marathon (21 km), dan Fun Run (5 km). Medali finisher eksklusif!</p>',
                'tickets' => [
                    ['name' => 'Fun Run 5K',     'price' => 150000,  'quota' => 2000, 'sold' => 1543],
                    ['name' => 'Half Marathon',   'price' => 350000,  'quota' => 1000, 'sold' => 678],
                    ['name' => 'Full Marathon',   'price' => 600000,  'quota' => 500,  'sold' => 287],
                ],
                'speakers' => [
                    ['name' => 'Susi Susanti',  'title' => 'Atlet Legenda & Brand Ambassador', 'company' => 'PBSI'],
                ],
            ],
            [
                'title'          => 'Turnamen Bulu Tangkis Junior Nasional',
                'category_slug'  => 'olahraga',
                'city'           => 'Surabaya',
                'province'       => 'Jawa Timur',
                'venue_name'     => 'GOR Pancasila Surabaya',
                'address'        => 'Jl. Indragiri No. 1, Surabaya',
                'event_start'    => now()->addDays(38),
                'event_end'      => now()->addDays(40)->addHours(10),
                'is_featured'    => false,
                'organizer_name' => 'PBSI Jawa Timur',
                'description'    => '<p>Turnamen bergengsi untuk atlet bulu tangkis junior usia 10-17 tahun. Kategori: tunggal putra/putri dan ganda. Hadiah total Rp 50.000.000 + beasiswa PBSI.</p>',
                'tickets' => [
                    ['name' => 'Peserta (per orang)', 'price' => 200000, 'quota' => 300, 'sold' => 187],
                    ['name' => 'Penonton Harian',      'price' => 25000,  'quota' => 1000,'sold' => 432],
                ],
                'speakers' => [
                    ['name' => 'Kevin Sanjaya',   'title' => 'Atlet Bulu Tangkis Dunia', 'company' => 'PBSI / All England Champion'],
                ],
            ],

            // ── Hiburan ───────────────────────────────────────────────────────
            [
                'title'          => 'Stand-Up Comedy Malam: Ngomongin Indonesia',
                'category_slug'  => 'hiburan',
                'city'           => 'Jakarta',
                'province'       => 'DKI Jakarta',
                'venue_name'     => 'Balai Sarbini',
                'address'        => 'Plaza Semanggi, Jl. Jend. Sudirman, Jakarta',
                'event_start'    => now()->addDays(12),
                'event_end'      => now()->addDays(12)->addHours(3),
                'is_featured'    => false,
                'organizer_name' => 'Stand Up Indo',
                'description'    => '<p>3 jam penuh tawa bersama 8 komika terbaik Indonesia. Tema: realita hidup modern, media sosial, dan keunikan budaya Indonesia yang bikin ngakak sampai perut mulas!</p>',
                'tickets' => [
                    ['name' => 'Reguler',  'price' => 150000, 'quota' => 800, 'sold' => 634],
                    ['name' => 'VIP',      'price' => 350000, 'quota' => 100, 'sold' => 78],
                ],
                'speakers' => [
                    ['name' => 'Raditya Dika',  'title' => 'Komika & Sutradara', 'company' => 'Independent'],
                    ['name' => 'Mongol Stress', 'title' => 'Stand-Up Comedian',  'company' => 'Stand Up Indo'],
                    ['name' => 'Bintang Emon',  'title' => 'Stand-Up Comedian',  'company' => 'Stand Up Indo'],
                ],
            ],
        ];

        foreach ($events as $idx => $data) {
            $categoryId = $cat[$data['category_slug']] ?? $cat->first();

            $event = Event::create([
                'category_id'    => $categoryId,
                'title'          => $data['title'],
                'slug'           => Str::slug($data['title']) . '-' . now()->year,
                'description'    => $data['description'],
                'thumbnail'      => null, // pakai picsum berdasarkan ID
                'banner'         => null,
                'city'           => $data['city'],
                'province'       => $data['province'],
                'venue_name'     => $data['venue_name'],
                'address'        => $data['address'],
                'event_start'    => $data['event_start'],
                'event_end'      => $data['event_end'],
                'is_featured'    => $data['is_featured'],
                'is_active'      => true,
                'status'         => 'published',
                'organizer_name' => $data['organizer_name'],
                'max_attendees'  => collect($data['tickets'])->sum('quota'),
                'tags'           => $data['category_slug'],
            ]);

            // Tickets
            foreach ($data['tickets'] as $sortOrder => $t) {
                Ticket::create([
                    'event_id'    => $event->id,
                    'name'        => $t['name'],
                    'description' => null,
                    'price'       => $t['price'],
                    'quota'       => $t['quota'],
                    'sold'        => $t['sold'],
                    'is_active'   => true,
                    'sale_start'  => now()->subDays(5),
                    'sale_end'    => $data['event_start']->copy()->subHours(2),
                    'sort_order'  => $sortOrder,
                ]);
            }

            // Speakers
            foreach (($data['speakers'] ?? []) as $sortOrder => $sp) {
                Speaker::create([
                    'event_id'   => $event->id,
                    'name'       => $sp['name'],
                    'title'      => $sp['title'],
                    'photo'      => null, // pakai ui-avatars di accessor
                    'bio'        => null,
                    'linkedin'   => null,
                    'sort_order' => $sortOrder,
                ]);
            }
        }

        $this->command->info('✅ EventSeeder: ' . count($events) . ' events created with tickets & speakers.');
    }
}
