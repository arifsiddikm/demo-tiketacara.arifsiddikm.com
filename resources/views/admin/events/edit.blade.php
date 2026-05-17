@extends('layouts.admin')
@section('title', 'Edit Event')
@section('page_title', 'Edit Event')
@section('page_subtitle', $event->title)

@section('content')
<form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    @if($errors->any())
    <div class="mb-5 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 rounded-xl text-red-700 dark:text-red-400 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 space-y-5">

            <div class="card p-6">
                <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-5 text-base flex items-center gap-2">
                    <i class="fas fa-info-circle text-primary-500"></i> Informasi Dasar
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Judul Event *</label>
                        <input type="text" name="title" value="{{ old('title', $event->title) }}" class="form-input" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Kategori *</label>
                            <select name="category_id" class="form-select" required>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $event->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->icon }} {{ $cat->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-select" required>
                                @foreach(['draft' => 'Draft', 'published' => 'Published', 'cancelled' => 'Cancelled', 'completed' => 'Completed'] as $v => $l)
                                <option value="{{ $v }}" {{ old('status', $event->status) == $v ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Deskripsi Event *</label>
                        <textarea name="description" id="description" class="form-textarea" rows="6" required>{{ old('description', $event->description) }}</textarea>
                    </div>
                    <div>
                        <label class="form-label">Thumbnail Event</label>
                        @if($event->thumbnail)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $event->thumbnail) }}" class="h-24 rounded-xl object-cover" alt="Current thumbnail">
                            <p class="text-xs text-slate-400 mt-1">Thumbnail saat ini. Upload baru untuk mengganti.</p>
                        </div>
                        @endif
                        <input type="file" name="thumbnail" class="form-input" accept="image/*">
                    </div>
                    <div>
                        <label class="form-label">Tags</label>
                        <input type="text" name="tags" value="{{ old('tags', $event->tags) }}" class="form-input" placeholder="teknologi, startup">
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="is_featured" id="is_featured" value="1" class="form-checkbox" {{ old('is_featured', $event->is_featured) ? 'checked' : '' }}>
                        <label for="is_featured" class="form-label mb-0 cursor-pointer">⭐ Event Unggulan</label>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-5 text-base flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-primary-500"></i> Lokasi & Jadwal
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Nama Venue *</label>
                        <input type="text" name="venue_name" value="{{ old('venue_name', $event->venue_name) }}" class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Alamat *</label>
                        <textarea name="address" class="form-textarea" rows="2" required>{{ old('address', $event->address) }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Kota *</label>
                            <input type="text" name="city" value="{{ old('city', $event->city) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Provinsi</label>
                            <input type="text" name="province" value="{{ old('province', $event->province) }}" class="form-input">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Mulai *</label>
                            <input type="datetime-local" name="event_start" value="{{ old('event_start', $event->event_start->format('Y-m-d\TH:i')) }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Selesai *</label>
                            <input type="datetime-local" name="event_end" value="{{ old('event_end', $event->event_end->format('Y-m-d\TH:i')) }}" class="form-input" required>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Penyelenggara</label>
                            <input type="text" name="organizer_name" value="{{ old('organizer_name', $event->organizer_name) }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Maks. Peserta</label>
                            <input type="number" name="max_attendees" value="{{ old('max_attendees', $event->max_attendees) }}" class="form-input" min="0">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Existing tickets info --}}
            @if($event->tickets->count() > 0)
            <div class="card p-6">
                <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4 text-base flex items-center gap-2">
                    <i class="fas fa-ticket-alt text-primary-500"></i> Tiket yang Sudah Ada
                </h3>
                <div class="space-y-3">
                    @foreach($event->tickets as $ticket)
                    <div class="flex items-center justify-between bg-slate-50 dark:bg-slate-700 rounded-xl p-4">
                        <div>
                            <div class="font-semibold text-slate-800 dark:text-slate-200 text-sm">{{ $ticket->name }}
                                <span class="text-xs px-2 py-0.5 rounded-full font-semibold ticket-{{ $ticket->type }} ml-1">{{ strtoupper($ticket->type) }}</span>
                            </div>
                            <div class="text-xs text-slate-400 mt-0.5">{{ $ticket->formatted_price }} · {{ $ticket->available }}/{{ $ticket->quota }} tersisa</div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs {{ $ticket->isAvailable() ? 'text-green-600 bg-green-100' : 'text-red-500 bg-red-100' }} px-2 py-0.5 rounded-full font-semibold">
                                {{ $ticket->isAvailable() ? 'Aktif' : 'Tidak Aktif' }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
                <p class="text-xs text-slate-400 mt-3 italic">Untuk mengubah tiket, gunakan halaman detail event.</p>
            </div>
            @endif
        </div>

        <div class="space-y-5">
            <div class="card p-5">
                <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4 text-sm">Aksi</h3>
                <div class="space-y-2">
                    <button type="submit" class="btn btn-primary w-full">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.events.show', $event) }}" class="btn btn-secondary w-full">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </a>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary w-full">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card p-5">
                <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-3 text-sm">Info Event</h3>
                <div class="space-y-2 text-xs text-slate-500 dark:text-slate-400">
                    <div class="flex justify-between"><span>Dibuat:</span><span>{{ $event->created_at->format('d M Y') }}</span></div>
                    <div class="flex justify-between"><span>Diupdate:</span><span>{{ $event->updated_at->format('d M Y') }}</span></div>
                    <div class="flex justify-between"><span>Jumlah Tiket:</span><span>{{ $event->tickets->count() }} tipe</span></div>
                </div>
            </div>
        </div>
    </div>
</form>

<style>
.ticket-regular{background:#f1f5f9;color:#475569;}
.ticket-vip{background:#fef9c3;color:#854d0e;}
.ticket-vvip{background:#f3e8ff;color:#7e22ce;}
.ticket-free{background:#dcfce7;color:#166534;}
.ticket-early_bird{background:#dbeafe;color:#1e40af;}
</style>
@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>ClassicEditor.create(document.querySelector('#description')).catch(console.error);</script>
@endpush
@endsection
