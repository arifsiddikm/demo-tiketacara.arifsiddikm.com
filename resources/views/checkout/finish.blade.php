@extends('layouts.app')
@section('title', 'Pesanan ' . $order->order_number)
@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-12">

    @if(in_array($order->status, ['completed', 'paid']))
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center text-4xl mx-auto mb-4" style="animation:bounceIn .6s ease-out">✅</div>
        <h1 class="text-3xl font-black text-slate-900 dark:text-white">Pembayaran Berhasil!</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-2">Tiket Anda sudah dikirim ke <strong class="text-primary-600">{{ $order->buyer_email }}</strong></p>
    </div>
    @elseif(in_array($order->status, ['processing', 'waiting_payment']))
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-yellow-100 dark:bg-yellow-900/30 rounded-full flex items-center justify-center text-4xl mx-auto mb-4">⏳</div>
        <h1 class="text-3xl font-black text-slate-900 dark:text-white">Pesanan Dibuat!</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-2">Selesaikan pembayaran untuk mendapatkan tiket Anda.</p>
    </div>
    @else
    <div class="text-center mb-8">
        <div class="w-20 h-20 bg-slate-100 dark:bg-slate-700 rounded-full flex items-center justify-center text-4xl mx-auto mb-4">📋</div>
        <h1 class="text-3xl font-black text-slate-900 dark:text-white">Detail Pesanan</h1>
    </div>
    @endif

    {{-- Order card --}}
    <div class="bg-white dark:bg-slate-800 rounded-3xl border border-gray-100 dark:border-slate-700 overflow-hidden shadow-lg mb-6">
        <div class="bg-gradient-to-r from-primary-600 to-purple-600 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-primary-200 text-xs">No. Pesanan</p>
                    <p class="text-white font-black text-lg">{{ $order->order_number }}</p>
                </div>
                <div class="text-right">
                    @php $statusMap = ['completed'=>['✅ Selesai','bg-green-400/20 text-green-100'],'processing'=>['⏳ Diproses','bg-yellow-400/20 text-yellow-100'],'waiting_payment'=>['💳 Menunggu Bayar','bg-blue-400/20 text-blue-100'],'cancelled'=>['❌ Dibatalkan','bg-red-400/20 text-red-100']]; $si = $statusMap[$order->status] ?? ['❓ '.$order->status,'bg-white/10 text-white']; @endphp
                    <span class="inline-block text-sm font-bold px-3 py-1 rounded-full {{ $si[1] }}">{{ $si[0] }}</span>
                </div>
            </div>
        </div>

        <div class="p-5">
            {{-- Event info --}}
            <div class="flex gap-3 mb-5 pb-5 border-b border-gray-100 dark:border-slate-700">
                <img src="{{ $order->event?->thumbnail_url }}" class="w-14 h-14 rounded-xl object-cover flex-shrink-0"
                     onerror="this.src='https://picsum.photos/seed/{{ $order->event_id + 400 }}/200/200'">
                <div>
                    <div class="font-bold text-slate-800 dark:text-slate-200">{{ $order->event?->title }}</div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5 flex items-center gap-1">
                        <i class="fas fa-calendar text-primary-400"></i> {{ $order->event?->event_start?->translatedFormat('d M Y, H:i') }} WIB
                    </div>
                    <div class="text-xs text-slate-500 dark:text-slate-400 flex items-center gap-1">
                        <i class="fas fa-map-marker-alt text-primary-400"></i> {{ $order->event?->venue_name }}, {{ $order->event?->city }}
                    </div>
                </div>
            </div>

            {{-- Buyer & payment --}}
            <div class="grid grid-cols-2 gap-4 mb-5 pb-5 border-b border-gray-100 dark:border-slate-700 text-sm">
                <div><div class="text-slate-400 text-xs mb-1">Pemesan</div><div class="font-semibold text-slate-800 dark:text-slate-200">{{ $order->buyer_name }}</div></div>
                <div><div class="text-slate-400 text-xs mb-1">Email</div><div class="font-semibold text-slate-800 dark:text-slate-200 text-xs break-all">{{ $order->buyer_email }}</div></div>
                <div><div class="text-slate-400 text-xs mb-1">Metode Bayar</div><div class="font-semibold text-slate-800 dark:text-slate-200">{{ $order->payment_method === 'midtrans' ? '⚡ Midtrans' : '🏦 Transfer Bank' }}</div></div>
                <div><div class="text-slate-400 text-xs mb-1">Total</div><div class="font-black text-primary-600 dark:text-primary-400 text-lg">{{ $order->formatted_total }}</div></div>
            </div>

            {{-- QR Codes (only for completed) --}}
            @if(in_array($order->status, ['completed', 'paid']) && $order->attendees->count() > 0)
            <div id="ticket-cards">
                <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-3 flex items-center gap-2">
                    <i class="fas fa-qrcode text-primary-500"></i> QR Code Tiket Anda
                </h3>
                <div class="space-y-3">
                    @foreach($order->attendees as $attendee)
                    <div class="bg-gradient-to-br from-slate-50 to-primary-50 dark:from-slate-700 dark:to-slate-600 rounded-2xl p-4 border border-primary-100 dark:border-slate-600" id="ticket-{{ $attendee->id }}">
                        <div class="flex items-center gap-4">
                            {{-- QR --}}
                            <div class="flex-shrink-0 bg-white p-2 rounded-xl shadow-md">
                                @if($attendee->qr_image && file_exists(storage_path('app/public/' . $attendee->qr_image)))
                                <img src="{{ asset('storage/' . $attendee->qr_image) }}" class="w-20 h-20 rounded-lg" alt="QR">
                                @else
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($attendee->qr_code) }}" class="w-20 h-20 rounded-lg" alt="QR">
                                @endif
                            </div>
                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="text-xs font-bold px-2 py-0.5 rounded-full
                                        {{ $attendee->ticket?->type === 'vip' ? 'bg-yellow-100 text-yellow-800' :
                                           ($attendee->ticket?->type === 'vvip' ? 'bg-purple-100 text-purple-800' : 'bg-slate-100 text-slate-600') }}">
                                        {{ strtoupper($attendee->ticket?->type ?? 'regular') }}
                                    </span>
                                    @if($attendee->is_attended)
                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-bold">✅ Hadir</span>
                                    @endif
                                </div>
                                <div class="font-bold text-slate-800 dark:text-slate-200 text-sm">{{ $attendee->name }}</div>
                                <div class="text-xs text-slate-500 dark:text-slate-400">{{ $attendee->ticket?->name }}</div>
                                <div class="text-xs font-mono text-primary-600 dark:text-primary-400 mt-1 break-all">{{ $attendee->qr_code }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <p class="text-xs text-slate-400 text-center mt-3"><i class="fas fa-envelope mr-1"></i> QR code & PDF tiket sudah dikirim ke email Anda</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Action buttons --}}
    <div class="space-y-3">

        {{-- Download PDF --}}
        @if(in_array($order->status, ['completed', 'paid']))
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <a href="{{ route('payment.ticket.pdf', $order->order_number) }}"
               target="_blank"
               class="flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3.5 rounded-xl transition-all hover:scale-105 shadow-md text-sm">
                <i class="fas fa-file-pdf text-lg"></i>
                <div class="text-left">
                    <div>Download Tiket PDF</div>
                    <div class="text-red-200 text-xs font-normal">Lengkap dengan QR code</div>
                </div>
            </a>

            <button onclick="downloadTicketImage()"
               class="flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3.5 rounded-xl transition-all hover:scale-105 shadow-md text-sm">
                <i class="fas fa-image text-lg"></i>
                <div class="text-left">
                    <div>Download Gambar JPG</div>
                    <div class="text-indigo-200 text-xs font-normal">Bagikan ke media sosial</div>
                </div>
            </button>
        </div>
        @endif

        {{-- Review & Testimoni buttons (completed only) --}}
        @if(in_array($order->status, ['completed', 'paid']))
        @php
            $hasReview     = \App\Models\Review::where('order_id', $order->id)->exists();
            $hasTestimoni  = \App\Models\Testimonial::where('order_id', $order->id)->exists();
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            {{-- Ulasan (event) --}}
            <a href="{{ route('reviews.create', $order->order_number) }}"
               class="flex items-center justify-center gap-2 font-bold py-3.5 rounded-xl transition-all text-sm shadow-sm
                      {{ $hasReview ? 'bg-green-100 dark:bg-green-900/20 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-700' : 'bg-amber-500 hover:bg-amber-600 text-white hover:scale-105' }}">
                <i class="fas fa-star"></i>
                <div class="text-left leading-tight">
                    <div>{{ $hasReview ? '✅ Ulasan Terkirim' : 'Tulis Ulasan Event' }}</div>
                    <div class="font-normal text-xs opacity-80">Tampil di halaman event</div>
                </div>
            </a>
            {{-- Testimoni (homepage) --}}
            <a href="{{ route('testimonials.create', $order->order_number) }}"
               class="flex items-center justify-center gap-2 font-bold py-3.5 rounded-xl transition-all text-sm shadow-sm
                      {{ $hasTestimoni ? 'bg-blue-100 dark:bg-blue-900/20 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-700' : 'bg-primary-600 hover:bg-primary-700 text-white hover:scale-105' }}">
                <i class="fas fa-quote-left"></i>
                <div class="text-left leading-tight">
                    <div>{{ $hasTestimoni ? '✅ Testimoni Terkirim' : 'Kirim Testimoni' }}</div>
                    <div class="font-normal text-xs opacity-80">Tampil di homepage</div>
                </div>
            </a>
        </div>
        @endif

        {{-- Pay button for pending --}}
        @if(in_array($order->status, ['waiting_payment', 'processing']))
        <a href="{{ route('payment.show', $order->order_number) }}"
           class="flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-bold py-4 rounded-xl transition-colors text-base">
            💳 Selesaikan Pembayaran
        </a>
        @endif

        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('events.index') }}"
               class="flex items-center justify-center gap-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 font-semibold py-3.5 rounded-xl transition-colors text-sm">
                🎪 Cari Event Lain
            </a>
            @auth
            <a href="{{ route('checkout.my-orders') }}"
               class="flex items-center justify-center gap-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 font-semibold py-3.5 rounded-xl transition-colors text-sm">
                📋 Semua Pesanan
            </a>
            @endauth
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script>
async function downloadTicketImage() {
    const btn = event.currentTarget;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin text-lg"></i> <div class="text-left"><div>Membuat gambar...</div></div>';

    try {
        const el = document.getElementById('ticket-cards');
        if (!el) {
            Swal.fire({ icon:'error', title:'Gagal', text:'Elemen tiket tidak ditemukan.', confirmButtonColor:'#6366f1' });
            return;
        }

        const canvas = await html2canvas(el, {
            scale: 2,
            useCORS: true,
            backgroundColor: '#ffffff',
            logging: false,
        });

        const link = document.createElement('a');
        link.download = 'tiket-{{ $order->order_number }}.jpg';
        link.href = canvas.toDataURL('image/jpeg', 0.95);
        link.click();

        Swal.fire({ icon:'success', title:'Berhasil!', text:'Gambar tiket berhasil didownload.', timer:2000, showConfirmButton:false, toast:true, position:'top-end' });
    } catch(e) {
        Swal.fire({ icon:'error', title:'Gagal', text:'Gagal membuat gambar. Coba download PDF saja.', confirmButtonColor:'#6366f1' });
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-image text-lg"></i> <div class="text-left"><div>Download Gambar JPG</div><div class="text-indigo-200 text-xs font-normal">Bagikan ke media sosial</div></div>';
    }
}
</script>
@endpush

<style>
@keyframes bounceIn {
    0% { transform: scale(0.3); opacity:0; }
    60% { transform: scale(1.1); }
    80% { transform: scale(0.9); }
    100% { transform: scale(1); opacity:1; }
}
</style>
@endsection
