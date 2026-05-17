@extends('layouts.admin')
@section('title', 'Scanner QR')
@section('page_title', 'Scanner QR Code Absensi')
@section('page_subtitle', 'Scan QR tiket untuk konfirmasi kehadiran peserta')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Scanner --}}
    <div class="card p-6">
        <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center gap-2">
            <i class="fas fa-qrcode text-primary-500"></i> Kamera Scanner
        </h3>

        {{-- Event filter --}}
        <div class="mb-4">
            <label class="form-label text-sm">Filter Event (Opsional)</label>
            <select id="event-filter" class="form-select text-sm">
                <option value="">Semua Event</option>
                @foreach($events as $event)
                <option value="{{ $event->id }}">{{ $event->title }} — {{ $event->event_start->format('d M Y') }}</option>
                @endforeach
            </select>
        </div>

        {{-- Camera view --}}
        <div class="relative bg-slate-900 rounded-2xl overflow-hidden mb-4" style="aspect-ratio:4/3">
            <video id="scanner-video" class="w-full h-full object-cover" autoplay muted playsinline></video>
            <canvas id="scanner-canvas" class="hidden"></canvas>

            {{-- Scan overlay --}}
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="relative w-48 h-48">
                    <div class="absolute top-0 left-0 w-8 h-8 border-t-4 border-l-4 border-primary-400 rounded-tl-lg"></div>
                    <div class="absolute top-0 right-0 w-8 h-8 border-t-4 border-r-4 border-primary-400 rounded-tr-lg"></div>
                    <div class="absolute bottom-0 left-0 w-8 h-8 border-b-4 border-l-4 border-primary-400 rounded-bl-lg"></div>
                    <div class="absolute bottom-0 right-0 w-8 h-8 border-b-4 border-r-4 border-primary-400 rounded-br-lg"></div>
                    <div id="scan-line" class="absolute left-2 right-2 h-0.5 bg-primary-400 opacity-80 top-0" style="animation:scanLine 2s ease-in-out infinite"></div>
                </div>
            </div>

            {{-- Not started overlay --}}
            <div id="camera-placeholder" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-900">
                <i class="fas fa-camera text-5xl text-slate-600 mb-3"></i>
                <p class="text-slate-400 text-sm">Klik tombol di bawah untuk mulai scan</p>
            </div>
        </div>

        <div class="flex gap-3">
            <button id="start-btn" onclick="startScanner()" class="flex-1 btn btn-primary">
                <i class="fas fa-play"></i> Mulai Scanner
            </button>
            <button id="stop-btn" onclick="stopScanner()" class="flex-1 btn btn-secondary hidden">
                <i class="fas fa-stop"></i> Berhenti
            </button>
        </div>

        {{-- Manual input --}}
        <div class="mt-4">
            <label class="form-label text-sm">Atau Masukkan QR Code Manual</label>
            <div class="flex gap-2">
                <input type="text" id="manual-qr" class="form-input text-sm" placeholder="Ketik/tempel QR code...">
                <button onclick="scanManual()" class="btn btn-primary btn-sm">Cek</button>
            </div>
        </div>
    </div>

    {{-- Result --}}
    <div>
        {{-- Last scan result --}}
        <div id="scan-result" class="card p-6 mb-5 hidden">
            <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center gap-2">
                <i class="fas fa-ticket-alt text-primary-500"></i> Hasil Scan
            </h3>
            <div id="result-content"></div>
        </div>

        {{-- Scan history --}}
        <div class="card p-5">
            <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center gap-2">
                <i class="fas fa-history text-slate-400"></i> Riwayat Scan (Sesi Ini)
            </h3>
            <div id="scan-history" class="space-y-2 max-h-80 overflow-y-auto">
                <p class="text-slate-400 text-sm text-center py-6">Belum ada scan dalam sesi ini</p>
            </div>
        </div>
    </div>
</div>

<style>
@keyframes scanLine { 0%,100%{top:0} 50%{top:calc(100% - 2px)} }
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
<script>
let stream = null;
let scanning = false;
let scanInterval = null;
let scanHistory = [];
let lastScanned = '';
let lastScannedTime = 0;

async function startScanner() {
    try {
        stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment', width: { ideal: 1280 }, height: { ideal: 720 } } });
        const video = document.getElementById('scanner-video');
        video.srcObject = stream;
        document.getElementById('camera-placeholder').classList.add('hidden');
        document.getElementById('start-btn').classList.add('hidden');
        document.getElementById('stop-btn').classList.remove('hidden');
        scanning = true;
        scanInterval = setInterval(scanFrame, 300);
    } catch(e) {
        Swal.fire({ icon: 'error', title: 'Kamera Error', text: 'Tidak bisa mengakses kamera. Pastikan browser memiliki izin kamera.' });
    }
}

function stopScanner() {
    if (stream) { stream.getTracks().forEach(t => t.stop()); stream = null; }
    scanning = false;
    clearInterval(scanInterval);
    document.getElementById('camera-placeholder').classList.remove('hidden');
    document.getElementById('start-btn').classList.remove('hidden');
    document.getElementById('stop-btn').classList.add('hidden');
}

function scanFrame() {
    const video = document.getElementById('scanner-video');
    const canvas = document.getElementById('scanner-canvas');
    if (video.readyState !== video.HAVE_ENOUGH_DATA) return;

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
    const code = jsQR(imageData.data, imageData.width, imageData.height, { inversionAttempts: 'dontInvert' });

    if (code) {
        const now = Date.now();
        if (code.data !== lastScanned || now - lastScannedTime > 5000) {
            lastScanned = code.data;
            lastScannedTime = now;
            processQR(code.data);
        }
    }
}

