{{-- resources/views/emails/transfer-proof-admin.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Bukti Transfer Diupload - TiketAcara Admin</title></head>
<body style="margin:0;padding:0;background:#f8fafc;font-family:Arial,sans-serif;">
<div style="max-width:600px;margin:0 auto;padding:20px;">
    <div style="background:#f59e0b;border-radius:16px 16px 0 0;padding:24px;text-align:center;">
        <div style="font-size:36px;margin-bottom:8px;">📸</div>
        <h1 style="color:#fff;font-size:20px;font-weight:800;margin:0;">Bukti Transfer Diupload</h1>
        <p style="color:#fef3c7;font-size:13px;margin:4px 0 0;">Segera verifikasi dan konfirmasi pembayaran</p>
    </div>
    <div style="background:#fff;padding:24px;border:1px solid #e2e8f0;border-top:none;border-radius:0 0 16px 16px;">
        <p style="color:#374151;font-size:14px;">Pembeli <strong>{{ $order->buyer_name }}</strong> telah mengupload bukti transfer untuk order <strong style="color:#6366f1;">{{ $order->order_number }}</strong>.</p>
        <div style="background:#fffbeb;border:1px solid #fde68a;border-radius:10px;padding:16px;margin:16px 0;font-size:13px;">
            <strong>Event:</strong> {{ $order->event?->title }}<br>
            <strong>Total:</strong> <span style="color:#d97706;font-weight:800;">{{ $order->formatted_total }}</span>
        </div>
        <div style="text-align:center;margin:20px 0;">
            <a href="{{ route('admin.orders.show', $order) }}"
               style="display:inline-block;background:#f59e0b;color:#fff;font-weight:700;padding:12px 24px;border-radius:10px;text-decoration:none;font-size:13px;margin-right:8px;">
                Verifikasi Sekarang →
            </a>
            @if($order->transfer_proof)
            <a href="{{ route('admin.orders.proof', $order) }}"
               style="display:inline-block;background:#6366f1;color:#fff;font-weight:700;padding:12px 24px;border-radius:10px;text-decoration:none;font-size:13px;">
                Lihat Bukti TF
            </a>
            @endif
        </div>
    </div>
</div>
</body>
</html>
