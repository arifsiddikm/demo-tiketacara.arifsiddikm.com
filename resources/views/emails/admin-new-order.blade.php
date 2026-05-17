{{-- resources/views/emails/admin-new-order.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Order Baru - TiketAcara Admin</title></head>
<body style="margin:0;padding:0;background:#f8fafc;font-family:Arial,sans-serif;">
<div style="max-width:600px;margin:0 auto;padding:20px;">
    <div style="background:#0f172a;border-radius:16px 16px 0 0;padding:24px;text-align:center;">
        <p style="color:#6366f1;font-size:11px;font-weight:700;letter-spacing:2px;margin:0 0 8px;">TIKETACARA ADMIN</p>
        <h1 style="color:#fff;font-size:20px;font-weight:800;margin:0;">🛒 Order Baru Masuk!</h1>
    </div>
    <div style="background:#fff;padding:24px;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 16px 16px;">
        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <tr style="background:#f8fafc;"><th style="padding:8px 12px;text-align:left;color:#64748b;font-weight:600;border-bottom:1px solid #e2e8f0;">Field</th><th style="padding:8px 12px;text-align:left;color:#64748b;font-weight:600;border-bottom:1px solid #e2e8f0;">Value</th></tr>
            <tr><td style="padding:8px 12px;color:#94a3b8;border-bottom:1px solid #f1f5f9;">No. Order</td><td style="padding:8px 12px;font-weight:700;color:#6366f1;border-bottom:1px solid #f1f5f9;">{{ $order->order_number }}</td></tr>
            <tr><td style="padding:8px 12px;color:#94a3b8;border-bottom:1px solid #f1f5f9;">Pembeli</td><td style="padding:8px 12px;font-weight:600;border-bottom:1px solid #f1f5f9;">{{ $order->buyer_name }}</td></tr>
            <tr><td style="padding:8px 12px;color:#94a3b8;border-bottom:1px solid #f1f5f9;">Email</td><td style="padding:8px 12px;border-bottom:1px solid #f1f5f9;">{{ $order->buyer_email }}</td></tr>
            <tr><td style="padding:8px 12px;color:#94a3b8;border-bottom:1px solid #f1f5f9;">Event</td><td style="padding:8px 12px;font-weight:600;border-bottom:1px solid #f1f5f9;">{{ $order->event?->title }}</td></tr>
            <tr><td style="padding:8px 12px;color:#94a3b8;border-bottom:1px solid #f1f5f9;">Total</td><td style="padding:8px 12px;font-weight:800;color:#22c55e;border-bottom:1px solid #f1f5f9;">{{ $order->formatted_total }}</td></tr>
            <tr><td style="padding:8px 12px;color:#94a3b8;">Metode</td><td style="padding:8px 12px;font-weight:600;">{{ $order->payment_method === 'midtrans' ? '⚡ Midtrans' : '🏦 Transfer Bank' }}</td></tr>
        </table>
        <div style="text-align:center;margin:20px 0;">
            <a href="{{ route('admin.orders.show', $order) }}"
               style="display:inline-block;background:#6366f1;color:#fff;font-weight:700;padding:12px 24px;border-radius:10px;text-decoration:none;font-size:13px;">
                Lihat di Admin Panel →
            </a>
        </div>
    </div>
</div>
</body>
</html>
