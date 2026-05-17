# TiketAcara — Event Ticketing System

Platform web jual beli tiket event berbasis Laravel 13. User bisa beli tiket event dengan atau tanpa login, pembayaran via Midtrans (GoPay, QRIS, VA) maupun transfer bank manual, dan mendapatkan QR Code tiket via email setelah pembayaran dikonfirmasi.

🌐 **Live Demo:** [demo-tiketacara.arifsiddikm.com](https://demo-tiketacara.arifsiddikm.com)

---

## Tech Stack

- **Backend:** PHP 8.3 + Laravel 13 (MVC)
- **Database:** MySQL
- **Frontend:** Tailwind CSS CDN · Alpine.js · SweetAlert2
- **Rich Text Editor:** CKEditor 4 (CDN)
- **Payment Gateway:** Midtrans via Riplabs API
- **Email:** PHPMailer (SMTP Hostinger)
- **QR Code:** BaconQrCode / SimpleSoftwareIO
- **PDF Export:** DomPDF
- **Font:** Syne + DM Sans (Google Fonts)

---

## Fitur

**Frontend Publik**
- Landing page: Hero, Event Unggulan, Kategori, Event by Kota, Cara Kerja, Testimoni, CTA
- Halaman Events dengan pencarian, filter kategori/kota/harga, pagination
- Detail Event: deskripsi lengkap, pembicara, tiket (VIP/Regular/dll), testimoni
- Checkout tiket — bisa tanpa login
- Pembayaran: Midtrans Snap (GoPay, QRIS, VA, CC) atau Transfer Bank Manual
- Upload bukti transfer
- QR Code tiket dikirim ke email setelah pembayaran selesai
- Halaman riwayat pesanan (login)

**Admin Panel** (`/admin`)
- Dashboard statistik: total event, pesanan, pendapatan, pengguna
- CRUD Event (dengan CKEditor, multi-tipe tiket, pembicara)
- CRUD Kategori
- Manajemen Pesanan: konfirmasi pembayaran, tolak, resend email tiket
- Scanner QR untuk absensi peserta (via kamera atau input manual)
- Manajemen Pengguna & role
- Laporan & Export Excel/PDF
- Pengaturan rekening bank & metode pembayaran

---

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/arifsiddikm/tiketacara.git
cd tiketacara

# 2. Install dependencies PHP
composer install

# 3. Install dependencies Node
npm install && npm run build

# 4. Copy dan konfigurasi .env
cp file env to .env and setting your password
php artisan key:generate

# 5. Buat database MySQL, lalu jalankan migrasi + seeder
php artisan migrate
php artisan db:seed

# 6. Storage link (untuk upload gambar)
php artisan storage:link

# 7. Jalankan server
php artisan serve
```

Akses di `http://localhost:8000`

---

## Login Admin

```
URL   : http://localhost:8000/admin/login
Email : admin@tiketacara.com
Pass  : password
```

## Login User Demo

```
URL   : http://localhost:8000/login
Email : demo@tiketacara.com
Pass  : password
```

> Tombol **Auto-isi Akun Admin** dan **Auto-isi Akun Demo** tersedia di halaman login untuk mempercepat testing.

---

## Konfigurasi MySQL

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tiketacara
DB_USERNAME=root
DB_PASSWORD=
```

---

## Konfigurasi Midtrans

Edit `.env`:
```env
MIDTRANS_CLIENT_KEY=SB-Mid-client-xxxxxxx
MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxx
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SNAP_JS_URL=https://app.sandbox.midtrans.com/snap/snap.js
MIDTRANS_ORDER_PREFIX=TIKETACARA
RIPLABS_KEY=your_riplabs_key
RIPLABS_SNAPTOKEN_URL=https://restapi.riplabs.co.id/snaptokentiketacara/getsnaptoken
MIDTRANS_CALLBACK_KEY=your_callback_key
```

---

## Konfigurasi Email (PHPMailer)

```env
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=noreply@yourdomain.com
MAIL_PASSWORD=your_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=noreply@yourdomain.com
MAIL_FROM_NAME="TiketAcara"
ADMIN_EMAIL=admin@youremail.com
ADMIN_WHATSAPP=6289xxxxxxxxx
```

---

## Struktur Database Utama

| Tabel | Deskripsi |
|---|---|
| `users` | Pengguna & admin |
| `events` | Data event |
| `categories` | Kategori event |
| `tickets` | Tipe tiket per event |
| `orders` | Data pesanan |
| `order_items` | Item dalam pesanan |
| `attendees` | Data peserta + QR code |
| `bank_accounts` | Rekening transfer bank |
| `testimonials` | Ulasan/testimoni |
| `speakers` | Pembicara per event |

---

## Lisensi

MIT License — bebas digunakan dan dimodifikasi.

---

### Support me on
<a href="https://saweria.co/arifsiddikm" target="_blank"><img src="https://user-images.githubusercontent.com/26188697/180601310-e82c63e4-412b-4c36-b7b5-7ba713c80380.png" alt="Sawer me" height="41" width="174"></a>
