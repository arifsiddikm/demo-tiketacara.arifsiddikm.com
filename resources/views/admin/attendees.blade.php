@extends('layouts.admin')
@section('title', 'Data Absensi')
@section('page_title', 'Data Absensi Peserta')
@section('page_subtitle', 'Rekap kehadiran semua peserta event')

@section('content')
<div class="card p-5 mb-6">
    <form method="GET" action="{{ route('admin.attendees') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="form-label text-xs">Cari</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-input text-sm" placeholder="Nama, email, QR code...">
        </div>
        <div class="w-56">
            <label class="form-label text-xs">Event</label>
            <select name="event_id" class="form-select text-sm">
                <option value="">Semua Event</option>
                @foreach($events as $event)
                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                    {{ Str::limit($event->title, 35) }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="w-36">
            <label class="form-label text-xs">Status Hadir</label>
            <select name="status" class="form-select text-sm">
                <option value="">Semua</option>
                <option value="attended" {{ request('status') == 'attended' ? 'selected' : '' }}>Sudah Hadir</option>
                <option value="absent" {{ request('status') == 'absent' ? 'selected' : '' }}>Belum Hadir</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
        <a href="{{ route('admin.attendees') }}" class="btn btn-secondary btn-sm">Reset</a>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="p-5 border-b border-gray-100 dark:border-slate-700 flex items-center justify-between">
        <h3 class="font-bold text-slate-800 dark:text-slate-200">
            Daftar Peserta
            <span class="ml-2 text-xs bg-primary-100 dark:bg-primary-900/30 text-primary-600 dark:text-primary-400 px-2 py-0.5 rounded-full">{{ $attendees->total() }}</span>
        </h3>
        <a href="{{ route('admin.scanner') }}" class="btn btn-success btn-sm">
            <i class="fas fa-qrcode"></i> Buka Scanner
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Peserta</th>
                    <th>Event</th>
                    <th>Tiket</th>
                    <th>QR Code</th>
                    <th>No. Order</th>
                    <th>Status</th>
                    <th>Waktu Hadir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendees as $attendee)
                <tr>
                    <td>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary-400 to-purple-400 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                {{ substr($attendee->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="font-semibold text-sm text-slate-800 dark:text-slate-200">{{ $attendee->name }}</div>
                                <div class="text-xs text-slate-400">{{ $attendee->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="text-sm max-w-40">
                        <div class="truncate text-slate-700 dark:text-slate-300">{{ $attendee->event?->title }}</div>
                        <div class="text-xs text-slate-400">{{ $attendee->event?->city }}</div>
                    </td>
                    <td>
                        <span class="text-xs px-2 py-0.5 rounded-full font-semibold ticket-{{ $attendee->ticket?->type ?? 'regular' }}">
                            {{ $attendee->ticket?->name ?? '-' }}
                        </span>
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=50x50&data={{ urlencode($attendee->qr_code) }}" class="w-10 h-10 rounded" alt="QR">
                            <span class="font-mono text-xs text-slate-500">{{ substr($attendee->qr_code, 0, 12) }}...</span>
                        </div>
                    </td>
                    <td class="font-mono text-xs text-primary-600 dark:text-primary-400">
                        <a href="{{ route('admin.orders.show', $attendee->order_id) }}" class="hover:underline">
                            {{ $attendee->order?->order_number }}
                        </a>
                    </td>
                    <td>
                        @if($attendee->is_attended)
                        <span class="badge badge-success">✅ Hadir</span>
                        @else
                        <span class="badge badge-gray">⏳ Belum</span>
                        @endif
                    </td>
                    <td class="text-xs text-slate-500">
                        {{ $attendee->attended_at ? $attendee->attended_at->format('d/m/Y H:i') : '—' }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-12 text-slate-400">Tidak ada data peserta</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-5 border-t border-gray-100 dark:border-slate-700">
        {{ $attendees->withQueryString()->links() }}
    </div>
</div>

<style>
.ticket-regular{background:#f1f5f9;color:#475569;}
.ticket-vip{background:#fef9c3;color:#854d0e;}
.ticket-vvip{background:#f3e8ff;color:#7e22ce;}
.ticket-free{background:#dcfce7;color:#166534;}
.ticket-early_bird{background:#dbeafe;color:#1e40af;}
</style>
@endsection
