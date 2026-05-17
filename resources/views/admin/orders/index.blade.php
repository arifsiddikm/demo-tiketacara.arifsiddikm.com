@extends('layouts.admin')
@section('title', 'Transaksi')
@section('page_title', 'Manajemen Transaksi')
@section('page_subtitle', 'Kelola semua pesanan tiket')

@section('content')
{{-- Filters --}}
<div class="card p-5 mb-6">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="form-label text-xs">Cari</label>
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" name="q" value="{{ request('q') }}" class="form-input pl-9 text-sm" placeholder="No. order, nama, email...">
            </div>
        </div>
        <div class="w-40">
            <label class="form-label text-xs">Status</label>
            <select name="status" class="form-select text-sm">
                <option value="">Semua Status</option>
                @foreach(['completed' => 'Selesai', 'processing' => 'Diproses', 'waiting_payment' => 'Menunggu Bayar', 'cancelled' => 'Dibatalkan', 'expired' => 'Kadaluarsa'] as $val => $label)
                <option value="{{ $val }}" {{ request('status') == $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-40">
            <label class="form-label text-xs">Metode Bayar</label>
            <select name="payment_method" class="form-select text-sm">
                <option value="">Semua Metode</option>
                <option value="midtrans" {{ request('payment_method') == 'midtrans' ? 'selected' : '' }}>Midtrans</option>
                <option value="bank_transfer" {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary btn-sm">Reset</a>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="p-5 border-b border-gray-100 dark:border-slate-700 flex items-center justify-between">
        <h3 class="font-bold text-slate-800 dark:text-slate-200">
            Daftar Transaksi
            <span class="ml-2 text-xs bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 px-2 py-0.5 rounded-full font-semibold">{{ $orders->total() }}</span>
        </h3>
        <a href="{{ route('admin.reports.excel') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-file-excel text-green-600"></i> Export Excel
        </a>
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
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="font-mono text-xs font-bold text-primary-600 dark:text-primary-400 whitespace-nowrap">{{ $order->order_number }}</td>
                    <td>
                        <div class="font-semibold text-slate-800 dark:text-slate-200 text-sm">{{ $order->buyer_name }}</div>
                        <div class="text-xs text-slate-400">{{ $order->buyer_email }}</div>
                    </td>
                    <td class="max-w-44">
                        <div class="text-sm text-slate-700 dark:text-slate-300 truncate">{{ $order->event?->title }}</div>
                        @if($order->items->first())
                        <div class="text-xs text-slate-400">{{ $order->items->first()->ticket_name }}</div>
                        @endif
                    </td>
                    <td class="font-black text-slate-800 dark:text-slate-200 whitespace-nowrap">{{ $order->formatted_total }}</td>
                    <td>
                        <span class="text-xs px-2 py-1 rounded-full font-semibold {{ $order->payment_method === 'midtrans' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300' : 'bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-300' }}">
                            {{ $order->payment_method === 'midtrans' ? '⚡ Midtrans' : '🏦 TF Bank' }}
                        </span>
                        @if($order->transfer_proof)
                        <a href="{{ route('admin.orders.proof', $order) }}" target="_blank" class="block text-xs text-primary-600 hover:underline mt-0.5">Lihat bukti</a>
                        @endif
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
                        <span class="badge {{ $badgeClass }}">{{ $order->status_label }}</span>
                    </td>
                    <td class="text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div class="flex items-center gap-1">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-secondary btn-sm py-1 px-2 text-xs" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(in_array($order->status, ['waiting_payment', 'processing']))
                            <form action="{{ route('admin.orders.confirm', $order) }}" method="POST" id="confirm-{{ $order->id }}">@csrf</form>
                            <button onclick="confirmAction('confirm-{{ $order->id }}', 'Konfirmasi Pembayaran?', 'Order: {{ $order->order_number }}', 'Ya, Konfirmasi')"
                                class="btn btn-success btn-sm py-1 px-2 text-xs" title="Konfirmasi">
                                <i class="fas fa-check"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-12 text-slate-400">Tidak ada transaksi ditemukan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-5 border-t border-gray-100 dark:border-slate-700">
        {{ $orders->withQueryString()->links() }}
    </div>
</div>
@endsection
