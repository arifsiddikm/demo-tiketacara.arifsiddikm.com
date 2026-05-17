@extends('layouts.app')
@section('title', 'TiketAcara — Platform Tiket Event Indonesia')
@section('meta_description', 'Beli tiket event online mudah & aman. Seminar, konser, workshop, festival, dan ribuan event menarik di seluruh Indonesia.')

@section('content')

{{-- ===== HERO SECTION ===== --}}
<section class="relative min-h-screen flex items-center overflow-hidden bg-slate-900" id="hero">
    {{-- BG image from Unsplash --}}
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1600&q=80&auto=format&fit=crop"
             alt="" class="w-full h-full object-cover opacity-[0.18]">
    </div>
    <div class="absolute inset-0" style="background-image:linear-gradient(rgba(99,102,241,0.08) 1px,transparent 1px),linear-gradient(90deg,rgba(99,102,241,0.08) 1px,transparent 1px);background-size:40px 40px;"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-slate-900/95 via-primary-900/75 to-purple-900/80"></div>
    <div class="absolute top-20 left-10 w-72 h-72 bg-primary-500/20 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-purple-500/20 rounded-full blur-3xl animate-pulse" style="animation-delay:2s"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="text-center lg:text-left" style="animation:slideUp .8s ease-out both">
                <div class="inline-flex items-center gap-2 bg-primary-500/20 border border-primary-500/30 rounded-full px-4 py-2 text-primary-300 text-sm font-medium mb-6">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    🎉 Platform Tiket Event #1 Indonesia
                </div>
                <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-black text-white leading-tight mb-6">
                    Temukan &amp;<br>
                    <span class="bg-gradient-to-r from-primary-400 via-purple-400 to-pink-400 bg-clip-text text-transparent">Beli Tiket Event</span><br>Impianmu
                </h1>
                <p class="text-slate-300 text-lg leading-relaxed mb-8 max-w-xl mx-auto lg:mx-0">
                    Seminar, konser, workshop, festival &amp; lebih dari <strong class="text-white">{{ number_format($stats['total_events']) }}+ event</strong> menarik di seluruh Indonesia.
                </p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center lg:justify-start">
                    <a href="{{ route('events.index') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-primary-500 to-purple-600 hover:from-primary-600 hover:to-purple-700 text-white font-bold px-8 py-4 rounded-xl transition-all hover:scale-105 shadow-lg shadow-primary-500/30 text-base">
                        <i class="fas fa-search"></i> Jelajahi Event
                    </a>
                    <a href="#cara-kerja" class="inline-flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold px-8 py-4 rounded-xl transition-all text-base backdrop-blur">
                        <i class="fas fa-play"></i> Cara Kerja
                    </a>
                </div>
                <div class="flex flex-wrap gap-6 justify-center lg:justify-start mt-10">
                    <div class="text-center"><div class="text-2xl font-black text-white">{{ number_format($stats['total_events']) }}+</div><div class="text-xs text-slate-400">Event Tersedia</div></div>
                    <div class="w-px bg-slate-700"></div>
                    <div class="text-center"><div class="text-2xl font-black text-white">{{ number_format($stats['total_buyers']) }}+</div><div class="text-xs text-slate-400">Pembeli</div></div>
                    <div class="w-px bg-slate-700"></div>
                    <div class="text-center"><div class="text-2xl font-black text-white">{{ number_format($stats['total_cities']) }}+</div><div class="text-xs text-slate-400">Kota</div></div>
                    <div class="w-px bg-slate-700"></div>
                    <div class="text-center"><div class="text-2xl font-black text-white">{{ number_format($stats['total_tickets']) }}+</div><div class="text-xs text-slate-400">Tiket Terjual</div></div>
                </div>
            </div>
            <div class="hidden lg:block relative">
                <div class="relative h-[480px]">
                    <div class="absolute top-8 left-8 right-8 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 shadow-2xl" style="animation:float 6s ease-in-out infinite">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary-400 to-purple-500 flex items-center justify-center text-white text-xl">🎤</div>
                            <div><div class="text-white font-bold text-sm">Indonesia Tech Summit 2025</div><div class="text-slate-300 text-xs">Jakarta · 2 bulan lagi</div></div>
                        </div>
                        <div class="flex items-center justify-between">
                            <div><div class="text-xs text-slate-400">Mulai dari</div><div class="text-primary-300 font-black text-lg">Rp 500.000</div></div>
                            <span class="bg-green-500/20 border border-green-500/30 text-green-300 text-xs font-semibold px-3 py-1 rounded-full">✅ Tersedia</span>
                        </div>
                    </div>
                    <div class="absolute top-44 right-0 w-64 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 shadow-2xl" style="animation:float 6s ease-in-out 2s infinite">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-pink-400 to-red-500 flex items-center justify-center text-white">🎵</div>
                            <div><div class="text-white font-semibold text-xs">Java Jazz Festival</div><div class="text-slate-400 text-xs">Kemayoran, Jakarta</div></div>
                        </div>
                        <div class="w-full bg-white/10 rounded-full h-1.5 mt-2"><div class="bg-gradient-to-r from-pink-400 to-red-400 h-1.5 rounded-full" style="width:78%"></div></div>
                        <div class="text-xs text-slate-400 mt-1">78% tiket terjual</div>
                    </div>
                    <div class="absolute bottom-12 left-0 w-56 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-4 shadow-2xl" style="animation:float 6s ease-in-out 3.5s infinite">
                        <div class="text-2xl mb-1">🏆</div>
                        <div class="text-white font-semibold text-xs">Hackathon Nasional 2025</div>
                        <div class="text-slate-400 text-xs">Yogyakarta</div>
                        <div class="flex items-center gap-1 mt-2">@for($i=0;$i<5;$i++)<i class="fas fa-star text-yellow-400 text-xs"></i>@endfor<span class="text-slate-400 text-xs ml-1">4.9</span></div>
                    </div>
                    <div class="absolute bottom-0 right-8 bg-gradient-to-br from-primary-500 to-purple-600 rounded-2xl p-4 shadow-2xl text-center" style="animation:float 6s ease-in-out 1s infinite">
                        <div class="text-3xl mb-1">📱</div>
                        <div class="text-white text-xs font-bold">QR Tiket</div>
                        <div class="text-white/70 text-xs">di Email</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 60L60 50C120 40 240 20 360 15C480 10 600 20 720 25C840 30 960 30 1080 25C1200 20 1320 10 1380 5L1440 0V60H0Z" fill="white" class="dark:fill-slate-900"/>
        </svg>
    </div>
