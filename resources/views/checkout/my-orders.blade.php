@extends('layouts.app')
@section('title', 'Pesanan Saya')
@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-black text-slate-900 dark:text-white mb-8 flex items-center gap-3">
        <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-purple-500 rounded-xl flex items-center justify-center text-white">
            <i class="fas fa-ticket-alt text-sm"></i>
        </div>
        Pesanan Saya
    </h1>

    @if($orders->count() > 0)
    <div class="space-y-4">
        @foreach($orders as $order)
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 overflow-hidden shadow-sm hover:shadow-md transition-shadow">
            <div class="p-5 flex flex-col sm:flex-row gap-4">
                <img src="{{ $order->event?->thumbnail_url }}" class="w-full sm:w-24 h-40 sm:h-24 rounded-xl object-cover flex-shrink-0"
                     onerror="this.src='https://picsum.photos/seed/{{ $order->event_id + 600 }}/200/200'" alt="">
                <div class="flex-1 min-w-0">
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                        <div>
                            <h3 class="font-bold text-slate-900 dark:text-white leading-tight">{{ $order->event?->title }}</h3>
                            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1 flex flex-wrap gap-3">
                                <span><i class="fas fa-calendar mr-1 text-primary-400"></i>{{ $order->event?->event_start?->format('d M Y') }}</span>
                                <span><i class="fas fa-map-marker-alt mr-1 text-primary-400"></i>{{ $order->event?->city }}</span>
                            </div>
                            <div class="text-xs text-slate-400 mt-1 font-mono">{{ $order->order_number }}</div>
                        </div>
                        @php $bc = match($order->status) { 'completed' => 'badge-success', 'processing' => 'badge-warning', 'waiting_payment' => 'badge-info', 'cancelled','failed','expired' => 'badge-danger', default => 'badge-gray' }; @endphp
                        <span class="badge {{ $bc }} self-start text-xs">{{ $order->status_label }}</span>
                    </div>
                    <div class="flex items-center justify-between mt-3 pt-3 border-t border-gray-100 dark:border-slate-700">
                        <div>
                            <span class="font-black text-primary-600 dark:text-primary-400">{{ $order->formatted_total }}</span>
                            <span class="text-xs text-slate-400 ml-2">{{ $order->items->sum('quantity') }} tiket</span>
                        </div>
                        <div class="flex gap-2">
                            @if(in_array($order->status, ['waiting_payment', 'processing']))
                            <a href="{{ route('payment.show', $order->order_number) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-credit-card"></i> Bayar
                            </a>
                            @endif
                            <a href="{{ route('checkout.finish', $order->order_number) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $orders->links() }}
    </div>
    @else
    <div class="text-center py-20">
        <div class="text-7xl mb-4">🎟️</div>
        <h3 class="text-xl font-bold text-slate-700 dark:text-slate-300 mb-2">Belum ada pesanan</h3>
        <p class="text-slate-500 dark:text-slate-400 mb-6">Yuk cari event menarik dan beli tiketnya!</p>
        <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 bg-primary-600 text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-700 transition-colors">
            <i class="fas fa-search"></i> Jelajahi Event
        </a>
    </div>
    @endif
</div>
@endsection