async function scanManual() {
    const val = document.getElementById('manual-qr').value.trim();
    if (!val) { Swal.fire({ icon: 'warning', title: 'Input kosong', text: 'Masukkan QR code terlebih dahulu.' }); return; }
    await processQR(val);
    document.getElementById('manual-qr').value = '';
}

async function processQR(qrCode) {
    const eventId = document.getElementById('event-filter').value;
    try {
        const res = await fetch('{{ route("admin.scanner.scan") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ qr_code: qrCode, event_id: eventId })
        });
        const data = await res.json();
        showResult(data, qrCode);
        addToHistory(data, qrCode);
        if (data.success) {
            playSound('success');
        } else {
            playSound('error');
        }
    } catch(e) {
        showResult({ success: false, status: 'error', message: 'Koneksi error. Coba lagi.' }, qrCode);
    }
}

function showResult(data, qrCode) {
    const container = document.getElementById('scan-result');
    const content = document.getElementById('result-content');
    container.classList.remove('hidden');

    const statusColors = {
        success: { bg: 'bg-green-50 border-green-200', icon: 'fas fa-check-circle text-green-500', text: 'text-green-800' },
        already_attended: { bg: 'bg-yellow-50 border-yellow-200', icon: 'fas fa-exclamation-triangle text-yellow-500', text: 'text-yellow-800' },
        unpaid: { bg: 'bg-red-50 border-red-200', icon: 'fas fa-times-circle text-red-500', text: 'text-red-800' },
        not_found: { bg: 'bg-red-50 border-red-200', icon: 'fas fa-search text-red-500', text: 'text-red-800' },
        wrong_event: { bg: 'bg-orange-50 border-orange-200', icon: 'fas fa-map-marker-alt text-orange-500', text: 'text-orange-800' },
    };
    const style = statusColors[data.status] || statusColors.not_found;

    let attendeeHtml = '';
    if (data.attendee) {
        const a = data.attendee;
        attendeeHtml = `
            <div class="mt-3 p-3 bg-white rounded-xl border border-gray-100 space-y-1.5">
                <div class="flex justify-between text-sm"><span class="text-slate-500">Nama</span><span class="font-semibold text-slate-800">${a.name || '-'}</span></div>
                <div class="flex justify-between text-sm"><span class="text-slate-500">Email</span><span class="font-semibold text-slate-800 text-xs">${a.email || '-'}</span></div>
                <div class="flex justify-between text-sm"><span class="text-slate-500">Tiket</span><span class="font-semibold text-slate-800">${a.ticket?.name || '-'}</span></div>
                <div class="flex justify-between text-sm"><span class="text-slate-500">Event</span><span class="font-semibold text-slate-800 text-xs">${a.event?.title || '-'}</span></div>
                <div class="flex justify-between text-sm"><span class="text-slate-500">QR Code</span><span class="font-mono text-xs text-slate-600">${a.qr_code}</span></div>
                ${data.status === 'success' ? `<div class="mt-2 text-xs text-green-600 font-bold text-center">✅ Kehadiran berhasil dicatat pada ${new Date().toLocaleTimeString('id-ID')}</div>` : ''}
            </div>`;
    }

    content.innerHTML = `
        <div class="p-4 rounded-xl border ${style.bg} ${style.text}">
            <div class="flex items-center gap-2 font-bold">
                <i class="${style.icon} text-xl"></i>
                <span>${data.message}</span>
            </div>
            ${attendeeHtml}
        </div>`;
}

function addToHistory(data, qrCode) {
    const now = new Date().toLocaleTimeString('id-ID');
    const item = { data, qrCode, time: now };
    scanHistory.unshift(item);

    const container = document.getElementById('scan-history');
    const iconMap = { success: '✅', already_attended: '⚠️', not_found: '❌', unpaid: '🔴', wrong_event: '🟠' };
    const icon = iconMap[data.status] || '❓';

    container.innerHTML = scanHistory.slice(0, 10).map(h => `
        <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 dark:bg-slate-700 text-sm">
            <span class="text-base">${iconMap[h.data.status] || '❓'}</span>
            <div class="flex-1 min-w-0">
                <div class="font-mono text-xs text-slate-500 truncate">${h.qrCode}</div>
                <div class="text-xs ${h.data.success ? 'text-green-600' : 'text-red-500'} font-medium">${h.data.message.replace(/[✅⚠️❌🔴🟠]/g, '').trim()}</div>
            </div>
            <span class="text-xs text-slate-400 flex-shrink-0">${h.time}</span>
        </div>
    `).join('');
}

function playSound(type) {
    try {
        const ctx = new AudioContext();
        const o = ctx.createOscillator();
        const g = ctx.createGain();
        o.connect(g); g.connect(ctx.destination);
        if (type === 'success') {
            o.frequency.setValueAtTime(440, ctx.currentTime);
            o.frequency.setValueAtTime(880, ctx.currentTime + 0.1);
            g.gain.setValueAtTime(0.3, ctx.currentTime);
            g.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.3);
            o.start(ctx.currentTime); o.stop(ctx.currentTime + 0.3);
        } else {
            o.frequency.setValueAtTime(220, ctx.currentTime);
            g.gain.setValueAtTime(0.3, ctx.currentTime);
            g.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.4);
            o.start(ctx.currentTime); o.stop(ctx.currentTime + 0.4);
        }
    } catch(e) {}
}
</script>
@endpush
@endsection