</section>

{{-- ===== STATS ===== --}}
<section class="py-16 bg-white dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([['🎪','Event Tersedia',number_format($stats['total_events']),'from-primary-500 to-purple-500'],['🎟️','Tiket Terjual',number_format($stats['total_tickets']),'from-pink-500 to-rose-500'],['👥','Pembeli Aktif',number_format($stats['total_buyers']),'from-amber-500 to-orange-500'],['🌆','Kota Indonesia',number_format($stats['total_cities']).'+','from-emerald-500 to-teal-500']] as $s)
            <div class="text-center p-6 rounded-2xl border border-gray-100 dark:border-slate-700 hover:shadow-lg transition-all group">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br {{ $s[3] }} flex items-center justify-center text-2xl mx-auto mb-3 group-hover:scale-110 transition-transform shadow-lg">{{ $s[0] }}</div>
                <div class="text-3xl font-black text-slate-900 dark:text-white">{{ $s[2] }}</div>
                <div class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ $s[1] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== FEATURED EVENTS ===== --}}
@if($featuredEvents->count() > 0)
<section class="py-16 bg-slate-50 dark:bg-slate-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div>
                <span class="text-xs font-bold text-primary-600 uppercase tracking-wider bg-primary-50 dark:bg-primary-900/30 px-3 py-1 rounded-full">⭐ Unggulan</span>
                <h2 class="text-3xl font-black text-slate-900 dark:text-white mt-3">Event Pilihan Untukmu</h2>
            </div>
            <a href="{{ route('events.index') }}" class="hidden sm:flex items-center gap-2 text-primary-600 dark:text-primary-400 font-semibold hover:underline text-sm">Lihat semua <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($featuredEvents as $event)@include('partials.event-card', ['event' => $event])@endforeach
        </div>
    </div>
