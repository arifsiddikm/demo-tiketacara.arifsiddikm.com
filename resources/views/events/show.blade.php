@extends('layouts.app')
@section('title', $event->title)
@section('meta_description', strip_tags(substr($event->description, 0, 160)))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- LEFT: Main content --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Hero image --}}
            <div class="relative rounded-3xl overflow-hidden shadow-xl h-72 sm:h-96">
                <img src="{{ $event->thumbnail_url }}" alt="{{ $event->title }}" class="w-full h-full object-cover"
                     onerror="this.src='https://picsum.photos/seed/{{ $event->id + 200 }}/900/500'">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent"></div>
                @if($event->is_featured)
                <div class="absolute top-4 left-4 bg-yellow-400 text-yellow-900 font-bold text-xs px-3 py-1.5 rounded-full">⭐ Event Unggulan</div>
                @endif
                <div class="absolute bottom-4 left-4 right-4">
                    <span class="inline-flex items-center gap-1.5 bg-white/90 backdrop-blur text-slate-700 text-xs font-semibold px-3 py-1.5 rounded-full">
                        {{ $event->category?->icon }} {{ $event->category?->name }}
                    </span>
                </div>
            </div>

            {{-- Title & meta --}}
            <div>
                <h1 class="text-3xl font-black text-slate-900 dark:text-white mb-4">{{ $event->title }}</h1>
                <div class="flex flex-wrap gap-4 text-sm text-slate-600 dark:text-slate-400">
                    <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-800 px-3 py-2 rounded-xl">
                        <i class="fas fa-calendar text-primary-500"></i>
                        <span>{{ $event->event_start->translatedFormat('d M Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-800 px-3 py-2 rounded-xl">
                        <i class="fas fa-clock text-primary-500"></i>
                        <span>{{ $event->event_start->format('H:i') }} — {{ $event->event_end->format('H:i') }} WIB</span>
                    </div>
                    <div class="flex items-center gap-2 bg-slate-50 dark:bg-slate-800 px-3 py-2 rounded-xl">
                        <i class="fas fa-map-marker-alt text-primary-500"></i>
                        <span>{{ $event->venue_name }}, {{ $event->city }}</span>
                    </div>
                </div>
            </div>

            {{-- Description --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <h2 class="font-bold text-slate-900 dark:text-white text-xl mb-4">Tentang Event</h2>
                <div class="prose prose-slate dark:prose-invert max-w-none text-sm leading-relaxed">
                    {!! $event->description !!}
                </div>
            </div>

            {{-- Speakers --}}
            @if($event->speakers->count() > 0)
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <h2 class="font-bold text-slate-900 dark:text-white text-xl mb-5">Pembicara</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach($event->speakers as $speaker)
                    <div class="flex items-center gap-4 p-4 bg-slate-50 dark:bg-slate-700 rounded-xl">
                        <img src="{{ $speaker->photo_url }}" alt="{{ $speaker->name }}"
                             class="w-16 h-16 rounded-2xl object-cover flex-shrink-0 shadow-md">
                        <div>
                            <div class="font-bold text-slate-800 dark:text-slate-200">{{ $speaker->name }}</div>
                            @if($speaker->title)
                            <div class="text-primary-600 dark:text-primary-400 text-xs font-semibold mt-0.5">{{ $speaker->title }}</div>
                            @endif
                            @if($speaker->bio)
                            <p class="text-slate-500 dark:text-slate-400 text-xs mt-1 line-clamp-2">{{ $speaker->bio }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Location --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <h2 class="font-bold text-slate-900 dark:text-white text-xl mb-4">Lokasi</h2>
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-primary-100 dark:bg-primary-900/30 rounded-xl flex items-center justify-center text-primary-600 flex-shrink-0">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $event->venue_name }}</div>
                        <div class="text-slate-500 dark:text-slate-400 text-sm mt-1">{{ $event->address }}</div>
                        <a href="https://maps.google.com/?q={{ urlencode($event->venue_name . ' ' . $event->city) }}" target="_blank"
                           class="inline-flex items-center gap-1 text-primary-600 dark:text-primary-400 text-xs font-semibold mt-2 hover:underline">
                            <i class="fas fa-external-link-alt"></i> Buka di Google Maps
                        </a>
                    </div>
                </div>
            </div>

            {{-- User Reviews (approved) --}}
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-bold text-slate-900 dark:text-white text-xl flex items-center gap-2">
                        <i class="fas fa-star text-yellow-400"></i> Ulasan Peserta
                    </h2>
                    @if($reviewStats['count'] > 0)
                    <div class="flex items-center gap-2 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-700 px-3 py-1.5 rounded-xl">
                        <span class="font-black text-yellow-700 dark:text-yellow-400 text-lg">{{ $reviewStats['avg'] }}</span>
                        <div>
                            <div class="flex gap-0.5">
                                @for($s=0;$s<5;$s++)
                                <i class="fas fa-star text-xs {{ $s < round($reviewStats['avg']) ? 'text-yellow-400' : 'text-gray-200 dark:text-gray-600' }}"></i>
                                @endfor
                            </div>
                            <div class="text-xs text-yellow-600 dark:text-yellow-400">{{ $reviewStats['count'] }} ulasan</div>
                        </div>
                    </div>
                    @endif
                </div>

                @if($reviews->count() > 0)
                <div class="space-y-4">
                    @foreach($reviews as $review)
                    <div class="bg-slate-50 dark:bg-slate-700 rounded-xl p-4">
                        <div class="flex items-start justify-between gap-3 mb-2">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary-400 to-purple-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                    {{ substr($review->reviewer_name, 0, 1) }}
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-800 dark:text-slate-200 text-sm">{{ $review->reviewer_name }}</div>
                                    <div class="text-slate-400 text-xs">{{ $review->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div class="flex gap-0.5 flex-shrink-0">
                                @for($s=0;$s<$review->rating;$s++)<i class="fas fa-star text-yellow-400 text-xs"></i>@endfor
                                @for($s=$review->rating;$s<5;$s++)<i class="fas fa-star text-gray-200 dark:text-gray-600 text-xs"></i>@endfor
                            </div>
                        </div>
                        <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed italic ml-10">"{{ $review->content }}"</p>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center py-10">
                    <div class="text-4xl mb-3">💬</div>
                    <p class="text-slate-400 text-sm">Belum ada ulasan untuk event ini.</p>
                    <p class="text-slate-400 text-xs mt-1">Jadilah yang pertama memberikan ulasan setelah menghadiri event!</p>
                </div>
                @endif
            </div>
        </div>

        {{-- RIGHT: Ticket sidebar --}}
        <div class="lg:col-span-1">
            <div class="sticky top-24 space-y-4">

                {{-- Organizer --}}
                @if($event->organizer_name)
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-gray-100 dark:border-slate-700 flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-purple-400 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                        {{ substr($event->organizer_name, 0, 1) }}
                    </div>
                    <div>
                        <div class="text-xs text-slate-400">Diselenggarakan oleh</div>
                        <div class="font-semibold text-slate-800 dark:text-slate-200 text-sm">{{ $event->organizer_name }}</div>
                    </div>
                </div>
                @endif

                {{-- Tickets --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 overflow-hidden">
                    <div class="bg-gradient-to-r from-primary-600 to-purple-600 p-4">
                        <h3 class="font-bold text-white text-base">🎟️ Pilih Tiket</h3>
                        <p class="text-primary-200 text-xs mt-0.5">{{ $event->event_start->translatedFormat('d M Y') }}</p>
                    </div>
                    <div class="p-4 space-y-3">
                        @forelse($event->tickets->where('is_active', true) as $ticket)
                        <div class="border-2 {{ $ticket->isAvailable() ? 'border-gray-200 dark:border-slate-600 hover:border-primary-300 dark:hover:border-primary-600' : 'border-gray-100 dark:border-slate-700 opacity-60' }} rounded-xl p-4 transition-all {{ $ticket->isAvailable() ? 'cursor-pointer' : 'cursor-not-allowed' }}"
                             onclick="{{ $ticket->isAvailable() ? 'window.location.href=\''.route('checkout.index', $event->slug).'?ticket='.$ticket->id.'\'' : '' }}">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-slate-800 dark:text-slate-200 text-sm">{{ $ticket->name }}</span>
                                        <span class="badge ticket-{{ $ticket->type }} text-xs px-2 py-0.5 rounded-full font-semibold uppercase">{{ $ticket->type }}</span>
                                    </div>
                                    @if($ticket->description)
                                    <p class="text-slate-500 dark:text-slate-400 text-xs mt-1">{{ $ticket->description }}</p>
                                    @endif
                                    <div class="flex items-center gap-2 mt-2 text-xs text-slate-400">
                                        <i class="fas fa-users"></i>
                                        <span>{{ $ticket->available }} tersisa dari {{ $ticket->quota }}</span>
                                    </div>
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <div class="font-black text-primary-600 dark:text-primary-400">{{ $ticket->formatted_price }}</div>
                                    @if(!$ticket->isAvailable())
                                    <span class="text-xs text-red-500 font-semibold">Habis</span>
                                    @else
                                    <div class="text-xs text-slate-400 mt-0.5">/ tiket</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6 text-slate-400 text-sm">Belum ada tiket tersedia</div>
                        @endforelse
                    </div>
                    @if($event->isOnSale())
                    <div class="px-4 pb-4">
                        <a href="{{ route('checkout.index', $event->slug) }}"
                           class="block w-full text-center bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-700 hover:to-purple-700 text-white font-bold py-4 rounded-xl transition-all hover:scale-105 shadow-lg shadow-primary-500/30 text-sm">
                            🎟️ Beli Tiket Sekarang
                        </a>
                        <p class="text-center text-xs text-slate-400 mt-2">Bisa checkout tanpa login</p>
                    </div>
                    @elseif($event->isSoldOut())
                    <div class="px-4 pb-4">
                        <div class="w-full text-center bg-red-100 text-red-600 font-bold py-4 rounded-xl text-sm">
                            😔 Tiket Sudah Habis
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Share --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 border border-gray-100 dark:border-slate-700">
                    <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">Bagikan Event:</p>
                    <div class="flex gap-2">
                        <a href="https://wa.me/?text={{ urlencode($event->title . ' - ' . route('events.show', $event->slug)) }}" target="_blank"
                           class="flex-1 flex items-center justify-center gap-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-semibold py-2.5 rounded-xl transition-colors">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($event->title) }}&url={{ urlencode(route('events.show', $event->slug)) }}" target="_blank"
                           class="flex-1 flex items-center justify-center gap-1.5 bg-sky-500 hover:bg-sky-600 text-white text-xs font-semibold py-2.5 rounded-xl transition-colors">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <button onclick="copyLink()" class="flex-1 flex items-center justify-center gap-1.5 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-600 dark:text-slate-300 text-xs font-semibold py-2.5 rounded-xl transition-colors">
                            <i class="fas fa-link"></i> Salin
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Related Events --}}
    @if($relatedEvents->count() > 0)
    <div class="mt-14">
        <h2 class="text-2xl font-black text-slate-900 dark:text-white mb-6">Event Lainnya di Kategori Ini</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($relatedEvents as $rel)
            @include('partials.event-card', ['event' => $rel, 'compact' => true])
            @endforeach
        </div>
    </div>
    @endif
</div>

<style>
.ticket-regular{background:#f1f5f9;color:#475569;}
.ticket-vip{background:#fef9c3;color:#854d0e;}
.ticket-vvip{background:#f3e8ff;color:#7e22ce;}
.ticket-free{background:#dcfce7;color:#166534;}
.ticket-early_bird{background:#dbeafe;color:#1e40af;}
.badge{display:inline-flex;align-items:center;}
.prose h3{font-size:1.1rem;font-weight:700;margin:1rem 0 .5rem;}
.prose p{margin-bottom:.75rem;line-height:1.8;}
.prose ul{list-style:disc;padding-left:1.5rem;margin-bottom:.75rem;}
.prose li{margin-bottom:.25rem;}
</style>
<script>
function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        Swal.fire({icon:'success',title:'Link disalin!',timer:1500,showConfirmButton:false,toast:true,position:'top-end'});
    });
}
</script>
@endsection
