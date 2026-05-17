{{-- resources/views/emails/order-received.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Pesanan Diterima - TiketAcara</title></head>
<body style="margin:0;padding:0;background:#f8fafc;font-family:Arial,sans-serif;">
<div style="max-width:600px;margin:0 auto;padding:20px;">
    <div style="background:linear-gradient(135deg,#0ea5e9,#6366f1);border-radius:16px 16px 0 0;padding:32px 24px;text-align:center;">
        <div style="font-size:40px;margin-bottom:10px;">📋</div>
        <h1 style="color:#fff;font-size:22px;font-weight:800;margin:0;">Pesanan Diterima!</h1>
        <p style="color:#bae6fd;font-size:14px;margin-top:6px;">Selesaikan pembayaran untuk mendapatkan tiket</p>
    </div>
    <div style="background:#fff;padding:24px;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 16px 16px;">
        <p style="color:#374151;">Halo, <strong>{{ $order->buyer_name }}</strong>!</p>
        <p style="color:#64748b;font-size:14px;">Pesanan Anda dengan nomor <strong style="color:#6366f1;">{{ $order->order_number }}</strong> sudah diterima. Segera selesaikan pembayaran.</p>
        <div style="background:#f8fafc;border-radius:12px;padding:16px;margin:16px 0;border:1px solid #e2e8f0;font-size:13px;">
            <strong style="color:#374151;">Event:</strong> {{ $order->event?->title }}<br>
            <strong style="color:#374151;">Total:</strong> <span style="color:#6366f1;font-weight:800;">{{ $order->formatted_total }}</span><br>
            <strong style="color:#374151;">Metode:</strong> {{ $order->payment_method === 'midtrans' ? 'Midtrans' : 'Transfer Bank' }}
        </div>
        <div style="text-align:center;margin:20px 0;">
            <a href="{{ route('payment.show', $order->order_number) }}"
               style="display:inline-block;background:#6366f1;color:#fff;font-weight:700;padding:12px 28px;border-radius:10px;text-decoration:none;font-size:14px;">
                Selesaikan Pembayaran →
            </a>
        </div>
        <p style="color:#94a3b8;font-size:11px;text-align:center;">TiketAcara · {{ config('midtrans.admin_email') }}</p>
    </div>
</div>
</body>
</html>