</section>
@endif

{{-- ===== CATEGORIES ===== --}}
<section class="py-16 bg-white dark:bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <span class="text-xs font-bold text-primary-600 uppercase tracking-wider bg-primary-50 dark:bg-primary-900/30 px-3 py-1 rounded-full">Kategori</span>
            <h2 class="text-3xl font-black text-slate-900 dark:text-white mt-3">Jelajahi Berdasarkan Kategori</h2>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($categories as $cat)
            <a href="{{ route('events.index', ['category' => $cat->slug]) }}"
               class="group flex flex-col items-center p-5 rounded-2xl border-2 border-transparent hover:border-primary-200 dark:hover:border-primary-700 hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-all text-center">
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center text-2xl mb-3 group-hover:scale-110 transition-transform shadow-md" style="background:{{ $cat->color }}20;border:2px solid {{ $cat->color }}40">{{ $cat->icon ?? '🎪' }}</div>
                <div class="font-semibold text-slate-800 dark:text-slate-200 text-sm">{{ $cat->name }}</div>
                <div class="text-xs text-slate-400 mt-1">{{ $cat->events_count }} event</div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CITY ===== --}}
@if($eventsByCity->count() > 0)
<section class="py-16 bg-gradient-to-br from-primary-600 to-purple-700 relative overflow-hidden">
    <div class="absolute inset-0" style="background-image:linear-gradient(rgba(255,255,255,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.05) 1px,transparent 1px);background-size:40px 40px;"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-xs font-bold text-primary-200 uppercase tracking-wider bg-white/10 px-3 py-1 rounded-full">📍 Lokasi</span>
        <h2 class="text-3xl font-black text-white mt-3 mb-8">Event di Kotamu</h2>
        <div class="flex flex-wrap justify-center gap-3">
            @foreach($eventsByCity as $cityData)
            <a href="{{ route('events.index', ['city' => $cityData->city]) }}" class="flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur text-white font-semibold px-5 py-3 rounded-xl transition-all hover:scale-105 text-sm">
                <i class="fas fa-map-marker-alt text-xs"></i> {{ $cityData->city }}
                <span class="bg-white/20 text-xs px-2 py-0.5 rounded-full">{{ $cityData->total }}</span>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ===== LATEST EVENTS ===== --}}
<section class="py-16 bg-slate-50 dark:bg-slate-800/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div>
                <span class="text-xs font-bold text-primary-600 uppercase tracking-wider bg-primary-50 dark:bg-primary-900/30 px-3 py-1 rounded-full">🔥 Terbaru</span>
                <h2 class="text-3xl font-black text-slate-900 dark:text-white mt-3">Event Terbaru</h2>
            </div>
            <a href="{{ route('events.index') }}" class="hidden sm:flex items-center gap-2 text-primary-600 dark:text-primary-400 font-semibold hover:underline text-sm">Lihat semua <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($latestEvents as $event)@include('partials.event-card', ['event' => $event, 'compact' => true])@endforeach
        </div>
    </div>
</section>

