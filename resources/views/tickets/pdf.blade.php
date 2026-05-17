<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    * { margin:0; padding:0; box-sizing:border-box; }
    body { font-family: DejaVu Sans, Arial, sans-serif; background:#fff; color:#1e293b; font-size:12px; }
    .page { padding:24px; }

    .ticket {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 30px;
        page-break-inside: avoid;
    }

    .ticket-header {
        background: #4f46e5;
        padding: 18px 22px;
        color: white;
    }
    .brand-row { display:table; width:100%; }
    .brand-left { display:table-cell; vertical-align:middle; }
    .brand-right { display:table-cell; vertical-align:middle; text-align:right; }
    .brand-name { font-size:20px; font-weight:900; }
    .brand-name span { color:#a5b4fc; }
    .brand-sub { font-size:9px; color:#c7d2fe; margin-top:2px; }
    .order-label { font-size:9px; color:#a5b4fc; }
    .order-num { font-size:13px; font-weight:700; font-family:monospace; color:#e0e7ff; }

    .ticket-body { padding:18px 22px; background:#fff; }

    .event-name { font-size:16px; font-weight:900; color:#1e293b; margin-bottom:10px; line-height:1.3; }

    .meta-table { width:100%; border-collapse:collapse; margin-bottom:14px; }
    .meta-table td { padding:3px 6px 3px 0; font-size:10px; color:#64748b; vertical-align:top; }
    .meta-table td.icon { width:16px; color:#6366f1; }
    .meta-table td.label { font-weight:700; color:#1e293b; }

    .divider { border:none; border-top:2px dashed #e2e8f0; margin:14px 0; }

    .attendee-table { width:100%; border-collapse:collapse; border:1.5px solid #e2e8f0; border-radius:8px; margin-bottom:12px; }
    .attendee-left { display:table-cell; vertical-align:middle; padding:14px; width:60%; }
    .attendee-right { display:table-cell; vertical-align:middle; padding:14px; width:40%; text-align:center; border-left:1.5px solid #e2e8f0; }

    .ticket-type {
        display:inline-block;
        padding:2px 8px;
        border-radius:999px;
        font-size:8px;
        font-weight:700;
        text-transform:uppercase;
        margin-bottom:5px;
    }
    .type-vip { background:#fef9c3; color:#854d0e; }
    .type-vvip { background:#f3e8ff; color:#7e22ce; }
    .type-regular { background:#f1f5f9; color:#475569; }
    .type-free { background:#dcfce7; color:#166534; }
    .type-early_bird { background:#dbeafe; color:#1e40af; }

    .att-name { font-size:15px; font-weight:900; color:#1e293b; }
    .att-email { font-size:9px; color:#94a3b8; margin-top:2px; }
    .att-ticket-type { font-size:10px; color:#6366f1; font-weight:600; margin-top:4px; }
    .att-price { font-size:13px; font-weight:900; color:#4f46e5; margin-top:6px; }

    .qr-wrap { text-align:center; }
    .qr-img { width:90px; height:90px; }
    .qr-code-text { font-size:6.5px; color:#94a3b8; font-family:monospace; margin-top:4px; word-break:break-all; line-height:1.3; }

    .total-box {
        background:#eef2ff;
        border:1.5px solid #c7d2fe;
        border-radius:8px;
        padding:10px 16px;
        display:table;
        width:100%;
        margin-bottom:10px;
    }
    .total-label { display:table-cell; font-size:11px; font-weight:600; color:#4338ca; vertical-align:middle; }
    .total-value { display:table-cell; text-align:right; font-size:18px; font-weight:900; color:#4338ca; vertical-align:middle; }

    .info-box { background:#fffbeb; border:1px solid #fde68a; border-radius:6px; padding:8px 12px; font-size:9px; color:#92400e; line-height:1.5; margin-bottom:10px; }

    .footer-row { text-align:center; font-size:8px; color:#94a3b8; padding-top:10px; border-top:1px solid #f1f5f9; }

    .buyer-box { background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:8px 12px; margin-bottom:12px; display:table; width:100%; }
    .buyer-left { display:table-cell; vertical-align:middle; }
    .buyer-right { display:table-cell; vertical-align:middle; text-align:right; }
    .buyer-name { font-size:12px; font-weight:700; color:#1e293b; }
    .buyer-email { font-size:9px; color:#94a3b8; }
    .buyer-meta { font-size:9px; color:#94a3b8; }
</style>
</head>
<body>
<div class="page">

@foreach($order->attendees as $idx => $attendee)

@if($idx > 0)
<div style="page-break-before:always;"></div>
@endif

{{-- Generate QR as base64 --}}
@php
$qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=' . urlencode($attendee->qr_code) . '&format=png&qzone=1';
try {
    $ctx = stream_context_create(['http' => ['timeout' => 10, 'ignore_errors' => true]]);
    $qrRaw = @file_get_contents($qrUrl, false, $ctx);
    $qrBase64 = $qrRaw ? 'data:image/png;base64,' . base64_encode($qrRaw) : null;
} catch(\Exception $e) {
    $qrBase64 = null;
}
// Fallback: simple QR via different API
if (!$qrBase64) {
    try {
        $qrUrl2 = 'https://quickchart.io/qr?text=' . urlencode($attendee->qr_code) . '&size=180';
        $qrRaw2 = @file_get_contents($qrUrl2, false, stream_context_create(['http' => ['timeout' => 8]]));
        $qrBase64 = $qrRaw2 ? 'data:image/png;base64,' . base64_encode($qrRaw2) : null;
    } catch(\Exception $e2) {
        $qrBase64 = null;
    }
}
@endphp

<div class="ticket">
    {{-- Header --}}
    <div class="ticket-header">
        <div class="brand-row">
            <div class="brand-left">
                <div class="brand-name">Tiket<span>Acara</span></div>
                <div class="brand-sub">Platform Tiket Event Indonesia · E-TICKET</div>
            </div>
            <div class="brand-right">
                <div class="order-label">NO. PESANAN</div>
                <div class="order-num">{{ $order->order_number }}</div>
            </div>
        </div>
    </div>

    {{-- Body --}}
    <div class="ticket-body">
        <div class="event-name">{{ $order->event?->title }}</div>

        <table class="meta-table">
            <tr>
                <td class="icon">📅</td>
                <td>{{ $order->event?->event_start?->translatedFormat('d F Y') }}</td>
                <td class="icon">🕐</td>
                <td>{{ $order->event?->event_start?->format('H:i') }} – {{ $order->event?->event_end?->format('H:i') }} WIB</td>
            </tr>
            <tr>
                <td class="icon">📍</td>
                <td class="label" colspan="3">{{ $order->event?->venue_name }} · {{ $order->event?->city }}@if($order->event?->province), {{ $order->event?->province }}@endif</td>
            </tr>
            <tr>
                <td class="icon">🏢</td>
                <td colspan="3">{{ $order->event?->organizer_name ?? 'TiketAcara Organizer' }}</td>
            </tr>
        </table>

        <hr class="divider">

        {{-- Section label --}}
        <div style="font-size:9px;font-weight:700;color:#94a3b8;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">
            TIKET #{{ $idx + 1 }} dari {{ $order->attendees->count() }}
        </div>

        {{-- Attendee card --}}
        <table style="width:100%;border-collapse:collapse;border:1.5px solid #e2e8f0;border-radius:8px;margin-bottom:12px;">
            <tr>
                <td style="padding:14px;vertical-align:middle;width:60%;">
                    @php $type = $attendee->ticket?->type ?? 'regular'; @endphp
                    <span class="ticket-type type-{{ $type }}">{{ strtoupper($type) }}</span>
                    <div class="att-name">{{ $attendee->name }}</div>
                    <div class="att-email">{{ $attendee->email }}</div>
                    @if($attendee->phone)
                    <div class="att-email">{{ $attendee->phone }}</div>
                    @endif
                    <div class="att-ticket-type">{{ $attendee->ticket?->name ?? '-' }}</div>
                    <div class="att-price">{{ $attendee->ticket?->formatted_price ?? 'Gratis' }}</div>
                    @if($attendee->is_attended)
                    <div style="margin-top:6px;display:inline-block;background:#dcfce7;color:#166534;font-size:8px;font-weight:700;padding:2px 8px;border-radius:999px;">
                        ✅ SUDAH HADIR {{ $attendee->attended_at?->format('d/m H:i') }}
                    </div>
                    @endif
                </td>
                <td style="padding:14px;vertical-align:middle;text-align:center;border-left:1.5px solid #e2e8f0;width:40%;">
                    @if($qrBase64)
                    <img src="{{ $qrBase64 }}" class="qr-img" alt="QR Code">
                    @else
                    <div style="width:90px;height:90px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;margin:0 auto;">
                        <div style="font-size:8px;color:#94a3b8;text-align:center;padding:4px;">QR Code<br>{{ substr($attendee->qr_code, 0, 12) }}...</div>
                    </div>
                    @endif
                    <div class="qr-code-text">{{ $attendee->qr_code }}</div>
                </td>
            </tr>
        </table>

        {{-- Buyer info --}}
        <div class="buyer-box">
            <div class="buyer-left">
                <div class="buyer-name">{{ $order->buyer_name }}</div>
                <div class="buyer-email">{{ $order->buyer_email }}{{ $order->buyer_phone ? ' · ' . $order->buyer_phone : '' }}</div>
            </div>
            <div class="buyer-right">
                <div class="buyer-meta">Dipesan: {{ $order->created_at->format('d M Y') }}</div>
                <div class="buyer-meta">{{ $order->payment_method === 'midtrans' ? '⚡ Midtrans' : '🏦 Transfer Bank' }}</div>
            </div>
        </div>

        {{-- Total --}}
        <div class="total-box">
            <div class="total-label">Total Pembayaran</div>
            <div class="total-value">{{ $order->formatted_total }}</div>
        </div>

        {{-- Info --}}
        <div class="info-box">
            ⚠️ <strong>Penting:</strong> Tunjukkan QR code ini kepada petugas saat masuk venue. QR bersifat unik, hanya digunakan sekali untuk absensi. Tiket tidak dapat di-refund.
        </div>

        <div class="footer-row">
            TiketAcara © {{ date('Y') }} · Platform Tiket Event Indonesia · Dicetak {{ now()->format('d M Y H:i') }} WIB
        </div>
    </div>
</div>

@endforeach
</div>
</body>
</html>
