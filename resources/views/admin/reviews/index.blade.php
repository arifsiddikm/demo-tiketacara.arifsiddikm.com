@extends('layouts.admin')
@section('title', 'Ulasan')
@section('page_title', 'Manajemen Ulasan')
@section('page_subtitle', 'Review & rating dari peserta event')

@section('content')
{{-- Count badges --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="card p-4 text-center">
        <div class="text-2xl font-black text-amber-500">{{ $counts['pending'] }}</div>
        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Menunggu Review</div>
    </div>
    <div class="card p-4 text-center">
        <div class="text-2xl font-black text-green-500">{{ $counts['approved'] }}</div>
        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Disetujui</div>
    </div>
    <div class="card p-4 text-center">
        <div class="text-2xl font-black text-red-500">{{ $counts['rejected'] }}</div>
        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">Ditolak</div>
    </div>
</div>

{{-- Filters --}}
<div class="card p-4 mb-5">
    <form method="GET" action="{{ route('admin.reviews.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="form-label text-xs">Cari</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-input text-sm" placeholder="Nama reviewer, isi ulasan...">
        </div>
        <div class="w-40">
            <label class="form-label text-xs">Status</label>
            <select name="status" class="form-select text-sm">
                <option value="">Semua</option>
                <option value="pending"  {{ request('status') == 'pending'  ? 'selected' : '' }}>⏳ Menunggu</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>✅ Disetujui</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>❌ Ditolak</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary btn-sm">Reset</a>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="p-5 border-b border-gray-100 dark:border-slate-700">
        <h3 class="font-bold text-slate-800 dark:text-slate-200">
            Daftar Ulasan
            @if($counts['pending'] > 0)
            <span class="ml-2 bg-amber-100 text-amber-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $counts['pending'] }} perlu ditinjau</span>
            @endif
        </h3>
    </div>
    <div class="divide-y divide-gray-100 dark:divide-slate-700">
        @forelse($reviews as $review)
        <div class="p-5">
            <div class="flex items-start justify-between gap-4">
                <div class="flex-1 min-w-0">
                    {{-- Header --}}
                    <div class="flex items-center gap-3 flex-wrap mb-2">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary-400 to-purple-400 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                            {{ substr($review->reviewer_name, 0, 1) }}
                        </div>
                        <div>
                            <span class="font-semibold text-slate-800 dark:text-slate-200 text-sm">{{ $review->reviewer_name }}</span>
                            <span class="text-slate-400 text-xs ml-1">· {{ $review->reviewer_email }}</span>
                        </div>
                        <div class="flex items-center gap-0.5">
                            @for($s = 0; $s < $review->rating; $s++)<i class="fas fa-star text-yellow-400 text-xs"></i>@endfor
                            @for($s = $review->rating; $s < 5; $s++)<i class="fas fa-star text-gray-200 dark:text-gray-600 text-xs"></i>@endfor
                        </div>
                        {!! $review->status_badge !!}
                        <span class="text-xs text-slate-400">{{ $review->created_at->diffForHumans() }}</span>
                    </div>

                    {{-- Event --}}
                    <div class="text-xs text-primary-600 dark:text-primary-400 font-semibold mb-2">
                        <i class="fas fa-calendar-alt mr-1"></i>{{ $review->event?->title }}
                        <span class="text-slate-400 font-normal ml-1">· Order: {{ $review->order?->order_number }}</span>
                    </div>

                    {{-- Content --}}
                    <p class="text-slate-700 dark:text-slate-300 text-sm leading-relaxed italic bg-slate-50 dark:bg-slate-700 rounded-xl p-3">
                        "{{ $review->content }}"
                    </p>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col gap-2 flex-shrink-0">
                    @if($review->status === 'pending')
                    <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" id="approve-{{ $review->id }}">@csrf</form>
                    <button onclick="confirmAction('approve-{{ $review->id }}','Setujui ulasan ini?','Ulasan akan ditampilkan di halaman event.','Ya, Setujui')"
                        class="btn btn-success btn-sm text-xs py-1.5 px-3 whitespace-nowrap">
                        <i class="fas fa-check"></i> Setujui
                    </button>
                    <form action="{{ route('admin.reviews.reject', $review) }}" method="POST" id="reject-{{ $review->id }}">@csrf</form>
                    <button onclick="confirmAction('reject-{{ $review->id }}','Tolak ulasan ini?','Ulasan tidak akan ditampilkan.','Ya, Tolak')"
                        class="btn btn-warning btn-sm text-xs py-1.5 px-3 whitespace-nowrap">
                        <i class="fas fa-times"></i> Tolak
                    </button>
                    @elseif($review->status === 'approved')
                    <form action="{{ route('admin.reviews.reject', $review) }}" method="POST" id="reject2-{{ $review->id }}">@csrf</form>
                    <button onclick="confirmAction('reject2-{{ $review->id }}','Batalkan persetujuan?','Ulasan tidak akan ditampilkan.','Ya')"
                        class="btn btn-secondary btn-sm text-xs py-1.5 px-3 whitespace-nowrap">
                        <i class="fas fa-eye-slash"></i> Sembunyikan
                    </button>
                    @elseif($review->status === 'rejected')
                    <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" id="approve2-{{ $review->id }}">@csrf</form>
                    <button onclick="confirmAction('approve2-{{ $review->id }}','Setujui ulasan ini?','','Ya, Setujui')"
                        class="btn btn-success btn-sm text-xs py-1.5 px-3 whitespace-nowrap">
                        <i class="fas fa-check"></i> Setujui
                    </button>
                    @endif
                    <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" id="del-rev-{{ $review->id }}">@csrf @method('DELETE')</form>
                    <button onclick="confirmDelete('del-rev-{{ $review->id }}','ulasan ini')"
                        class="btn btn-danger btn-sm text-xs py-1.5 px-3 whitespace-nowrap">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="p-12 text-center text-slate-400">
            <i class="fas fa-star text-4xl mb-3 block text-slate-200"></i>
            Belum ada ulasan
        </div>
        @endforelse
    </div>
    <div class="p-5 border-t border-gray-100 dark:border-slate-700">
        {{ $reviews->withQueryString()->links() }}
    </div>
</div>
@endsection
