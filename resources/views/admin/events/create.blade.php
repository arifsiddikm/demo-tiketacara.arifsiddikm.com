@extends('layouts.admin')
@section('title', 'Tambah Event')
@section('page_title', 'Tambah Event Baru')
@section('page_subtitle', 'Isi detail event yang akan dijual tiketnya')

@section('content')
<form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" x-data="{ ticketCount: 1, speakerCount: 1 }">
    @csrf

    @if($errors->any())
    <div class="mb-5 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 rounded-xl text-red-700 dark:text-red-400 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
    @endif

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- MAIN FORM --}}
        <div class="xl:col-span-2 space-y-5">

            {{-- Basic Info --}}
            <div class="card p-6">
                <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-5 flex items-center gap-2 text-base">
                    <i class="fas fa-info-circle text-primary-500"></i> Informasi Dasar
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Judul Event <span class="text-red-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-input" placeholder="Contoh: Indonesia Tech Summit 2025" required>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Kategori <span class="text-red-500">*</span></label>
                            <select name="category_id" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->icon }} {{ $cat->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Status <span class="text-red-500">*</span></label>
                            <select name="status" class="form-select" required>
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', 'published') == 'published' ? 'selected' : '' }}>Published</option>
                                <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Deskripsi Event <span class="text-red-500">*</span></label>
                        <textarea name="description" id="description" class="form-textarea" rows="6" placeholder="Deskripsikan event ini secara lengkap..." required>{{ old('description') }}</textarea>
                    </div>
                    <div>
                        <label class="form-label">Thumbnail Event</label>
                        <input type="file" name="thumbnail" class="form-input" accept="image/*">
                        <p class="text-xs text-slate-400 mt-1">Rekomendasi: 1200x600px, maks 2MB</p>
                    </div>
                    <div>
                        <label class="form-label">Tags (pisah dengan koma)</label>
                        <input type="text" name="tags" value="{{ old('tags') }}" class="form-input" placeholder="teknologi, startup, networking">
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" name="is_featured" id="is_featured" value="1" class="form-checkbox" {{ old('is_featured') ? 'checked' : '' }}>
                        <label for="is_featured" class="form-label mb-0 cursor-pointer">⭐ Jadikan Event Unggulan (tampil di homepage)</label>
                    </div>
                </div>
            </div>

            {{-- Location & Schedule --}}
            <div class="card p-6">
                <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-5 flex items-center gap-2 text-base">
                    <i class="fas fa-map-marker-alt text-primary-500"></i> Lokasi & Jadwal
                </h3>
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Nama Venue <span class="text-red-500">*</span></label>
                        <input type="text" name="venue_name" value="{{ old('venue_name') }}" class="form-input" placeholder="Jakarta Convention Center" required>
                    </div>
                    <div>
                        <label class="form-label">Alamat Lengkap <span class="text-red-500">*</span></label>
                        <textarea name="address" class="form-textarea" rows="2" placeholder="Jl. Gatot Subroto Kav. 1, Senayan..." required>{{ old('address') }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Kota <span class="text-red-500">*</span></label>
                            <input type="text" name="city" value="{{ old('city') }}" class="form-input" placeholder="Jakarta" required>
                        </div>
                        <div>
                            <label class="form-label">Provinsi</label>
                            <input type="text" name="province" value="{{ old('province') }}" class="form-input" placeholder="DKI Jakarta">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Tanggal & Waktu Mulai <span class="text-red-500">*</span></label>
                            <input type="datetime-local" name="event_start" value="{{ old('event_start') }}" class="form-input" required>
                        </div>
                        <div>
                            <label class="form-label">Tanggal & Waktu Selesai <span class="text-red-500">*</span></label>
                            <input type="datetime-local" name="event_end" value="{{ old('event_end') }}" class="form-input" required>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">Penyelenggara</label>
                            <input type="text" name="organizer_name" value="{{ old('organizer_name', 'TiketAcara Organizer') }}" class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Maks. Peserta</label>
                            <input type="number" name="max_attendees" value="{{ old('max_attendees', 500) }}" class="form-input" min="0">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tickets --}}
            <div class="card p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2 text-base">
                        <i class="fas fa-ticket-alt text-primary-500"></i> Tiket
                    </h3>
                    <button type="button" @click="ticketCount++" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Tambah Tiket
                    </button>
                </div>
                <div class="space-y-5">
                    <template x-for="i in ticketCount" :key="i">
                        <div class="bg-slate-50 dark:bg-slate-700 rounded-xl p-5 relative border border-slate-200 dark:border-slate-600">
                            <button type="button" x-show="i > 1" @click="ticketCount--" class="absolute top-3 right-3 w-7 h-7 bg-red-100 hover:bg-red-200 text-red-500 rounded-lg flex items-center justify-center text-xs transition-colors">
                                <i class="fas fa-times"></i>
                            </button>
                            <div class="text-xs font-bold text-primary-600 dark:text-primary-400 uppercase tracking-wider mb-3">Tiket <span x-text="i"></span></div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="form-label text-xs">Nama Tiket *</label>
                                    <input type="text" :name="'ticket_names[' + (i-1) + ']'" class="form-input text-sm" placeholder="Regular / VIP / VVIP" required>
                                </div>
                                <div>
                                    <label class="form-label text-xs">Tipe</label>
                                    <select :name="'ticket_types[' + (i-1) + ']'" class="form-select text-sm">
                                        <option value="regular">Regular</option>
                                        <option value="vip">VIP</option>
                                        <option value="vvip">VVIP</option>
                                        <option value="early_bird">Early Bird</option>
                                        <option value="free">Free</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="form-label text-xs">Harga (Rp) *</label>
                                    <input type="number" :name="'ticket_prices[' + (i-1) + ']'" class="form-input text-sm" placeholder="0 = Gratis" min="0" required>
                                </div>
                                <div>
                                    <label class="form-label text-xs">Kuota *</label>
                                    <input type="number" :name="'ticket_quotas[' + (i-1) + ']'" class="form-input text-sm" placeholder="100" min="1" required>
                                </div>
                                <div>
                                    <label class="form-label text-xs">Penjualan Mulai *</label>
                                    <input type="datetime-local" :name="'ticket_sale_starts[' + (i-1) + ']'" class="form-input text-sm" required>
                                </div>
                                <div>
                                    <label class="form-label text-xs">Penjualan Berakhir *</label>
                                    <input type="datetime-local" :name="'ticket_sale_ends[' + (i-1) + ']'" class="form-input text-sm" required>
                                </div>
                                <div>
                                    <label class="form-label text-xs">Maks. per Order</label>
                                    <input type="number" :name="'ticket_max_per_orders[' + (i-1) + ']'" class="form-input text-sm" value="10" min="1" max="50">
                                </div>
                                <div class="col-span-2">
                                    <label class="form-label text-xs">Deskripsi Tiket</label>
                                    <input type="text" :name="'ticket_descriptions[' + (i-1) + ']'" class="form-input text-sm" placeholder="Benefit tiket ini...">
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Speakers --}}
            <div class="card p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2 text-base">
                        <i class="fas fa-microphone text-primary-500"></i> Pembicara
                    </h3>
                    <button type="button" @click="speakerCount++" class="btn btn-secondary btn-sm">
                        <i class="fas fa-plus"></i> Tambah
                    </button>
                </div>
                <div class="space-y-4">
                    <template x-for="i in speakerCount" :key="i">
                        <div class="bg-slate-50 dark:bg-slate-700 rounded-xl p-4 relative border border-slate-200 dark:border-slate-600">
                            <button type="button" x-show="i > 1" @click="speakerCount--" class="absolute top-3 right-3 w-7 h-7 bg-red-100 hover:bg-red-200 text-red-500 rounded-lg flex items-center justify-center text-xs transition-colors">
                                <i class="fas fa-times"></i>
                            </button>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="form-label text-xs">Nama Pembicara</label>
                                    <input type="text" :name="'speaker_names[' + (i-1) + ']'" class="form-input text-sm" placeholder="Dr. Budi Santoso">
                                </div>
                                <div>
                                    <label class="form-label text-xs">Jabatan / Profesi</label>
                                    <input type="text" :name="'speaker_titles[' + (i-1) + ']'" class="form-input text-sm" placeholder="CEO at Startup XYZ">
                                </div>
                                <div class="col-span-2">
                                    <label class="form-label text-xs">Bio Singkat</label>
                                    <textarea :name="'speaker_bios[' + (i-1) + ']'" class="form-textarea text-sm" rows="2" placeholder="Deskripsi singkat pembicara..."></textarea>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- SIDEBAR --}}
        <div class="space-y-5">
            <div class="card p-5">
                <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4 text-sm">Aksi</h3>
                <div class="space-y-2">
                    <button type="submit" class="btn btn-primary w-full">
                        <i class="fas fa-save"></i> Simpan Event
                    </button>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-secondary w-full">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card p-5">
                <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-3 text-sm">Tips</h3>
                <ul class="text-xs text-slate-500 dark:text-slate-400 space-y-2">
                    <li>• Tambahkan minimal 1 tiket agar bisa dibeli</li>
                    <li>• Status "Published" berarti event langsung tampil</li>
                    <li>• Centang "Unggulan" agar muncul di homepage</li>
                    <li>• Thumbnail sebaiknya ukuran 1200x600px</li>
                </ul>
            </div>
        </div>
    </div>
</form>

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/41.2.1/classic/ckeditor.js"></script>
<script>
ClassicEditor.create(document.querySelector('#description'), {
    toolbar: ['heading','|','bold','italic','bulletedList','numberedList','|','blockQuote','link','|','undo','redo'],
}).catch(console.error);
</script>
@endpush
@endsection
