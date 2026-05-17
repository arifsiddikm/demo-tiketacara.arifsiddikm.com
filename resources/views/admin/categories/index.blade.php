@extends('layouts.admin')
@section('title', 'Kategori')
@section('page_title', 'Manajemen Kategori')
@section('page_subtitle', 'Kelola kategori event')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6">

    {{-- Add Category Form --}}
    <div class="lg:col-span-2">
        <div class="card p-6">
            <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-5 text-base flex items-center gap-2">
                <i class="fas fa-plus-circle text-primary-500"></i> Tambah Kategori
            </h3>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="form-label">Nama Kategori *</label>
                    <input type="text" name="name" class="form-input" placeholder="Seminar & Workshop" required>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="form-label">Icon (Emoji)</label>
                        <input type="text" name="icon" class="form-input text-center text-2xl" placeholder="🎓" maxlength="5">
                    </div>
                    <div>
                        <label class="form-label">Warna</label>
                        <input type="color" name="color" value="#6366f1" class="form-input h-10 cursor-pointer p-1">
                    </div>
                </div>
                <div>
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-textarea text-sm" rows="2" placeholder="Deskripsi singkat..."></textarea>
                </div>
                <div>
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order" class="form-input" value="0" min="0">
                </div>
                <button type="submit" class="btn btn-primary w-full">
                    <i class="fas fa-save"></i> Simpan Kategori
                </button>
            </form>
        </div>
    </div>

    {{-- Category List --}}
    <div class="lg:col-span-3">
        <div class="card overflow-hidden">
            <div class="p-5 border-b border-gray-100 dark:border-slate-700">
                <h3 class="font-bold text-slate-800 dark:text-slate-200">Daftar Kategori</h3>
            </div>
            <div class="divide-y divide-gray-100 dark:divide-slate-700">
                @forelse($categories as $cat)
                <div class="p-4 flex items-center gap-4" x-data="{ editing: false }">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl flex-shrink-0 shadow-sm"
                         style="background: {{ $cat->color }}20; border: 2px solid {{ $cat->color }}40">
                        {{ $cat->icon ?? '🎪' }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div x-show="!editing">
                            <div class="font-semibold text-slate-800 dark:text-slate-200">{{ $cat->name }}</div>
                            <div class="text-xs text-slate-400">{{ $cat->events_count }} event · Urutan: {{ $cat->sort_order }}</div>
                        </div>
                        <div x-show="editing" x-cloak>
                            <form action="{{ route('admin.categories.update', $cat) }}" method="POST" class="flex gap-2">
                                @csrf @method('PUT')
                                <input type="text" name="name" value="{{ $cat->name }}" class="form-input text-sm flex-1" required>
                                <input type="text" name="icon" value="{{ $cat->icon }}" class="form-input text-sm w-16 text-center">
                                <input type="color" name="color" value="{{ $cat->color }}" class="form-input w-12 p-1 cursor-pointer">
                                <input type="number" name="sort_order" value="{{ $cat->sort_order }}" class="form-input text-sm w-16">
                                <input type="hidden" name="is_active" value="{{ $cat->is_active ? 1 : 0 }}">
                                <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-save"></i></button>
                                <button type="button" @click="editing = false" class="btn btn-secondary btn-sm"><i class="fas fa-times"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 flex-shrink-0">
                        <span class="badge {{ $cat->is_active ? 'badge-success' : 'badge-gray' }} text-xs">
                            {{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                        <button @click="editing = !editing" class="btn btn-warning btn-sm py-1 px-2">
                            <i class="fas fa-edit text-xs"></i>
                        </button>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" id="del-cat-{{ $cat->id }}">
                            @csrf @method('DELETE')
                        </form>
                        <button onclick="confirmDelete('del-cat-{{ $cat->id }}', '{{ addslashes($cat->name) }}')" class="btn btn-danger btn-sm py-1 px-2">
                            <i class="fas fa-trash text-xs"></i>
                        </button>
                    </div>
                </div>
                @empty
                <div class="p-12 text-center text-slate-400">Belum ada kategori</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
