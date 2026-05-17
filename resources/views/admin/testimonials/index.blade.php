@extends('layouts.admin')
@section('title', 'Testimoni Homepage')
@section('page_title', 'Testimoni Homepage')
@section('page_subtitle', 'Testimoni dari pengguna yang perlu disetujui sebelum tampil di homepage')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    <div class="card p-4 text-center">
        <div class="text-2xl font-black text-amber-500">{{ $counts['pending'] }}</div>
        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">⏳ Menunggu Review</div>
    </div>
    <div class="card p-4 text-center">
        <div class="text-2xl font-black text-green-500">{{ $counts['approved'] }}</div>
        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">✅ Tampil di Homepage</div>
    </div>
    <div class="card p-4 text-center">
        <div class="text-2xl font-black text-red-500">{{ $counts['rejected'] }}</div>
        <div class="text-xs text-slate-500 dark:text-slate-400 mt-1">❌ Ditolak</div>
    </div>
</div>

{{-- Info box --}}
<div class="p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-2xl mb-5 flex items-start gap-3">
    <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
    <div class="text-sm text-blue-700 dark:text-blue-300">
        <strong>Cara kerja:</strong> Pengguna yang telah menyelesaikan pembelian tiket dapat submit testimoni melalui halaman detail pesanan mereka.
        Testimoni yang disetujui akan otomatis tampil di <strong>slider homepage</strong>.
    </div>
</div>

{{-- Filters --}}
<div class="card p-4 mb-5">
    <form method="GET" action="{{ route('admin.testimonials.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="form-label text-xs">Cari</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-input text-sm" placeholder="Nama, isi testimoni...">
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
        <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary btn-sm">Reset</a>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="p-5 border-b border-gray-100 dark:border-slate-700">
        <h3 class="font-bold text-slate-800 dark:text-slate-200 flex items-center gap-2">
            <i class="fas fa-quote-left text-primary-500"></i>
            Daftar Testimoni
            @if($counts['pending'] > 0)
            <span class="bg-amber-100 text-amber-700 text-xs font-bold px-2 py-0.5 rounded-full">{{ $counts['pending'] }} perlu ditinjau</span>
            @endif
        </h3>
    </div>

    <div class="divide-y divide-gray-100 dark:divide-slate-700">
        @forelse($testimonials as $testi)
        <div class="p-5">
            <div class="flex items-start gap-4">
                {{-- Avatar --}}
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary-400 to-purple-500 flex items-center justify-center text-white font-black text-sm flex-shrink-0">
                    {{ substr($testi->name, 0, 1) }}
                </div>

                {{-- Content --}}
                <div class="flex-1 min-w-0">
                    <div class="flex items-center flex-wrap gap-2 mb-1">
                        <span class="font-bold text-slate-800 dark:text-slate-200 text-sm">{{ $testi->name }}</span>
                        @if($testi->title)
                        <span class="text-slate-400 text-xs">· {{ $testi->title }}</span>
                        @endif
                        {{-- Stars --}}
                        <div class="flex gap-0.5">
                            @for($s=0;$s<$testi->rating;$s++)<i class="fas fa-star text-yellow-400 text-xs"></i>@endfor
                            @for($s=$testi->rating;$s<5;$s++)<i class="fas fa-star text-gray-200 dark:text-gray-600 text-xs"></i>@endfor
                        </div>
                        {!! $testi->status_badge !!}
                    </div>

                    {{-- Meta --}}
                    <div class="flex flex-wrap gap-3 text-xs text-slate-400 mb-2">
                        <span><i class="fas fa-envelope mr-1"></i>{{ $testi->reviewer_email }}</span>
                        @if($testi->event)
                        <span><i class="fas fa-calendar-alt mr-1 text-primary-400"></i>{{ Str::limit($testi->event->title, 35) }}</span>
                        @endif
                        @if($testi->order)
                        <span><i class="fas fa-receipt mr-1"></i>{{ $testi->order->order_number }}</span>
                        @endif
                        <span><i class="fas fa-clock mr-1"></i>{{ $testi->created_at->diffForHumans() }}</span>
                        @if($testi->approved_at)
                        <span class="text-green-500"><i class="fas fa-check mr-1"></i>Disetujui {{ $testi->approved_at->format('d M Y') }}</span>
                        @endif
                    </div>

                    {{-- Testimoni text --}}
                    <div class="bg-slate-50 dark:bg-slate-700 rounded-xl p-3 text-sm text-slate-700 dark:text-slate-300 italic leading-relaxed">
                        "{{ $testi->content }}"
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col gap-2 flex-shrink-0 ml-2">
                    @if($testi->status === 'pending')
                    <form action="{{ route('admin.testimonials.approve', $testi) }}" method="POST" id="app-testi-{{ $testi->id }}">@csrf</form>
                    <button onclick="confirmAction('app-testi-{{ $testi->id }}','Setujui testimoni ini?','Testimoni akan tampil di slider homepage.','✅ Setujui')"
                        class="btn btn-success btn-sm text-xs py-1.5 px-3 whitespace-nowrap">
                        <i class="fas fa-check"></i> Setujui
                    </button>
                    <form action="{{ route('admin.testimonials.reject', $testi) }}" method="POST" id="rej-testi-{{ $testi->id }}">@csrf</form>
                    <button onclick="confirmAction('rej-testi-{{ $testi->id }}','Tolak testimoni ini?','Tidak akan tampil di homepage.','Tolak')"
                        class="btn btn-warning btn-sm text-xs py-1.5 px-3 whitespace-nowrap">
                        <i class="fas fa-times"></i> Tolak
                    </button>

                    @elseif($testi->status === 'approved')
                    <form action="{{ route('admin.testimonials.reject', $testi) }}" method="POST" id="hide-testi-{{ $testi->id }}">@csrf</form>
                    <button onclick="confirmAction('hide-testi-{{ $testi->id }}','Sembunyikan testimoni?','Tidak akan tampil di homepage.','Sembunyikan')"
                        class="btn btn-secondary btn-sm text-xs py-1.5 px-3 whitespace-nowrap">
                        <i class="fas fa-eye-slash"></i> Sembunyikan
                    </button>

                    @elseif($testi->status === 'rejected')
                    <form action="{{ route('admin.testimonials.approve', $testi) }}" method="POST" id="app2-testi-{{ $testi->id }}">@csrf</form>
                    <button onclick="confirmAction('app2-testi-{{ $testi->id }}','Setujui testimoni ini?','Akan tampil di homepage.','Setujui')"
                        class="btn btn-success btn-sm text-xs py-1.5 px-3 whitespace-nowrap">
                        <i class="fas fa-check"></i> Setujui
                    </button>
                    @endif

                    <form action="{{ route('admin.testimonials.destroy', $testi) }}" method="POST" id="del-testi-{{ $testi->id }}">
                        @csrf @method('DELETE')
                    </form>
                    <button onclick="confirmDelete('del-testi-{{ $testi->id }}','testimoni ini')"
                        class="btn btn-danger btn-sm text-xs py-1.5 px-3 whitespace-nowrap">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>
            </div>
        </div>
        @empty
        <div class="p-14 text-center">
            <div class="text-5xl mb-3">💬</div>
            <p class="text-slate-400 font-semibold">Belum ada testimoni masuk</p>
            <p class="text-slate-400 text-xs mt-1">Pengguna bisa submit testimoni dari halaman detail pesanan mereka setelah order selesai</p>
        </div>
        @endforelse
    </div>

    @if($testimonials->hasPages())
    <div class="p-5 border-t border-gray-100 dark:border-slate-700">
        {{ $testimonials->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
