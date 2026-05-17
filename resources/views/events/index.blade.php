@extends('layouts.app')
@section('title', 'Semua Event')
@section('content')

<div class="bg-gradient-to-br from-primary-600 to-purple-700 py-14 px-4 relative overflow-hidden">
    <div class="absolute inset-0" style="background-image:linear-gradient(rgba(255,255,255,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.05) 1px,transparent 1px);background-size:40px 40px;"></div>
    <div class="max-w-4xl mx-auto text-center relative">
        <h1 class="font-display text-4xl font-black text-white mb-3">Jelajahi Semua Event 🎉</h1>
        <p class="text-primary-200 mb-8">Temukan event seru sesuai minat dan kotamu</p>

        {{-- Search --}}
        <form method="GET" action="{{ route('events.index') }}" id="filter-form">
            <div class="flex gap-2 max-w-2xl mx-auto">
                <div class="relative flex-1">
                    <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="q" value="{{ request('q') }}"
                        class="w-full pl-12 pr-4 py-4 rounded-xl border-0 text-gray-800 placeholder-gray-400 shadow-lg text-sm focus:outline-none focus:ring-2 focus:ring-white/50"
                        placeholder="Cari nama event, pembicara, lokasi...">
                </div>
                <button type="submit" class="bg-white text-primary-700 font-bold px-6 py-4 rounded-xl hover:bg-gray-50 transition-colors shadow-lg text-sm whitespace-nowrap">
                    <i class="fas fa-search mr-1"></i> Cari
                </button>
            </div>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex gap-8">

        {{-- SIDEBAR FILTERS --}}
        <aside class="hidden lg:block w-64 flex-shrink-0">
            <div class="sticky top-20 space-y-5">
                <form method="GET" action="{{ route('events.index') }}" id="sidebar-filter">
                    <input type="hidden" name="q" value="{{ request('q') }}">

                    {{-- Category --}}
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
                        <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-3 text-sm">Kategori</h3>
                        <div class="space-y-2">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="category" value="" class="custom-radio" {{ !request('category') ? 'checked' : '' }}>
                                <span>Semua Kategori</span>
                            </label>
                            @foreach($categories as $cat)
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="category" value="{{ $cat->slug }}" class="custom-radio" {{ request('category') == $cat->slug ? 'checked' : '' }}>
                                <span>{{ $cat->icon }} {{ $cat->name }} <span class="ml-auto text-xs text-slate-400 ml-1">({{ $cat->events_count }})</span></span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- City --}}
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
                        <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-3 text-sm">Kota</h3>
                        <select name="city" class="form-select text-sm">
                            <option value="">Semua Kota</option>
                            @foreach($cities as $city)
                            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Price --}}
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
                        <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-3 text-sm">Harga</h3>
                        <div class="space-y-2">
                            <label class="form-label text-xs">Min (Rp)</label>
                            <input type="number" name="price_min" value="{{ request('price_min') }}" class="form-input text-sm" placeholder="0">
                            <label class="form-label text-xs mt-2">Max (Rp)</label>
                            <input type="number" name="price_max" value="{{ request('price_max') }}" class="form-input text-sm" placeholder="10.000.000">
                        </div>
                    </div>

                    {{-- Sort --}}
                    <div class="bg-white dark:bg-slate-800 rounded-2xl p-5 border border-gray-100 dark:border-slate-700">
                        <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-3 text-sm">Urutkan</h3>
                        <select name="sort" class="form-select text-sm">
                            <option value="">Terbaru</option>
                            <option value="soonest" {{ request('sort') == 'soonest' ? 'selected' : '' }}>Paling Dekat</option>
                            <option value="cheapest" {{ request('sort') == 'cheapest' ? 'selected' : '' }}>Termurah</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full py-3 bg-primary-600 hover:bg-primary-700 text-white font-bold rounded-xl transition-colors text-sm">
                        <i class="fas fa-filter mr-1"></i> Terapkan Filter
                    </button>
                    <a href="{{ route('events.index') }}" class="block text-center text-sm text-slate-500 hover:text-primary-600 mt-2">Reset Filter</a>
                </form>
            </div>
        </aside>

        {{-- EVENTS GRID --}}
        <div class="flex-1 min-w-0">
            {{-- Mobile filters --}}
            <div class="flex items-center justify-between mb-5 lg:hidden">
                <span class="text-sm text-slate-500">{{ $events->total() }} event ditemukan</span>
                <a href="{{ route('events.index') }}" class="text-xs text-red-500 hover:underline">Reset</a>
            </div>

            <div class="hidden lg:flex items-center justify-between mb-5">
                <span class="text-sm text-slate-500 dark:text-slate-400">
                    Menampilkan <strong class="text-slate-800 dark:text-slate-200">{{ $events->count() }}</strong>
                    dari <strong class="text-slate-800 dark:text-slate-200">{{ $events->total() }}</strong> event
                    @if(request('q')) untuk "<em>{{ request('q') }}</em>" @endif
                </span>
            </div>

            @if($events->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach($events as $event)
                @include('partials.event-card', ['event' => $event])
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($events->hasPages())
            <div class="mt-10 flex justify-center">
                <nav class="flex items-center gap-1">
                    {{-- Prev --}}
                    @if($events->onFirstPage())
                    <span class="px-3 py-2 text-slate-300 text-sm cursor-not-allowed"><i class="fas fa-chevron-left"></i></span>
                    @else
                    <a href="{{ $events->previousPageUrl() }}" class="px-3 py-2 text-slate-600 dark:text-slate-300 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-slate-700 rounded-lg text-sm transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                    @endif

                    {{-- Pages --}}
                    @foreach($events->getUrlRange(max(1, $events->currentPage() - 2), min($events->lastPage(), $events->currentPage() + 2)) as $page => $url)
                    @if($page == $events->currentPage())
                    <span class="px-4 py-2 bg-primary-600 text-white font-bold rounded-lg text-sm">{{ $page }}</span>
                    @else
                    <a href="{{ $url }}" class="px-4 py-2 text-slate-600 dark:text-slate-300 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-slate-700 rounded-lg text-sm transition-colors font-medium">{{ $page }}</a>
                    @endif
                    @endforeach

                    {{-- Next --}}
                    @if($events->hasMorePages())
                    <a href="{{ $events->nextPageUrl() }}" class="px-3 py-2 text-slate-600 dark:text-slate-300 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-slate-700 rounded-lg text-sm transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                    @else
                    <span class="px-3 py-2 text-slate-300 text-sm cursor-not-allowed"><i class="fas fa-chevron-right"></i></span>
                    @endif
                </nav>
            </div>
            @endif

            @else
            <div class="text-center py-20">
                <div class="text-6xl mb-4">🔍</div>
                <h3 class="text-xl font-bold text-slate-700 dark:text-slate-300 mb-2">Event tidak ditemukan</h3>
                <p class="text-slate-500 dark:text-slate-400 mb-6 text-sm">Coba ubah kata kunci atau filter pencarian</p>
                <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 bg-primary-600 text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-700 transition-colors text-sm">
                    <i class="fas fa-redo"></i> Reset Pencarian
                </a>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
/* Custom radio */
.custom-radio { display:none; }
.custom-radio + span { display:flex;align-items:center;gap:.5rem;cursor:pointer;font-size:.875rem;color:#475569;padding:.375rem .5rem;border-radius:.5rem;transition:all .15s; }
.custom-radio + span::before { content:'';display:inline-block;width:1rem;height:1rem;border:2px solid #cbd5e1;border-radius:50%;flex-shrink:0;transition:all .15s;background:#fff; }
.custom-radio:checked + span { color:#4f46e5;font-weight:600; }
.custom-radio:checked + span::before { border-color:#6366f1;background:#6366f1;box-shadow:inset 0 0 0 3px #fff; }
.custom-radio + span:hover { background:#eef2ff;color:#4f46e5; }
.form-radio{width:1.1rem;height:1.1rem;accent-color:#6366f1;cursor:pointer;}
.form-input{display:block;width:100%;padding:.5rem .75rem;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;}
.form-input:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.15);}
.dark .form-input{background:#0f172a;border-color:#334155;color:#e2e8f0;}
.form-label{display:block;font-size:.875rem;font-weight:600;color:#374151;margin-bottom:.375rem;}
.dark .form-label{color:#d1d5db;}
.form-select{display:block;width:100%;padding:.5rem 2.5rem .5rem .75rem;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");background-repeat:no-repeat;background-position:right .625rem center;background-size:1.25rem;}
.form-select:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.15);}
.dark .form-select{background-color:#0f172a;border-color:#334155;color:#e2e8f0;}
</style>
@endsection