{{-- ===== HOW IT WORKS — INTERACTIVE ===== --}}
<section class="py-20 bg-white dark:bg-slate-900" id="cara-kerja">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-xs font-bold text-primary-600 uppercase tracking-wider bg-primary-50 dark:bg-primary-900/30 px-3 py-1 rounded-full">CARA KERJA</span>
            <h2 class="text-4xl font-black text-slate-900 dark:text-white mt-4">Mudah &amp; <span class="gradient-text">Menyenangkan!</span></h2>
            <p class="text-slate-500 dark:text-slate-400 mt-3 max-w-lg mx-auto">Dari cari event sampai scan QR masuk venue — simpel, cepat, dan seru.</p>
        </div>

        <div x-data="howitworks()" class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-2">
                @php $steps=[['fa-search','from-primary-500 to-purple-500','border-primary-300 dark:border-primary-600 bg-primary-50 dark:bg-primary-900/20','Cari & Pilih Event','Browse ribuan event dari seminar, konser, workshop, festival, dan banyak lagi. Filter sesuai lokasi, kategori, dan harga.'],['fa-ticket-alt','from-pink-500 to-rose-500','border-pink-300 dark:border-pink-600 bg-pink-50 dark:bg-pink-900/20','Pilih Tiket & Checkout','Pilih jenis tiket (Regular/VIP/VVIP), isi data diri, pilih metode pembayaran. Bisa checkout tanpa login!'],['fa-credit-card','from-amber-500 to-orange-500','border-amber-300 dark:border-amber-600 bg-amber-50 dark:bg-amber-900/20','Bayar dengan Mudah','GoPay, QRIS, Virtual Account, Transfer Bank — semua tersedia. Pembayaran aman dan terenkripsi dengan teknologi terkini.'],['fa-qrcode','from-emerald-500 to-teal-500','border-emerald-300 dark:border-emerald-600 bg-emerald-50 dark:bg-emerald-900/20','Terima QR & Hadir!','QR code + PDF tiket langsung dikirim ke email. Tunjukkan QR saat event untuk scan absensi otomatis.']]; @endphp
                @foreach($steps as $idx => $step)
                <div @click="setActive({{ $idx }})" class="flex gap-4 p-4 rounded-2xl border-2 cursor-pointer transition-all duration-300"
                     :class="active === {{ $idx }} ? '{{ $step[2] }}' : 'border-transparent hover:bg-slate-50 dark:hover:bg-slate-800'">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br {{ $step[1] }} flex items-center justify-center text-white shadow-lg transition-transform duration-300"
                             :class="active === {{ $idx }} ? 'scale-110' : 'scale-100'">
                            <i class="fas {{ $step[0] }}"></i>
                        </div>
                    </div>
                    <div class="flex-1">
                        <div class="text-xs text-slate-400 font-semibold uppercase tracking-wider">LANGKAH {{ $idx+1 }}</div>
                        <h3 class="font-bold text-slate-900 dark:text-white text-base">{{ $step[3] }}</h3>
                        <div x-show="active === {{ $idx }}" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                            <p class="text-slate-500 dark:text-slate-400 text-sm mt-1 leading-relaxed">{{ $step[4] }}</p>
                        </div>
                    </div>
                    <div class="flex-shrink-0 self-center" x-show="active === {{ $idx }}">
                        <div class="w-2 h-2 rounded-full bg-gradient-to-br {{ $step[1] }}"></div>
                    </div>
                </div>
                @endforeach
                <div class="mt-3 bg-slate-100 dark:bg-slate-800 rounded-full h-1.5 overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-primary-500 to-purple-500 rounded-full transition-all duration-75" :style="'width:'+progress+'%'"></div>
                </div>
                <p class="text-xs text-center text-slate-400 mt-1">Auto-advance setiap 3 detik · Klik untuk pilih</p>
            </div>

            {{-- Dynamic right preview --}}
            <div class="relative min-h-80">
                {{-- Step 0 --}}
                <div x-show="active===0" x-transition:enter="transition ease-out duration-400" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                     class="bg-gradient-to-br from-primary-600 to-purple-700 rounded-3xl p-1 shadow-2xl absolute inset-0">
                    <div class="bg-slate-900 rounded-3xl p-6 h-full">
                        <div class="flex items-center gap-2 mb-4"><div class="flex gap-1.5"><div class="w-3 h-3 rounded-full bg-red-400"></div><div class="w-3 h-3 rounded-full bg-yellow-400"></div><div class="w-3 h-3 rounded-full bg-green-400"></div></div><div class="flex-1 bg-slate-800 rounded-lg px-3 py-1 text-slate-500 text-xs">tiketacara.com/events</div></div>
                        <div class="bg-slate-800 rounded-xl p-3 mb-3 flex items-center gap-2"><i class="fas fa-search text-slate-500 text-sm"></i><span class="text-slate-400 text-sm">Cari event seru...</span></div>
                        <div class="space-y-2">@foreach($latestEvents->take(3) as $ev)<div class="bg-slate-800 rounded-xl p-3 flex items-center justify-between"><div><div class="text-white text-xs font-semibold">{{ Str::limit($ev->title,28) }}</div><div class="text-slate-500 text-xs">{{ $ev->city }}</div></div><span class="text-primary-400 text-xs font-bold">Rp {{ number_format($ev->min_price/1000) }}K</span></div>@endforeach</div>
                    </div>
                </div>
                {{-- Step 1 --}}
                <div x-show="active===1" x-transition:enter="transition ease-out duration-400" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                     class="bg-gradient-to-br from-pink-500 to-rose-600 rounded-3xl p-1 shadow-2xl absolute inset-0">
                    <div class="bg-slate-900 rounded-3xl p-6 h-full">
                        <div class="text-white font-bold mb-4 flex items-center gap-2"><i class="fas fa-ticket-alt text-pink-400"></i> Pilih Tiket</div>
                        <div class="space-y-2 mb-4">
                            <div class="bg-pink-500/20 border-2 border-pink-400 rounded-xl p-3 flex justify-between"><div><div class="text-white text-sm font-bold">VIP</div><div class="text-pink-300 text-xs">Akses area eksklusif</div></div><div class="text-pink-300 font-black">Rp 1.2Jt</div></div>
                            <div class="bg-slate-800 rounded-xl p-3 flex justify-between"><div class="text-slate-300 text-sm">Regular</div><div class="text-slate-400 font-bold">Rp 350K</div></div>
                        </div>
                        <div class="bg-slate-800 rounded-xl p-3"><div class="text-slate-400 text-xs mb-2">Data Pemesan</div><div class="space-y-2"><div class="bg-slate-700 rounded-lg h-7 animate-pulse"></div><div class="bg-slate-700 rounded-lg h-7 w-3/4 animate-pulse"></div></div></div>
                    </div>
                </div>
                {{-- Step 2 --}}
                <div x-show="active===2" x-transition:enter="transition ease-out duration-400" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                     class="bg-gradient-to-br from-amber-500 to-orange-600 rounded-3xl p-1 shadow-2xl absolute inset-0">
                    <div class="bg-slate-900 rounded-3xl p-6 h-full">
                        <div class="text-white font-bold mb-4 flex items-center gap-2"><i class="fas fa-shield-alt text-amber-400"></i> Pembayaran Aman</div>
                        <div class="grid grid-cols-2 gap-2 mb-4">@foreach(['QRIS','GoPay','VA Bank','Kartu Kredit'] as $pm)<div class="bg-slate-800 rounded-xl p-3 text-center text-xs text-slate-300 font-semibold">{{ $pm }}</div>@endforeach</div>
                        <div class="bg-amber-500/20 border border-amber-500/40 rounded-xl p-3 flex items-center justify-between mb-2">
                            <span class="text-amber-300 text-sm font-semibold">Total Bayar</span><span class="text-white font-black text-lg">Rp 1.200.000</span>
                        </div>
                        <div class="text-center text-xs text-slate-500 flex items-center justify-center gap-1 mt-2"><i class="fas fa-lock text-green-400"></i> SSL Encrypted · Aman & Terjamin</div>
                    </div>
                </div>
                {{-- Step 3 --}}
                <div x-show="active===3" x-transition:enter="transition ease-out duration-400" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                     class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-3xl p-1 shadow-2xl absolute inset-0">
                    <div class="bg-slate-900 rounded-3xl p-6 h-full text-center flex flex-col items-center justify-center">
                        <div class="text-5xl mb-2">✅</div>
                        <div class="text-white font-black text-lg mb-1">Pembayaran Berhasil!</div>
                        <div class="text-emerald-300 text-xs mb-4">Tiket & QR dikirim ke email Anda</div>
                        <div class="bg-white rounded-2xl p-3 inline-block mb-3 shadow-lg">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=TIKETACARA-DEMO" class="w-24 h-24 rounded" alt="QR">
                        </div>
                        <div class="text-white font-bold text-sm">Indonesia Tech Summit 2025</div>
                        <div class="text-slate-400 text-xs mt-1">VIP · Seat A-12</div>
                        <div class="mt-3 flex gap-2 justify-center">
                            <span class="bg-emerald-500/20 text-emerald-300 text-xs px-2 py-1 rounded-full font-semibold">📧 Email Terkirim</span>
                            <span class="bg-blue-500/20 text-blue-300 text-xs px-2 py-1 rounded-full font-semibold">📄 PDF Tiket</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== TESTIMONIALS AUTO SLIDER ===== --}}
