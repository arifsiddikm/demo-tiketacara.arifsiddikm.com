{{-- resources/views/partials/event-card.blade.php --}}
@php $compact = $compact ?? false; @endphp
<a href="{{ route('events.show', $event->slug) }}"
   class="group block bg-white dark:bg-slate-800 rounded-2xl overflow-hidden border border-gray-100 dark:border-slate-700 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">

    {{-- Thumbnail --}}
    <div class="relative {{ $compact ? 'h-40' : 'h-52' }} overflow-hidden bg-gradient-to-br from-primary-100 to-purple-100 dark:from-slate-700 dark:to-slate-600">
        <img src="{{ $event->thumbnail_url }}"
             alt="{{ $event->title }}"
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
             onerror="this.src='https://picsum.photos/seed/{{ $event->id + 100 }}/600/400'">

        {{-- Category badge --}}
        <div class="absolute top-3 left-3">
            <span class="inline-flex items-center gap-1 bg-white/90 dark:bg-slate-800/90 backdrop-blur text-slate-700 dark:text-slate-200 text-xs font-semibold px-2.5 py-1 rounded-full shadow">
                {{ $event->category?->icon ?? '🎪' }} {{ $event->category?->name }}
            </span>
        </div>

        {{-- Featured badge --}}
        @if($event->is_featured)
        <div class="absolute top-3 right-3">
            <span class="bg-yellow-400 text-yellow-900 text-xs font-bold px-2 py-0.5 rounded-full">⭐ Unggulan</span>
        </div>
        @endif

        {{-- Sold out overlay --}}
        @if($event->isSoldOut())
        <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
            <span class="bg-red-500 text-white font-bold px-4 py-2 rounded-xl text-sm">TIKET HABIS</span>
        </div>
        @endif
    </div>

    {{-- Content --}}
    <div class="p-4">
        <h3 class="font-bold text-slate-900 dark:text-white {{ $compact ? 'text-sm' : 'text-base' }} line-clamp-2 group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors mb-2">
            {{ $event->title }}
        </h3>

        <div class="space-y-1.5 mb-3">
            <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 text-xs">
                <i class="fas fa-calendar text-primary-400 w-3.5"></i>
                <span>{{ $event->event_start->translatedFormat('d M Y, H:i') }} WIB</span>
            </div>
            <div class="flex items-center gap-2 text-slate-500 dark:text-slate-400 text-xs">
                <i class="fas fa-map-marker-alt text-primary-400 w-3.5"></i>
                <span class="truncate">{{ $event->venue_name }}, {{ $event->city }}</span>
            </div>
        </div>

        <div class="flex items-center justify-between pt-3 border-t border-gray-100 dark:border-slate-700">
            <div>
                @if($event->min_price == 0)
                <span class="text-green-600 dark:text-green-400 font-black text-sm">GRATIS</span>
                @else
                <div class="text-xs text-slate-400">Mulai dari</div>
                <div class="text-primary-600 dark:text-primary-400 font-black text-sm">Rp {{ number_format($event->min_price, 0, ',', '.') }}</div>
                @endif
            </div>
            <span class="text-xs font-semibold text-primary-600 dark:text-primary-400 group-hover:bg-primary-600 group-hover:text-white bg-primary-50 dark:bg-primary-900/30 px-3 py-1.5 rounded-lg transition-colors">
                Beli Tiket →
            </span>
        </div>
    </div>
</a>
