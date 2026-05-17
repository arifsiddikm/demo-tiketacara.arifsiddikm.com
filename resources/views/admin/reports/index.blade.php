@extends('layouts.admin')
@section('title', 'Laporan')
@section('page_title', 'Laporan & Ekspor')
@section('page_subtitle', 'Laporan transaksi dan data peserta')

@section('content')
{{-- Summary cards --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="card p-5 text-center">
        <div class="text-3xl font-black text-primary-600 dark:text-primary-400">{{ $orders->total() }}</div>
        <div class="text-sm text-slate-500 dark:text-slate-400 mt-1">Total Transaksi</div>
    </div>
    <div class="card p-5 text-center">
        <div class="text-3xl font-black text-emerald-600">Rp {{ number_format($summary['revenue'] / 1000000, 1) }}M</div>
        <div class="text-sm text-slate-500 dark:text-slate-400 mt-1">Total Pendapatan</div>
    </div>
    <div class="card p-5 text-center">
        <div class="text-3xl font-black text-amber-600">{{ $summary['pending'] }}</div>
        <div class="text-sm text-slate-500 dark:text-slate-400 mt-1">Perlu Konfirmasi</div>
    </div>
</div>

{{-- Filters --}}
<div class="card p-5 mb-6">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="w-44">
            <label class="form-label text-xs">Dari Tanggal</label>
            <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-input text-sm">
        </div>
        <div class="w-44">
            <label class="form-label text-xs">Sampai Tanggal</label>
            <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-input text-sm">
        </div>
        <div class="w-40">
            <label class="form-label text-xs">Status</label>
            <select name="status" class="form-select text-sm">
                <option value="">Semua Status</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Diproses</option>
                <option value="waiting_payment" {{ request('status') == 'waiting_payment' ? 'selected' : '' }}>Menunggu Bayar</option>
            </select>
        </div>
        <div class="w-52">
            <label class="form-label text-xs">Event</label>
            <select name="event_id" class="form-select text-sm">
                <option value="">Semua Event</option>
                @foreach($events as $event)
                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>{{ Str::limit($event->title, 30) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary btn-sm">Reset</a>
        <div class="flex gap-2 ml-auto">
            <a href="{{ route('admin.reports.pdf') }}?{{ http_build_query(request()->except('page')) }}" target="_blank" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf"></i> Export PDF
            </a>
            <a href="{{ route('admin.reports.excel') }}?{{ http_build_query(request()->except('page')) }}" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel"></i> Export Excel
            </a>
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="p-5 border-b border-gray-100 dark:border-slate-700">
        <h3 class="font-bold text-slate-800 dark:text-slate-200">Laporan Transaksi</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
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
                @forelse($orders as $order)
                <tr>
                    <td class="font-mono text-xs font-bold text-primary-600 dark:text-primary-400">{{ $order->order_number }}</td>
                    <td>
                        <div class="font-semibold text-sm">{{ $order->buyer_name }}</div>
                        <div class="text-xs text-slate-400">{{ $order->buyer_email }}</div>
                    </td>
                    <td class="text-sm max-w-40 truncate">{{ $order->event?->title }}</td>
                    <td class="text-xs text-slate-500">{{ $order->items->pluck('ticket_name')->implode(', ') }}</td>
                    <td class="font-bold whitespace-nowrap">{{ $order->formatted_total }}</td>
                    <td class="text-xs">{{ $order->payment_method === 'midtrans' ? '⚡ Midtrans' : '🏦 TF Bank' }}</td>
                    <td>
                        @php $bc = match($order->status) { 'completed' => 'badge-success', 'processing' => 'badge-warning', 'waiting_payment' => 'badge-info', default => 'badge-danger' }; @endphp
                        <span class="badge {{ $bc }} text-xs">{{ $order->status_label }}</span>
                    </td>
                    <td class="text-xs text-slate-500">{{ $order->created_at->format('d/m/Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-12 text-slate-400">Tidak ada data</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-5 border-t border-gray-100 dark:border-slate-700">
        {{ $orders->withQueryString()->links() }}
    </div>
</div>
@endsection