@if($testimonials->count() > 0)
<section class="py-16 bg-slate-50 dark:bg-slate-800/50 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <span class="text-xs font-bold text-primary-600 uppercase tracking-wider bg-primary-50 dark:bg-primary-900/30 px-3 py-1 rounded-full">💬 Testimoni</span>
            <h2 class="text-3xl font-black text-slate-900 dark:text-white mt-3">Kata Mereka yang Sudah Pakai TiketAcara</h2>
        </div>
        <div x-data="testimonialSlider()" class="relative">
            <div class="overflow-hidden">
                <div class="flex gap-5 transition-transform duration-700 ease-in-out"
                     :style="'transform: translateX(-' + (current * 336) + 'px)'">
                    @foreach(array_merge($testimonials->all(), $testimonials->take(3)->all()) as $testi)
                    <div class="flex-shrink-0 w-80 bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center gap-1 mb-3">@for($s=0;$s<($testi->rating??5);$s++)<i class="fas fa-star text-yellow-400 text-sm"></i>@endfor</div>
                        <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed italic">"{{ $testi->content }}"</p>
                        <div class="flex items-center gap-3 mt-4 pt-4 border-t border-gray-100 dark:border-slate-700">
                            <div class="w-9 h-9 rounded-full bg-gradient-to-br from-primary-400 to-purple-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">{{ substr($testi->name,0,1) }}</div>
                            <div><div class="font-semibold text-slate-800 dark:text-slate-200 text-sm">{{ $testi->name }}</div><div class="text-xs text-slate-400">{{ $testi->title }}</div></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="flex items-center justify-center gap-4 mt-8">
                <button @click="prev()" class="w-10 h-10 rounded-full bg-white dark:bg-slate-700 border border-gray-200 dark:border-slate-600 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-primary-50 hover:text-primary-600 transition-all shadow-sm"><i class="fas fa-chevron-left text-xs"></i></button>
                <div class="flex gap-2">
                    <template x-for="(t,i) in {{ $testimonials->count() }}" :key="i">
                        <button @click="goTo(i)" class="h-2 rounded-full transition-all duration-300" :class="current===i ? 'bg-primary-600 w-6' : 'bg-slate-300 dark:bg-slate-600 w-2'"></button>
                    </template>
                </div>
                <button @click="next()" class="w-10 h-10 rounded-full bg-white dark:bg-slate-700 border border-gray-200 dark:border-slate-600 flex items-center justify-center text-slate-600 dark:text-slate-300 hover:bg-primary-50 hover:text-primary-600 transition-all shadow-sm"><i class="fas fa-chevron-right text-xs"></i></button>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ===== CTA ===== --}}
