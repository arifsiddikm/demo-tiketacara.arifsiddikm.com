@extends('layouts.app')
@section('title', 'Kirim Testimoni')
@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-12">
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">💬</div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white">Kirim Testimoni</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-2 text-sm">
            Testimonimu akan tampil di <strong class="text-primary-600">halaman utama</strong> TiketAcara setelah disetujui admin
        </p>
    </div>

    {{-- Perbedaan Testimoni vs Ulasan --}}
    <div class="grid grid-cols-2 gap-3 mb-6">
        <div class="p-3 bg-primary-50 dark:bg-primary-900/20 border-2 border-primary-300 dark:border-primary-600 rounded-xl text-center">
            <div class="text-xl mb-1">💬</div>
            <div class="font-bold text-primary-700 dark:text-primary-300 text-sm">Testimoni</div>
            <div class="text-xs text-primary-600 dark:text-primary-400 mt-0.5">Tampil di homepage slider</div>
        </div>
        <div class="p-3 bg-slate-50 dark:bg-slate-700 border border-slate-200 dark:border-slate-600 rounded-xl text-center">
            <div class="text-xl mb-1">⭐</div>
            <div class="font-semibold text-slate-600 dark:text-slate-400 text-sm">Ulasan / Review</div>
            <div class="text-xs text-slate-400 mt-0.5">Tampil di halaman event</div>
            @if($order)
            <a href="{{ route('reviews.create', $order->order_number) }}" class="text-xs text-primary-600 hover:underline mt-1 block">→ Tulis Ulasan</a>
            @endif
        </div>
    </div>

    {{-- Event info --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 p-4 mb-6 flex gap-3 items-center">
        <img src="{{ $order->event?->thumbnail_url }}" class="w-14 h-14 rounded-xl object-cover flex-shrink-0"
             onerror="this.src='https://picsum.photos/seed/{{ $order->event_id }}/200/200'">
        <div class="min-w-0">
            <div class="font-bold text-slate-800 dark:text-slate-200 text-sm truncate">{{ $order->event?->title }}</div>
            <div class="text-xs text-slate-400 mt-0.5">
                <i class="fas fa-calendar text-primary-400 mr-1"></i>{{ $order->event?->event_start?->format('d M Y') }}
                <span class="mx-1">·</span>
                <i class="fas fa-map-marker-alt text-primary-400 mr-1"></i>{{ $order->event?->city }}
            </div>
            <div class="text-xs font-mono text-slate-400 mt-0.5">{{ $order->order_number }}</div>
        </div>
    </div>

    @if($existing)
    {{-- Already submitted --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 p-6 text-center">
        <div class="text-4xl mb-3">
            @if($existing->status === 'approved') ✅
            @elseif($existing->status === 'rejected') ❌
            @else ⏳
            @endif
        </div>
        <h3 class="font-bold text-slate-800 dark:text-slate-200 text-lg mb-2">
            @if($existing->status === 'approved') Testimoni Sudah Tampil di Homepage!
            @elseif($existing->status === 'rejected') Testimoni Tidak Disetujui
            @else Testimoni Menunggu Persetujuan Admin
            @endif
        </h3>
        <div class="flex items-center justify-center gap-1 my-3">
            @for($s=0;$s<$existing->rating;$s++)<i class="fas fa-star text-yellow-400 text-xl"></i>@endfor
        </div>
        <p class="text-slate-500 dark:text-slate-400 text-sm italic bg-slate-50 dark:bg-slate-700 rounded-xl p-4">"{{ $existing->content }}"</p>
        @if($existing->status === 'approved')
        <p class="text-green-600 dark:text-green-400 text-xs mt-3">
            <i class="fas fa-check-circle mr-1"></i>Disetujui {{ $existing->approved_at?->format('d M Y') }}
        </p>
        @elseif($existing->status === 'rejected')
        <p class="text-red-500 text-xs mt-3">Testimoni ini tidak memenuhi kriteria untuk ditampilkan.</p>
        @else
        <p class="text-amber-600 dark:text-amber-400 text-xs mt-3">
            <i class="fas fa-clock mr-1"></i>Sedang ditinjau oleh admin. Biasanya 1x24 jam.
        </p>
        @endif
        <a href="{{ route('checkout.finish', $order->order_number) }}" class="inline-block mt-4 text-sm text-primary-600 hover:underline">← Kembali ke Pesanan</a>
    </div>

    @else

    @if(session('error'))
    <div class="mb-4 p-3 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">{{ session('error') }}</div>
    @endif

    <form action="{{ route('testimonials.store') }}" method="POST"
          class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 p-6 space-y-5">
        @csrf
        <input type="hidden" name="order_number" value="{{ $order->order_number }}">

        {{-- Star rating --}}
        <div x-data="{ rating: {{ old('rating', 5) }} }">
            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">
                Rating Pengalaman <span class="text-red-500">*</span>
            </label>
            <div class="flex items-center gap-3">
                <div class="flex gap-1">
                    <template x-for="i in 5" :key="i">
                        <button type="button" @click="rating = i"
                            class="text-4xl transition-all hover:scale-110 focus:outline-none"
                            :class="i <= rating ? 'text-yellow-400 drop-shadow' : 'text-gray-200 dark:text-gray-600'">
                            ★
                        </button>
                    </template>
                </div>
                <input type="hidden" name="rating" :value="rating">
                <div class="text-sm font-semibold" :class="{
                    'text-red-500': rating === 1,
                    'text-orange-500': rating === 2,
                    'text-yellow-500': rating === 3,
                    'text-lime-500': rating === 4,
                    'text-green-500': rating === 5,
                }" x-text="['','😞 Sangat Buruk','😕 Kurang','😐 Cukup','😊 Bagus','🤩 Luar Biasa!'][rating]"></div>
            </div>
        </div>

        {{-- Content --}}
        <div>
            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
                Testimonimu <span class="text-red-500">*</span>
                <span class="text-slate-400 font-normal ml-1">(akan tampil di homepage)</span>
            </label>
            <textarea name="content" rows="4" required minlength="15" maxlength="500"
                style="display:block;width:100%;padding:.75rem .875rem;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;resize:vertical;box-sizing:border-box;"
                onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.15)'"
                onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'"
                class="dark:bg-slate-700 dark:text-white dark:border-slate-600"
                placeholder="Ceritakan pengalamanmu! Apa yang kamu suka? Apakah kamu rekomendasikan TiketAcara kepada temanmu?...">{{ old('content') }}</textarea>
            <div class="flex justify-between text-xs text-slate-400 mt-1">
                <span>Min. 15 karakter</span>
                <span>Maks. 500 karakter</span>
            </div>
        </div>

        {{-- Name preview --}}
        <div class="flex items-center gap-3 p-3 bg-slate-50 dark:bg-slate-700 rounded-xl text-sm">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary-400 to-purple-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                {{ substr($order->buyer_name, 0, 1) }}
            </div>
            <div>
                <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $order->buyer_name }}</div>
                <div class="text-xs text-slate-400">Tampil atas nama ini · Perlu persetujuan admin sebelum muncul</div>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('checkout.finish', $order->order_number) }}"
               class="flex-1 flex items-center justify-center gap-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-200 font-semibold py-3.5 rounded-xl transition-colors text-sm">
                Batal
            </a>
            <button type="submit"
               class="flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-700 hover:to-purple-700 text-white font-bold py-3.5 rounded-xl transition-all hover:scale-105 shadow-lg text-sm">
                <i class="fas fa-paper-plane"></i> Kirim Testimoni
            </button>
        </div>
    </form>
    @endif
</div>
@endsection
