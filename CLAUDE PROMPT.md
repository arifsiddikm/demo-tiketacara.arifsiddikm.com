# CLAUDE PROMPT — TiketAcara (PRD Lengkap)

> Gunakan prompt ini di sesi Claude baru untuk membangun ulang website TiketAcara dari awal.
> Upload file ini lalu ketik: **"Bangunkan website TiketAcara sesuai PRD di file ini."**

---

## Konsep Proyek

Nama website: **TiketAcara**
Konsep: Platform web jual beli tiket event dari satu instansi. User bisa beli tiket berbagai event (seminar, workshop, konser, dll), dapat QR code tiket via email, dan melakukan absensi di pintu masuk event.

---

## Tech Stack

- **Backend:** Laravel 13, PHP 8.3+, MVC biasa (tanpa Filament)
- **Database:** MySQL
- **Frontend:** Tailwind CSS via CDN (`cdn.tailwindcss.com`) — **PENTING: `@apply` tidak bisa digunakan, semua custom CSS harus native CSS di dalam `<style>` tag**
- **JavaScript:** Alpine.js (CDN), SweetAlert2 (CDN), AOS (CDN)
- **Rich Text Editor:** CKEditor 4 (CDN) — untuk deskripsi event & artikel panjang
- **Payment:** Midtrans via Riplabs API (format khusus, lihat bagian MIDTRANS)
- **Email:** PHPMailer (SMTP Hostinger)
- **QR Code:** `simplesoftwareio/simple-qrcode` (composer)
- **PDF Export:** `barryvdh/laravel-dompdf` (composer)
- **Font:** Syne (display/heading) + DM Sans (body) via Google Fonts

---

## Desain UI