<section class="py-20 px-4 bg-white dark:bg-slate-900 relative overflow-hidden">
    <div class="absolute inset-0" style="background-image:linear-gradient(rgba(99,102,241,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(99,102,241,.04) 1px,transparent 1px);background-size:40px 40px;"></div>
    <div class="max-w-6xl mx-auto relative">
        <div class="relative bg-gradient-to-br from-primary-600 via-purple-600 to-pink-600 rounded-3xl overflow-hidden shadow-2xl">
            <div class="absolute inset-0" style="background-image:linear-gradient(rgba(255,255,255,.06) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.06) 1px,transparent 1px);background-size:32px 32px;"></div>
            <div class="absolute -top-16 -left-16 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-16 -right-16 w-80 h-80 bg-pink-500/20 rounded-full blur-3xl"></div>
            <div class="relative grid grid-cols-1 lg:grid-cols-2">
                <div class="p-10 sm:p-14">
                    <div class="inline-flex items-center gap-2 bg-white/15 border border-white/25 rounded-full px-4 py-2 text-white/90 text-sm font-medium mb-6">
                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span> {{ number_format($stats['total_buyers']) }}+ pembeli aktif
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-black text-white leading-tight mb-4">Siap Cari Event <br><span class="text-yellow-300">Seru Hari Ini?</span></h2>
                    <p class="text-white/80 text-base leading-relaxed mb-8">Ribuan event menanti! Dari seminar eksklusif, konser seru, hingga festival budaya — semuanya ada di TiketAcara. Daftar gratis dan mulai beli tiket sekarang.</p>
                    <div class="flex flex-col sm:flex-row gap-3 mb-8">
                        <a href="{{ route('events.index') }}" class="inline-flex items-center justify-center gap-2 bg-white text-primary-700 font-black px-8 py-4 rounded-xl hover:bg-gray-50 transition-all hover:scale-105 shadow-lg text-base">
                            <i class="fas fa-search"></i> Jelajahi Event
                        </a>
                        @guest
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 bg-white/15 hover:bg-white/25 border-2 border-white/30 text-white font-bold px-8 py-4 rounded-xl transition-all text-base">
                            <i class="fas fa-user-plus"></i> Daftar Gratis
                        </a>
                        @endguest
                    </div>
                    <div class="flex flex-wrap gap-3">
                        @foreach(['🔒 Pembayaran Aman','📱 QR Tiket Digital','⚡ Konfirmasi Instan','🎯 100% Terpercaya'] as $b)
                        <div class="text-white/80 text-xs font-semibold bg-white/10 px-3 py-1.5 rounded-full">{{ $b }}</div>
                        @endforeach
                    </div>
                </div>
                <div class="p-10 sm:p-14 lg:pl-4 flex flex-col justify-center">
                    <div class="space-y-3">
                        @foreach([['🎟️','Tiket Digital','QR code langsung di email, tidak perlu cetak.'],['💳','Bayar Fleksibel','GoPay, QRIS, VA, Transfer Bank — semua bisa.'],['📧','Notifikasi Email','Update otomatis setiap status pesanan berubah.'],['🏷️','Pilihan Kategori','Seminar, konser, olahraga, festival & banyak lagi.']] as $f)
                        <div class="flex items-start gap-4 bg-white/10 backdrop-blur rounded-2xl p-4 border border-white/15 hover:bg-white/15 transition-all">
                            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center text-xl flex-shrink-0">{{ $f[0] }}</div>
                            <div><div class="text-white font-bold text-sm">{{ $f[1] }}</div><div class="text-white/70 text-xs mt-0.5">{{ $f[2] }}</div></div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6">
            @foreach([['🎪',number_format($stats['total_events']).'+ Event','Tersedia sekarang'],['🎟️',number_format($stats['total_tickets']).'+ Tiket','Sudah terjual'],['👥',number_format($stats['total_buyers']).'+ Pembeli','Bergabung bersama kami'],['⭐','4.9/5','Rating kepuasan']] as $st)
            <div class="bg-slate-50 dark:bg-slate-800 rounded-2xl p-4 text-center border border-gray-100 dark:border-slate-700">
                <div class="text-2xl mb-1">{{ $st[0] }}</div>
                <div class="font-black text-slate-900 dark:text-white text-base">{{ $st[1] }}</div>
                <div class="text-xs text-slate-400 mt-0.5">{{ $st[2] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<style>
.gradient-text{background:linear-gradient(135deg,#6366f1,#d946ef);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;}
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-15px)}}
@keyframes slideUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
</style>
@push('scripts')
<script>
function howitworks() {
    return {
        active: 0,
        progress: 0,
        _timer: null,
        init() { this.startCycle(); },
        startCycle() {
            clearInterval(this._timer);
            this.progress = 0;
            this._timer = setInterval(() => {
                this.progress += (100 / 30); // 3s / 100ms steps
                if (this.progress >= 100) {
                    this.progress = 0;
                    this.active = (this.active + 1) % 4;
                }
            }, 100);
        },
        setActive(i) {
            this.active = i;
            this.startCycle();
        }
    }
}

function testimonialSlider() {
    return {
        current: 0,
        total: {{ $testimonials->count() }},
        _timer: null,
        init() { this.auto(); },
        auto() {
            clearInterval(this._timer);
            this._timer = setInterval(() => this.next(), 3500);
        },
        next() { this.current = (this.current + 1) % this.total; },
        prev() { this.current = (this.current - 1 + this.total) % this.total; clearInterval(this._timer); this.auto(); },
        goTo(i) { this.current = i; clearInterval(this._timer); this.auto(); }
    }
}
</script>
@endpush
@endsection
