@extends('layouts.app')
@section('title', 'Tulis Ulasan')
@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-12">
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">⭐</div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white">Bagikan Pengalamanmu</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm">Ulasanmu membantu calon peserta lain memilih event yang tepat</p>
    </div>

    {{-- Event info --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 p-5 mb-6 flex gap-4">
        <img src="{{ $order->event?->thumbnail_url }}" class="w-16 h-16 rounded-xl object-cover flex-shrink-0"
             onerror="this.src='https://picsum.photos/seed/{{ $order->event_id }}/200/200'">
        <div>
            <div class="font-bold text-slate-800 dark:text-slate-200">{{ $order->event?->title }}</div>
            <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">
                <i class="fas fa-calendar text-primary-400 mr-1"></i>{{ $order->event?->event_start?->format('d M Y') }}
                &nbsp;·&nbsp;
                <i class="fas fa-map-marker-alt text-primary-400 mr-1"></i>{{ $order->event?->city }}
            </div>
            <div class="text-xs text-slate-400 mt-0.5 font-mono">{{ $order->order_number }}</div>
        </div>
    </div>

    @if($existing)
    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-2xl p-6 text-center">
        <div class="text-4xl mb-3">📝</div>
        <h3 class="font-bold text-blue-800 dark:text-blue-300 text-lg">Ulasan Sudah Dikirim</h3>
        <div class="flex items-center justify-center gap-1 my-3">
            @for($s = 0; $s < $existing->rating; $s++)<i class="fas fa-star text-yellow-400 text-xl"></i>@endfor
        </div>
        <p class="text-blue-600 dark:text-blue-400 text-sm italic">"{{ $existing->content }}"</p>
        <div class="mt-3">
            @if($existing->status === 'pending')
            <span class="badge bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-bold">⏳ Menunggu Persetujuan Admin</span>
            @elseif($existing->status === 'approved')
            <span class="badge bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold">✅ Sudah Ditampilkan</span>
            @else
            <span class="badge bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-bold">❌ Ditolak Admin</span>
            @endif
        </div>
        <a href="{{ route('checkout.finish', $order->order_number) }}" class="inline-block mt-4 text-sm text-primary-600 hover:underline">← Kembali ke Pesanan</a>
    </div>

    @else

    @if(session('error'))
    <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">{{ session('error') }}</div>
    @endif

    <form action="{{ route('reviews.store') }}" method="POST"
          class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 p-6">
        @csrf
        <input type="hidden" name="order_number" value="{{ $order->order_number }}">

        {{-- Rating stars --}}
        <div class="mb-6" x-data="{ rating: 5 }">
            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">Rating <span class="text-red-500">*</span></label>
            <div class="flex items-center gap-2">
                <template x-for="i in 5" :key="i">
                    <button type="button" @click="rating = i"
                        class="text-3xl transition-transform hover:scale-110 focus:outline-none"
                        :class="i <= rating ? 'text-yellow-400' : 'text-gray-200 dark:text-gray-600'">
                        ★
                    </button>
                </template>
                <input type="hidden" name="rating" :value="rating">
                <span class="text-sm text-slate-500 dark:text-slate-400 ml-2" x-text="['','Sangat Buruk','Buruk','Cukup','Bagus','Sangat Bagus'][rating]"></span>
            </div>
        </div>

        {{-- Review content --}}
        <div class="mb-6">
            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Ulasan <span class="text-red-500">*</span></label>
            <textarea name="content" rows="5" required minlength="10" maxlength="1000"
                style="display:block;width:100%;padding:.75rem .875rem;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;resize:vertical;box-sizing:border-box;"
                onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.15)'"
                onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'"
                class="dark:bg-slate-700 dark:text-white dark:border-slate-600"
                placeholder="Ceritakan pengalamanmu di event ini. Apa yang kamu sukai? Apakah sesuai ekspektasi? Bagaimana pelayanannya?...">{{ old('content') }}</textarea>
            <div class="flex justify-between text-xs text-slate-400 mt-1">
                <span>Min. 10 karakter</span>
                <span>Maks. 1000 karakter</span>
            </div>
        </div>

        {{-- Reviewer info --}}
        <div class="bg-slate-50 dark:bg-slate-700 rounded-xl p-3 mb-5 text-sm">
            <div class="text-slate-400 text-xs mb-1">Ulasan akan ditampilkan atas nama:</div>
            <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $order->buyer_name }}</div>
            <div class="text-slate-400 text-xs mt-1">Ulasan akan ditinjau admin sebelum ditampilkan publik</div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('checkout.finish', $order->order_number) }}"
               class="flex-1 flex items-center justify-center gap-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 font-semibold py-3.5 rounded-xl transition-colors text-sm">
                Batal
            </a>
            <button type="submit"
                class="flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-700 hover:to-purple-700 text-white font-bold py-3.5 rounded-xl transition-all hover:scale-105 shadow-lg text-sm">
                <i class="fas fa-paper-plane"></i> Kirim Ulasan
            </button>
        </div>
    </form>
    @endif
</div>
@endsection
