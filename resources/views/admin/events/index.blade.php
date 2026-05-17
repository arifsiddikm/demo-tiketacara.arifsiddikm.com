@extends('layouts.admin')
@section('title', 'Events')
@section('page_title', 'Manajemen Event')
@section('page_subtitle', 'Kelola semua event TiketAcara')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div></div>
    <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Tambah Event
    </a>
</div>

<div class="card p-5 mb-6">
    <form method="GET" action="{{ route('admin.events.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="form-label text-xs">Cari</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-input text-sm" placeholder="Nama event...">
        </div>
        <div class="w-44">
            <label class="form-label text-xs">Kategori</label>
            <select name="category" class="form-select text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-36">
            <label class="form-label text-xs">Status</label>
            <select name="status" class="form-select text-sm">
                <option value="">Semua</option>
                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary btn-sm">Reset</a>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="p-5 border-b border-gray-100 dark:border-slate-700 flex items-center justify-between">
        <h3 class="font-bold text-slate-800 dark:text-slate-200">Daftar Event
            <span class="ml-2 text-xs bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 px-2 py-0.5 rounded-full">{{ $events->total() }}</span>
        </h3>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Kategori</th>
                    <th>Kota</th>
                    <th>Tanggal</th>
                    <th>Transaksi</th>
                    <th>Status</th>
                    <th>Unggulan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $event)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <img src="{{ $event->thumbnail_url }}" class="w-12 h-12 rounded-xl object-cover flex-shrink-0"
                                 onerror="this.src='https://picsum.photos/seed/{{ $event->id }}/100/100'">
                            <div>
                                <div class="font-semibold text-slate-800 dark:text-slate-200 text-sm max-w-56 truncate">{{ $event->title }}</div>
                                <div class="text-xs text-slate-400">{{ $event->venue_name }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="text-sm">{{ $event->category?->icon }} {{ $event->category?->name }}</span>
                    </td>
                    <td class="text-sm text-slate-600 dark:text-slate-400">{{ $event->city }}</td>
                    <td class="text-xs text-slate-500 dark:text-slate-400 whitespace-nowrap">{{ $event->event_start->format('d/m/Y') }}<br>{{ $event->event_start->format('H:i') }} WIB</td>
                    <td class="text-center">
                        <span class="font-bold text-primary-600 dark:text-primary-400">{{ $event->orders_count }}</span>
                    </td>
                    <td>
                        @php
                        $sc = match($event->status) { 'published' => 'badge-success', 'draft' => 'badge-gray', 'cancelled' => 'badge-danger', default => 'badge-warning' };
                        @endphp
                        <span class="badge {{ $sc }} text-xs capitalize">{{ $event->status }}</span>
                    </td>
                    <td class="text-center">
                        @if($event->is_featured)
                        <span class="text-yellow-400 text-lg" title="Featured">⭐</span>
                        @else
                        <span class="text-slate-300">—</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-center gap-1">
                            <a href="{{ route('admin.events.show', $event) }}" class="btn btn-secondary btn-sm py-1 px-2 text-xs" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-warning btn-sm py-1 px-2 text-xs" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.events.destroy', $event) }}" method="POST" id="del-event-{{ $event->id }}">
                                @csrf @method('DELETE')
                            </form>
                            <button onclick="confirmDelete('del-event-{{ $event->id }}', '{{ addslashes($event->title) }}')"
                                class="btn btn-danger btn-sm py-1 px-2 text-xs" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-12 text-slate-400">Tidak ada event ditemukan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-5 border-t border-gray-100 dark:border-slate-700">
        {{ $events->withQueryString()->links() }}
    </div>
</div>
@endsection
