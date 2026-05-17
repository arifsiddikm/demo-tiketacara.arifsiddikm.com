{{-- resources/views/emails/payment-success.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width">
<title>Pembayaran Berhasil - TiketAcara</title>
</head>
<body style="margin:0;padding:0;background:#f8fafc;font-family:'Inter',Arial,sans-serif;">
<div style="max-width:600px;margin:0 auto;padding:20px;">

    {{-- Header --}}
    <div style="background:linear-gradient(135deg,#6366f1,#7c3aed);border-radius:16px 16px 0 0;padding:32px 24px;text-align:center;">
        <div style="background:rgba(255,255,255,0.15);border-radius:12px;display:inline-block;padding:8px 16px;margin-bottom:12px;">
            <span style="color:#a5b4fc;font-size:12px;font-weight:700;letter-spacing:2px;">TIKETACARA</span>
        </div>
        <div style="font-size:48px;margin-bottom:12px;">✅</div>
        <h1 style="color:#fff;font-size:24px;font-weight:800;margin:0;">Pembayaran Berhasil!</h1>
        <p style="color:#c4b5fd;font-size:14px;margin-top:8px;">Tiket Anda sudah siap digunakan</p>
    </div>

    {{-- Body --}}
    <div style="background:#fff;padding:28px 24px;border:1px solid #e2e8f0;border-top:none;">
        <p style="color:#374151;font-size:15px;">Halo, <strong>{{ $order->buyer_name }}</strong>! 👋</p>
        <p style="color:#64748b;font-size:14px;line-height:1.7;">Pembayaran untuk pesanan <strong style="color:#6366f1;">{{ $order->order_number }}</strong> sudah dikonfirmasi. Berikut QR code tiket Anda:</p>

        {{-- Order info --}}
        <div style="background:#f8fafc;border-radius:12px;padding:20px;margin:20px 0;border:1px solid #e2e8f0;">
            <h3 style="color:#374151;font-size:15px;font-weight:700;margin:0 0 12px;">Detail Event</h3>
            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                <tr><td style="padding:4px 0;color:#94a3b8;width:40%">Event</td><td style="color:#1e293b;font-weight:600;">{{ $order->event?->title }}</td></tr>
                <tr><td style="padding:4px 0;color:#94a3b8;">Tanggal</td><td style="color:#1e293b;font-weight:600;">{{ $order->event?->event_start?->translatedFormat('d M Y, H:i') }} WIB</td></tr>
                <tr><td style="padding:4px 0;color:#94a3b8;">Lokasi</td><td style="color:#1e293b;font-weight:600;">{{ $order->event?->venue_name }}, {{ $order->event?->city }}</td></tr>
                <tr><td style="padding:4px 0;color:#94a3b8;">Total</td><td style="color:#6366f1;font-weight:800;">{{ $order->formatted_total }}</td></tr>
            </table>
        </div>

        {{-- QR Codes --}}
        @if($order->attendees && $order->attendees->count() > 0)
        <h3 style="color:#374151;font-size:15px;font-weight:700;margin:20px 0 12px;">QR Code Tiket Anda</h3>
        @foreach($order->attendees as $attendee)
        <div style="border:2px solid #e0e7ff;border-radius:12px;padding:20px;text-align:center;margin-bottom:12px;background:#fafafe;">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($attendee->qr_code) }}"
                 alt="QR Tiket" style="width:160px;height:160px;border-radius:8px;">
            <p style="font-weight:700;color:#1e293b;margin:10px 0 4px;">{{ $attendee->name }}</p>
            <p style="font-size:12px;color:#6366f1;font-weight:600;">{{ $attendee->ticket?->name }}</p>
            <p style="font-size:11px;color:#94a3b8;font-family:monospace;margin-top:4px;">{{ $attendee->qr_code }}</p>
        </div>
        @endforeach
        @endif

        <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:16px;margin:20px 0;">
            <p style="color:#92400e;font-size:13px;margin:0;"><strong>⚠️ Penting:</strong> Simpan email ini dan tunjukkan QR code kepada petugas saat memasuki venue.</p>
        </div>

        <div style="text-align:center;margin:24px 0;">
            <a href="{{ route('checkout.finish', $order->order_number) }}"
               style="display:inline-block;background:linear-gradient(135deg,#6366f1,#7c3aed);color:#fff;font-weight:700;font-size:14px;padding:14px 32px;border-radius:10px;text-decoration:none;">
                Lihat Detail Pesanan →
            </a>
        </div>
    </div>

    {{-- Footer --}}
    <div style="background:#f8fafc;border-radius:0 0 16px 16px;padding:20px;text-align:center;border:1px solid #e2e8f0;border-top:none;">
        <p style="color:#94a3b8;font-size:12px;margin:0;">TiketAcara · Platform Tiket Event Indonesia</p>
        <p style="color:#94a3b8;font-size:11px;margin:4px 0 0;">Jika ada pertanyaan, hubungi kami di <a href="mailto:{{ config('midtrans.admin_email') }}" style="color:#6366f1;">{{ config('midtrans.admin_email') }}</a></p>
    </div>
</div>
</body>
</html>
