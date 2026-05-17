<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; color: #333; margin: 0; padding: 15px; }
    .header { text-align: center; border-bottom: 2px solid #6366f1; padding-bottom: 12px; margin-bottom: 16px; }
    .header h1 { font-size: 20px; color: #6366f1; margin: 0; font-weight: 900; }
    .header p { color: #64748b; margin: 4px 0 0; font-size: 10px; }
    .summary { display: flex; gap: 10px; margin-bottom: 16px; }
    .summary-box { flex: 1; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 10px; text-align: center; }
    .summary-box .val { font-size: 16px; font-weight: 900; color: #6366f1; }
    .summary-box .lbl { font-size: 9px; color: #94a3b8; margin-top: 2px; }
    table { width: 100%; border-collapse: collapse; }
    th { background: #6366f1; color: #fff; padding: 8px 6px; text-align: left; font-size: 10px; font-weight: 700; }
    td { padding: 7px 6px; border-bottom: 1px solid #f1f5f9; font-size: 10px; vertical-align: middle; }
    tr:nth-child(even) td { background: #f8fafc; }
    .badge { display: inline-block; padding: 2px 6px; border-radius: 999px; font-size: 9px; font-weight: 700; }
    .badge-success { background: #dcfce7; color: #166534; }
    .badge-warning { background: #fef9c3; color: #854d0e; }
    .badge-info { background: #dbeafe; color: #1e40af; }
    .badge-danger { background: #fee2e2; color: #991b1b; }
    .badge-gray { background: #f1f5f9; color: #475569; }
    .footer { margin-top: 16px; text-align: center; color: #94a3b8; font-size: 9px; border-top: 1px solid #e2e8f0; padding-top: 8px; }
</style>
</head>
<body>
<div class="header">
    <h1>🎟️ TiketAcara</h1>
    <p>Laporan Transaksi — Dicetak: {{ now()->format('d M Y, H:i') }} WIB</p>
</div>

<div class="summary">
    <div class="summary-box">
        <div class="val">{{ $orders->count() }}</div>
        <div class="lbl">Total Transaksi</div>
    </div>
    <div class="summary-box">
        <div class="val">{{ $orders->where('status', 'completed')->count() }}</div>
        <div class="lbl">Selesai</div>
    </div>
    <div class="summary-box">
        <div class="val">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        <div class="lbl">Total Pendapatan</div>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>No. Order</th>
            <th>Pembeli</th>
            <th>Event</th>
            <th>Tiket</th>
            <th>Total</th>
            <th>Metode</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $i => $order)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td style="font-family:monospace;font-size:9px;color:#6366f1;font-weight:700">{{ $order->order_number }}</td>
            <td>
                <strong>{{ $order->buyer_name }}</strong><br>
                <span style="color:#94a3b8;font-size:8px">{{ $order->buyer_email }}</span>
            </td>
            <td style="max-width:100px">{{ Str::limit($order->event?->title, 30) }}</td>
            <td style="font-size:9px">{{ $order->items->pluck('ticket_name')->implode(', ') }}</td>
            <td style="font-weight:700">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            <td style="font-size:9px">{{ $order->payment_method === 'midtrans' ? 'Midtrans' : 'TF Bank' }}</td>
            <td>
                @php $bc = match($order->status) { 'completed' => 'badge-success', 'processing' => 'badge-warning', 'waiting_payment' => 'badge-info', default => 'badge-gray' }; @endphp
                <span class="badge {{ $bc }}">{{ $order->status_label }}</span>
            </td>
            <td>{{ $order->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">TiketAcara — Platform Tiket Event Indonesia · Laporan dibuat otomatis oleh sistem</div>
</body>
</html>
