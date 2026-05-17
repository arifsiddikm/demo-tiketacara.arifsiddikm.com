<?php
// database/seeders/TestimonialSeeder.php
namespace Database\Seeders;

use App\Models\Testimonial;
use App\Models\Event;
use App\Models\User;
use App\Models\Order;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil event dan user yang ada
        $events = Event::where('status', 'published')->take(15)->get();
        $users  = User::where('role', 'user')->take(10)->get();

        if ($events->isEmpty()) {
            $this->command->warn('No published events found. Run EventSeeder first.');
            return;
        }

        $testimonials = [
            // Rating 5 ⭐
            [
                'name'    => 'Rizky Firmansyah',
                'title'   => 'Pengalaman luar biasa!',
                'content' => 'Event ini benar-benar mengubah perspektif saya. Pembicaranya sangat inspiratif dan materi yang disampaikan sangat relevan dengan kebutuhan saya. Pasti balik lagi ke event berikutnya!',
                'rating'  => 5,
            ],
            [
                'name'    => 'Siti Nurhaliza',
                'title'   => 'Recommended banget!',
                'content' => 'Dari awal beli tiket sampai datang ke venue, semuanya lancar. Sistem tiket QR-nya praktis banget, tinggal scan di pintu masuk. Event-nya sendiri sangat informatif dan networking-nya bagus.',
                'rating'  => 5,
            ],
            [
                'name'    => 'Budi Santoso',
                'title'   => 'Worth every penny!',
                'content' => 'Sebagai profesional di bidang teknologi, workshop ini memberikan insight yang sangat berharga. Instrukturnya berpengalaman dan mau menjawab semua pertanyaan peserta. Top banget!',
                'rating'  => 5,
            ],
            [
                'name'    => 'Dewi Rahayu',
                'title'   => 'Event terbaik yang pernah saya hadiri',
                'content' => 'Suasananya sangat kondusif untuk belajar. Fasilitas lengkap, makanan enak, dan yang paling penting ilmunya dapat banget. Sudah ajak teman-teman untuk ikut event selanjutnya.',
                'rating'  => 5,
            ],
            [
                'name'    => 'Andi Wijaya',
                'title'   => 'Super informatif!',
                'content' => 'Baru pertama kali ikut event dari TiketAcara dan langsung ketagihan. Pembelian tiket online-nya gampang, banyak pilihan pembayaran, dan tiketnya langsung masuk email. Mantap!',
                'rating'  => 5,
            ],
            [
                'name'    => 'Nur Indah Lestari',
                'title'   => 'Highly recommended!',
                'content' => 'Kontennya sangat padat dan berbobot. Tidak menyangka bisa belajar sebanyak ini dalam satu hari. Para narasumber adalah orang-orang terbaik di bidangnya. Terima kasih TiketAcara!',
                'rating'  => 5,
            ],
            // Rating 4 ⭐
            [
                'name'    => 'Fajar Nugroho',
                'title'   => 'Sangat puas dengan acaranya',
                'content' => 'Event berlangsung sesuai jadwal dan materinya berkualitas. Sedikit saran untuk panitia, mungkin bisa tambah waktu istirahat lebih lama. Overall sudah sangat bagus dan profesional.',
                'rating'  => 4,
            ],
            [
                'name'    => 'Kartika Sari',
                'title'   => 'Bagus dan berkelas',
                'content' => 'Venue-nya strategis dan nyaman. Pembicara utamanya luar biasa, ada sesi tanya jawab yang sangat interaktif. Sayang durasi workshop-nya terlalu singkat, masih ingin banyak belajar lagi.',
                'rating'  => 4,
            ],
            [
                'name'    => 'Hendra Kusuma',
                'title'   => 'Event yang menginsipirasi',
                'content' => 'Selalu menunggu event dari platform ini. Kualitasnya konsisten bagus. Proses pembelian tiket online sangat mudah dan aman. Terima kasih sudah menghadirkan event berkualitas!',
                'rating'  => 4,
            ],
            [
                'name'    => 'Mira Octavia',
                'title'   => 'Pengalaman berharga',
                'content' => 'Sebagai mahasiswa baru, event ini sangat membuka wawasan saya tentang dunia profesional. Pembicaranya ramah dan mau berbagi pengalaman secara real. Pasti rekomendasikan ke teman!',
                'rating'  => 4,
            ],
            [
                'name'    => 'Doni Prasetyo',
                'title'   => 'Keren banget acaranya!',
                'content' => 'Sistem absensi QR code-nya canggih dan efisien. Tidak perlu antri lama di pintu masuk. Event-nya sendiri sangat bermanfaat, banyak ilmu baru yang saya bawa pulang.',
                'rating'  => 4,
            ],
            // Rating 5 ⭐ lanjutan
            [
                'name'    => 'Rina Agustina',
                'title'   => 'Luar biasa sekali!',
                'content' => 'Sudah 3 kali ikut event dari platform ini dan tidak pernah kecewa. Kurasi eventnya bagus, harga tiket terjangkau untuk kualitas yang ditawarkan. Terus berkarya TiketAcara!',
                'rating'  => 5,
            ],
            [
                'name'    => 'Yoga Pratama',
                'title'   => 'Must attend event!',
                'content' => 'Networking-nya yang paling berkesan. Bisa ketemu banyak orang keren dari berbagai industri. Platform pembelian tiketnya juga user-friendly banget, bisa pakai GoPay juga.',
                'rating'  => 5,
            ],
            [
                'name'    => 'Fitri Handayani',
                'title'   => 'Profesional dan berkualitas',
                'content' => 'Dari dekorasi venue sampai rundown acara, semua terorganisir dengan baik. Panitia sangat responsif ketika ada pertanyaan. Event seperti ini yang saya butuhkan untuk pengembangan karir.',
                'rating'  => 5,
            ],
            [
                'name'    => 'Reza Aditya',
                'title'   => 'Beyond expectations!',
                'content' => 'Saya datang dengan ekspektasi biasa, pulang dengan ilmu yang luar biasa. Pembicaranya bukan hanya ahli tapi juga pandai menyampaikan materi dengan cara yang mudah dipahami.',
                'rating'  => 5,
            ],
            [
                'name'    => 'Laila Maharani',
                'title'   => 'Event yang wajib diikuti',
                'content' => 'Platform ini memudahkan saya menemukan event yang relevan dengan minat saya. Filter pencarian dan kategorinya lengkap. Terima kasih sudah mengkurasi event-event berkualitas!',
                'rating'  => 5,
            ],
            [
                'name'    => 'Galih Wicaksono',
                'title'   => 'Impressed!',
                'content' => 'Beli tiket dari HP, bayar pakai transfer bank, dan tiket langsung dikirim ke WhatsApp dan email. Sistemnya sangat memudahkan. Eventnya sendiri tidak perlu diragukan lagi kualitasnya.',
                'rating'  => 4,
            ],
            [
                'name'    => 'Nadia Puspita',
                'title'   => 'Pengalaman pertama yang menyenangkan',
                'content' => 'Pertama kali ikut event offline setelah pandemi dan memilih event ini. Tidak salah pilih! Protokol kesehatan dijaga, konten bagus, dan yang datang orang-orang yang serius belajar.',
                'rating'  => 5,
            ],
            [
                'name'    => 'Bayu Setiawan',
                'title'   => 'Great value for money!',
                'content' => 'Harga tiketnya sangat worth it untuk ilmu yang didapat. Sudah rekomendasikan ke puluhan teman dan kolega. Semoga terus konsisten menghadirkan event berkualitas seperti ini.',
                'rating'  => 5,
            ],
            [
                'name'    => 'Anggi Kusumawati',
                'title'   => 'Terima kasih TiketAcara!',
                'content' => 'Event ini menjadi salah satu titik balik dalam perjalanan karir saya. Koneksi yang saya bangun di sini membuka banyak pintu peluang. Investasi terbaik yang pernah saya lakukan.',
                'rating'  => 5,
            ],
        ];

        // Tambahkan beberapa user ke testimonial jika ada
        $userList = $users->toArray();

        foreach ($testimonials as $i => $data) {
            $event = $events->random();
            $userIndex = $i % max(1, count($userList));
            $user = !empty($userList) ? $userList[$userIndex] : null;

            Testimonial::create([
                'event_id'       => $event->id,
                'order_id'       => null,
                'user_id'        => $user ? $user['id'] : null,
                'name'           => $data['name'],
                'reviewer_email' => strtolower(str_replace(' ', '.', $data['name'])) . '@gmail.com',
                'avatar'         => 'https://ui-avatars.com/api/?name=' . urlencode($data['name']) . '&background=' . ['6366f1','ec4899','8b5cf6','f59e0b','10b981'][array_rand(['6366f1','ec4899','8b5cf6','f59e0b','10b981'])] . '&color=fff&size=100',
                'title'          => $data['title'],
                'content'        => $data['content'],
                'rating'         => $data['rating'],
                'status'         => 'approved',
                'is_active'      => true,
                'approved_at'    => now()->subDays(rand(1, 60)),
                'created_at'     => now()->subDays(rand(1, 90)),
                'updated_at'     => now()->subDays(rand(0, 30)),
            ]);
        }

        $this->command->info('✅ TestimonialSeeder: ' . count($testimonials) . ' testimonials created.');
    }
}