- **Tema:** Light mode + Dark mode toggle
- **Warna utama:** Pink (#ec4899) + Violet (#8b5cf6) + Amber accent (#f59e0b)
- **Style:** Modern, clean, tailwind-style. Bukan generic AI slop.
- **Hero:** Background grid kotak-kotak (`bg-grid-pattern`), parallax, animated cards kanan, teks hero kiri
- **Animasi:** AOS scroll reveal, CSS transitions, hover states
- **Floating WA button:** pojok kanan bawah fixed (nomor WA dari `.env ADMIN_WHATSAPP`)
- **Back-to-top button:** muncul saat scroll
- **Logout & confirm penting:** pakai SweetAlert2
- **Form inputs/buttons/checkboxes/radio:** WAJIB ada desain CSS yang konsisten di semua halaman

---

## Halaman Frontend (Public)

### 1. Homepage (`/`)
- **Hero section:** teks kiri + animated event cards kanan + grid background + parallax
- **Stats row:** total event, total tiket terjual, total pembeli, total kota
- **Kategori section:** grid kategori + jumlah event per kategori, klik langsung filter ke `/events`
- **Event Unggulan:** 6 event is_featured=true
- **Section "Cara Kerja":** timeline animasi 4 langkah
- **Event by Kota:** group by city
- **Event Terbaru:** 8 event terbaru
- **Testimoni:** carousel/grid dari table `testimonials` status=approved
- **CTA Box:** gradient penuh lebar ~80%, ajak beli tiket
- **Footer:** kategori, kontak, sosial media

### 2. Halaman Events (`/events`)
- Pencarian judul event
- Filter: kategori, kota, harga (min-max), tanggal
- Sort: terbaru, termurah, termahal, terpopuler
- Grid event cards dengan pagination (default 12 per halaman)
- Validasi: badge "Sold Out" & "Expired" di card

### 3. Detail Event (`/events/{slug}`)
- Thumbnail + info lengkap
- Daftar tipe tiket (VIP, Regular, dll) dengan harga, kuota sisa, buka/tutup penjualan
- Bagian Pembicara (foto, nama, jabatan, perusahaan)
- Deskripsi lengkap (dari CKEditor)
- Testimoni per event
- Form pemilihan tiket + qty → ke checkout

### 4. Checkout (`/checkout`)
- Form: nama, email, telepon (bisa tanpa login)
- Pilihan metode bayar: Midtrans atau Transfer Bank
- Pilih rekening tujuan (jika transfer bank)
- Validasi stok real-time

### 5. Halaman Pembayaran (`/payment/{order_number}`)
- Jika Midtrans: tombol buka Snap popup
- Jika Transfer Bank: tampilkan rekening tujuan, form upload bukti transfer
- Konfirmasi via WhatsApp admin

### 6. Halaman Selesai (`/checkout/finish/{order_number}`)
- Tampilkan QR code tiket (per attendee)
- Info event, nama pemesan, no. order
- Notif "Tiket sudah dikirim ke email"

### 7. Auth
- `/login` — form login + tombol **"Auto-isi Akun Admin"** + tombol **"Auto-isi Akun Demo User"**
- `/register` — form daftar

### 8. User Dashboard
- `/user/orders` — riwayat pesanan

---

## Admin Panel (`/admin`)

### Login Admin (`/admin/login`)
- Tombol **"Auto-isi Akun Admin"** untuk autofill email + password (bukan auto-login)

### Dashboard
- Stats: total event, pesanan, pendapatan total, pendapatan bulan ini, pengguna
- Tabel pesanan terbaru
- Widget "Perlu Konfirmasi" (pesanan status=processing dengan bukti transfer)
- Event terlaris (top 5)
- Quick action buttons

### Manajemen Event (`/admin/events`)
- List dengan search, filter kategori/status
- Form create/edit dengan:
  - CKEditor untuk deskripsi
  - Sub-form tiket (Alpine.js, bisa tambah/hapus tipe tiket)
  - Sub-form pembicara (Alpine.js)
  - Upload thumbnail
  - Toggle is_featured, is_active

### Manajemen Pesanan (`/admin/orders`)
- List dengan filter status, metode bayar, search
- Tombol konfirmasi langsung dari list (SweetAlert)
- Detail pesanan: info pemesan, event, bukti transfer, list QR tiket, tombol resend email

### Scanner QR (`/admin/scanner`)
- Akses kamera browser dengan jsQR library
- Input manual kode QR
- Verifikasi ke endpoint `/admin/scanner/verify` (POST)
- Tampil hasil: nama peserta, event, tipe tiket, status hadir
- Log scan terbaru (10 terakhir di session)

### Manajemen Kategori (`/admin/categories`)
- List + form add/edit inline
- Field: nama, slug (auto-generate), icon (emoji), deskripsi, is_active

### Manajemen Pengguna (`/admin/users`)
- List user + filter role
- Toggle role admin/user

### Laporan (`/admin/reports`)
- Filter tanggal from-to + filter event
- Stats ringkasan: pendapatan, total pesanan, selesai, conversion rate
- Tabel detail pesanan
- Export Excel (`.xlsx`) dan Export PDF (DomPDF)

### Pengaturan (`/admin/settings`)
- CRUD rekening bank (nama bank, no. rek, atas nama)
- Pengaturan umum: nama website, email admin, WA admin, toggle metode bayar

---

## Database — Tabel Utama

```sql
users: id, name, email, password, role (admin/user), phone, avatar, timestamps
categories: id, name, slug, description, icon, is_active, sort_order, timestamps
events: id, category_id, title, slug, description, thumbnail, banner, city, province, address, venue_name, event_start, event_end, is_featured, is_active, status (draft/published/cancelled), organizer_name, organizer_logo, tags, max_attendees, timestamps
tickets: id, event_id, name, description, price, quota, sold, is_active, sale_start, sale_end, sort_order, timestamps
speakers: id, event_id, name, title, photo, bio, linkedin, sort_order, timestamps
orders: id, order_number, user_id (nullable), event_id, bank_account_id (nullable), buyer_name, buyer_email, buyer_phone, payment_method (midtrans/bank_transfer), subtotal, tax, total, status (pending/waiting_payment/processing/completed/cancelled/expired/failed), snap_token, midtrans_order_id, payment_type, transfer_proof, notes, paid_at, completed_at, timestamps
order_items: id, order_id, ticket_id, ticket_name, event_title, price, quantity, subtotal, timestamps
attendees: id, order_id, order_item_id, ticket_id, event_id, name, email, phone, qr_code (unique), qr_image, is_attended, attended_at, timestamps
bank_accounts: id, bank_name, account_number, account_name, logo, is_active, sort_order, timestamps
testimonials: id, event_id, order_id (nullable), user_id (nullable), name, reviewer_email, avatar, title, content, rating (1-5), status (pending/approved/rejected), is_active, approved_at, timestamps
reviews: id, order_id, event_id, user_id (nullable), reviewer_name, reviewer_email, rating (1-5), content, status (pending/approved/rejected), approved_at, timestamps
sessions: id, user_id, ip_address, user_agent, payload, last_activity (default Laravel sessions table)
password_reset_tokens: email, token, created_at
```

---

## Konfigurasi Midtrans (Riplabs)

**PENTING:** Prefix order ID HARUS `TIKETACARA-` agar Riplabs routing benar.

```php
// MidtransService.php — requestSnapToken()
$midtransOrderId = 'TIKETACARA-' . $order->order_number . '-' . time();
$postFields = [
    'key'         => config('midtrans.riplabs_key'),
    'order_id'    => $midtransOrderId,
    'total_harga' => (string)(int) $order->total,
    'nama'        => $order->buyer_name,
    'email'       => $order->buyer_email,
    'notelp'      => $order->buyer_phone ?? '0',
    'namaproduk'  => substr($namaProduk, 0, 255),
];
// Kirim sebagai multipart/form-data (array ke CURLOPT_POSTFIELDS, bukan http_build_query)
```

```php
// config/midtrans.php
return [
    'client_key'            => env('MIDTRANS_CLIENT_KEY'),
    'server_key'            => env('MIDTRANS_SERVER_KEY'),
    'is_production'         => env('MIDTRANS_IS_PRODUCTION', false),
    'snap_js_url'           => env('MIDTRANS_SNAP_JS_URL'),
    'order_prefix'          => env('MIDTRANS_ORDER_PREFIX', 'TIKETACARA'),
    'riplabs_key'           => env('RIPLABS_KEY'),
    'riplabs_snaptoken_url' => env('RIPLABS_SNAPTOKEN_URL'),
    'callback_key'          => env('MIDTRANS_CALLBACK_KEY'),
    'admin_email'           => env('ADMIN_EMAIL'),
    'admin_whatsapp'        => env('ADMIN_WHATSAPP'),
];
```

---

## Konfigurasi .env Penting

```env
APP_NAME=TiketAcara
APP_LOCALE=id

DB_CONNECTION=mysql
DB_DATABASE=tiketacara
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=database

# PHPMailer SMTP
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=noreply@arifsiddikm.com
MAIL_PASSWORD=
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=noreply@arifsiddikm.com
MAIL_FROM_NAME="TiketAcara"

ADMIN_EMAIL=arifsiddikmuharam@gmail.com
ADMIN_WHATSAPP=6289514392694

MIDTRANS_CLIENT_KEY=
MIDTRANS_SERVER_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SNAP_JS_URL=https://app.sandbox.midtrans.com/snap/snap.js
MIDTRANS_ORDER_PREFIX=TIKETACARA
RIPLABS_KEY=
RIPLABS_SNAPTOKEN_URL=
MIDTRANS_CALLBACK_KEY=
```

---

## Fix Laravel setLocale

Di `AppServiceProvider.php`:

```php
public function boot(): void
{
    \Carbon\Carbon::setLocale(config('app.locale', 'id'));
    \Carbon\Carbon::setLocale('id'); // explicit fix
    if (config('app.env') === 'production') {
        \Illuminate\Support\Facades\URL::forceScheme('https');
    }
}
```

---

## Seeder Data Dummy

- **Admin:** `admin@tiketacara.com` / `password`
- **Demo User:** `demo@tiketacara.com` / `password`
- **20 event dummy** dengan berbagai kategori, kota, harga
- Setiap event: 2-3 tipe tiket (Regular, VIP, VVIP)
- Setiap event: 2-3 pembicara
- **30+ pesanan dummy** dengan berbagai status
- **15+ testimoni dummy** status approved (untuk homepage)
- **3 rekening bank dummy** (BCA, BNI, Mandiri)
- **Kategori:** Seminar, Workshop, Konser, Festival, Olahraga, Teknologi, Seni & Budaya, Bisnis, Pendidikan, Hiburan

---

## Instruksi Khusus

1. **Semua form input/checkbox/radio/button** harus punya CSS class yang konsisten (definisikan di `app.blade.php`)
2. **Sidebar admin** harus punya desain proper, active state, icon SVG per menu
3. **Semua confirm penting** (hapus, logout, konfirmasi pembayaran) pakai SweetAlert2
4. **Pagination** menggunakan angka (bukan prev/next saja)
5. **Button autofill di halaman login** mengisi form saja, bukan auto-submit
6. **Email notifikasi:** order baru → admin, pembayaran selesai + QR tiket → buyer, notif ke admin juga saat ada bukti transfer diupload
7. **QR code** unik per attendee, dibuat saat order confirmed
8. **Security:** CSRF di semua form, validasi input server-side, middleware admin untuk route `/admin`
9. **File ZIP:** kirim file-file penting saja (bukan seluruh vendor/node_modules)

---

## Kontak Developer

- **WhatsApp:** 6289514392694
- **Instagram:** @arifsiddikm
- **Website:** arifsiddikm.com
