@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Ringkasan data TiketAcara')

@section('content')
{{-- Stats cards --}}
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-6">
    @php
    $cards = [
        ['label' => 'Total Event', 'value' => number_format($stats['total_events']), 'icon' => 'fa-calendar-alt', 'gradient' => 'from-primary-500 to-purple-600', 'link' => route('admin.events.index')],
        ['label' => 'Total Transaksi', 'value' => number_format($stats['total_orders']), 'icon' => 'fa-shopping-bag', 'gradient' => 'from-blue-500 to-cyan-500', 'link' => route('admin.orders.index')],
        ['label' => 'Pendapatan', 'value' => 'Rp ' . number_format($stats['total_revenue'] / 1000) . 'K', 'icon' => 'fa-coins', 'gradient' => 'from-emerald-500 to-teal-500', 'link' => route('admin.reports.index')],
        ['label' => 'Total Hadir', 'value' => number_format($stats['total_attendees']), 'icon' => 'fa-users-check', 'gradient' => 'from-amber-500 to-orange-500', 'link' => route('admin.attendees')],
        ['label' => 'Perlu Konfirmasi', 'value' => number_format($stats['pending_orders']), 'icon' => 'fa-exclamation-circle', 'gradient' => 'from-red-500 to-pink-500', 'link' => route('admin.orders.index', ['status' => 'processing'])],
        ['label' => 'Total User', 'value' => number_format($stats['total_users']), 'icon' => 'fa-users', 'gradient' => 'from-violet-500 to-purple-500', 'link' => '#'],
    ];
    @endphp
    @foreach($cards as $card)
    <a href="{{ $card['link'] }}" class="stat-card group hover:scale-105 transition-all">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br {{ $card['gradient'] }} flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform">
                <i class="fas {{ $card['icon'] }} text-sm"></i>
            </div>
        </div>
        <div class="text-2xl font-black text-slate-900 dark:text-white">{{ $card['value'] }}</div>
        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1 font-medium">{{ $card['label'] }}</div>
    </a>
    @endforeach
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    {{-- Revenue Chart --}}
    <div class="xl:col-span-2 card p-5">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="font-bold text-slate-800 dark:text-slate-200">Pendapatan 6 Bulan Terakhir</h3>
                <p class="text-xs text-slate-400 mt-0.5">Transaksi yang sudah dikonfirmasi</p>
            </div>
            <a href="{{ route('admin.reports.index') }}" class="text-xs text-primary-600 hover:underline">Lihat Detail →</a>
        </div>
        <canvas id="revenueChart" height="100"></canvas>
    </div>

    {{-- Top Events --}}
    <div class="card p-5">
        <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4">Event Terpopuler</h3>
        <div class="space-y-3">
            @foreach($topEvents as $i => $event)
            <div class="flex items-center gap-3">
                <div class="w-7 h-7 rounded-lg bg-gradient-to-br from-primary-100 to-purple-100 dark:from-primary-900/40 dark:to-purple-900/40 flex items-center justify-center text-primary-600 dark:text-primary-400 font-black text-xs">{{ $i + 1 }}</div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-semibold text-slate-800 dark:text-slate-200 truncate">{{ $event->title }}</div>
                    <div class="text-xs text-slate-400">{{ $event->orders_count }} transaksi</div>
                </div>
                <div class="text-xs font-bold text-primary-600 dark:text-primary-400 bg-primary-50 dark:bg-primary-900/30 px-2 py-1 rounded-lg">
                    {{ $event->orders_count }}
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Recent Orders --}}
<div class="card mt-6">
    <div class="flex items-center justify-between p-5 border-b border-gray-100 dark:border-slate-700">
        <h3 class="font-bold text-slate-800 dark:text-slate-200">Transaksi Terbaru</h3>
        <a href="{{ route('admin.orders.index') }}" class="text-xs text-primary-600 hover:underline font-semibold">Lihat semua →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Order</th>
                    <th>Pembeli</th>
                    <th>Event</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr>
                    <td class="font-mono text-xs font-semibold text-primary-600 dark:text-primary-400">{{ $order->order_number }}</td>
                    <td>
                        <div class="font-semibold text-slate-800 dark:text-slate-200 text-sm">{{ $order->buyer_name }}</div>
                        <div class="text-xs text-slate-400">{{ $order->buyer_email }}</div>
                    </td>
                    <td class="text-sm text-slate-600 dark:text-slate-400 max-w-40 truncate">{{ $order->event?->title }}</td>
                    <td class="font-bold text-slate-800 dark:text-slate-200 text-sm">{{ $order->formatted_total }}</td>
                    <td>
                        <span class="text-xs px-2 py-1 rounded-full font-semibold {{ $order->payment_method === 'midtrans' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                            {{ $order->payment_method === 'midtrans' ? '⚡ Midtrans' : '🏦 TF Bank' }}
                        </span>
                    </td>
                    <td>
                        @php
                        $badgeClass = match($order->status) {
                            'completed' => 'badge-success',
                            'processing' => 'badge-warning',
                            'waiting_payment' => 'badge-info',
                            'cancelled', 'failed', 'expired' => 'badge-danger',
                            default => 'badge-gray',
                        };
                        @endphp
                        <span class="badge {{ $badgeClass }} text-xs">{{ $order->status_label }}</span>
                    </td>
                    <td>
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-secondary text-xs py-1 px-2">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(in_array($order->status, ['waiting_payment', 'processing']))
                            <form action="{{ route('admin.orders.confirm', $order) }}" method="POST" id="confirm-{{ $order->id }}">@csrf</form>
                            <button onclick="confirmAction('confirm-{{ $order->id }}', 'Konfirmasi Pembayaran?', 'Order: {{ $order->order_number }}', 'Ya, Konfirmasi')"
                                class="btn btn-sm btn-success text-xs py-1 px-2">
                                <i class="fas fa-check"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const revenueData = @json($revenueChart);
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: revenueData.map(d => d.label),
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: revenueData.map(d => d.revenue),
            backgroundColor: 'rgba(99, 102, 241, 0.15)',
            borderColor: '#6366f1',
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
        }, {
            label: 'Jumlah Order',
            data: revenueData.map(d => d.orders),
            backgroundColor: 'rgba(217, 70, 239, 0.15)',
            borderColor: '#d946ef',
            borderWidth: 2,
            borderRadius: 8,
            type: 'line',
            yAxisID: 'y1',
            tension: 0.4,
            pointBackgroundColor: '#d946ef',
        }]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { display: true, labels: { font: { size: 11 } } } },
        scales: {
            y: { beginAtZero: true, ticks: { callback: v => 'Rp ' + (v/1000).toFixed(0) + 'K', font: { size: 10 } }, grid: { color: 'rgba(148,163,184,0.1)' } },
            y1: { type: 'linear', display: true, position: 'right', beginAtZero: true, ticks: { font: { size: 10 } }, grid: { drawOnChartArea: false } }
        }
    }
});
</script>
@endpush
@endsection
