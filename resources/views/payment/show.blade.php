@extends('layouts.app')
@section('title', 'Pembayaran — ' . $order->order_number)
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="text-center mb-8">
        <div class="text-5xl mb-3">💳</div>
        <h1 class="text-2xl font-black text-slate-900 dark:text-white">Selesaikan Pembayaran</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-1">Order <span class="font-semibold text-primary-600">{{ $order->order_number }}</span></p>
    </div>

    @if(in_array($order->status, ['completed', 'paid']))
    <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-3xl p-8 text-center">
        <div class="text-5xl mb-4">✅</div>
        <h3 class="font-black text-green-800 dark:text-green-300 text-xl mb-2">Pembayaran Sudah Selesai!</h3>
        <p class="text-green-600 dark:text-green-400 text-sm mb-4">Tiket Anda sudah dikirim ke email</p>
        <a href="{{ route('checkout.finish', $order->order_number) }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold px-8 py-3 rounded-xl transition-colors">
            Lihat Tiket & QR Code
        </a>
    </div>
    @else

    {{-- Timer / Deadline --}}
    <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-2xl p-4 mb-6 flex items-center gap-3">
        <i class="fas fa-clock text-amber-500 text-xl"></i>
        <div>
            <p class="font-semibold text-amber-800 dark:text-amber-300 text-sm">Selesaikan pembayaran sebelum tiket kedaluwarsa</p>
            <p class="text-amber-600 dark:text-amber-400 text-xs">Order dibuat: {{ $order->created_at->diffForHumans() }}</p>
        </div>
    </div>

    {{-- Order Summary --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 p-5 mb-6 shadow-sm">
        <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center gap-2">
            <i class="fas fa-receipt text-primary-500"></i> Ringkasan Pesanan
        </h3>
        <div class="space-y-3">
            @foreach($order->items as $item)
            <div class="flex justify-between items-center text-sm">
                <div>
                    <span class="text-slate-700 dark:text-slate-300 font-medium">{{ $item->ticket_name }}</span>
                    <span class="text-slate-400 text-xs ml-1">x{{ $item->quantity }}</span>
                </div>
                <span class="font-bold text-slate-800 dark:text-slate-200">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
            @endforeach
            <div class="border-t border-gray-100 dark:border-slate-700 pt-3 flex justify-between font-black">
                <span class="text-slate-900 dark:text-white text-base">Total</span>
                <span class="text-primary-600 dark:text-primary-400 text-xl">{{ $order->formatted_total }}</span>
            </div>
        </div>
    </div>

    {{-- Payment content --}}
    @if($order->payment_method === 'midtrans')
    {{-- MIDTRANS --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 p-6 shadow-sm">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-12 h-12 bg-gradient-to-br from-primary-100 to-purple-100 rounded-xl flex items-center justify-center text-2xl">⚡</div>
            <div>
                <h3 class="font-bold text-slate-900 dark:text-white">Bayar via Midtrans</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">GoPay, QRIS, Transfer VA, Kartu Kredit & lebih banyak lagi</p>
            </div>
        </div>
        <div id="midtrans-status" class="hidden mb-4 p-3 rounded-xl text-sm font-medium"></div>
        <button id="pay-btn" onclick="openMidtrans()"
            class="w-full bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-700 hover:to-purple-700 text-white font-black py-4 rounded-xl transition-all hover:scale-105 shadow-lg shadow-primary-500/25 flex items-center justify-center gap-2 text-lg">
            <span id="pay-btn-text">⚡ Bayar Sekarang — {{ $order->formatted_total }}</span>
            <svg id="pay-spinner" class="hidden w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
            </svg>
        </button>
        <p class="text-xs text-slate-400 text-center mt-3"><i class="fas fa-shield-alt mr-1"></i> Kamu akan diarahkan ke halaman pembayaran Midtrans yang aman</p>
    </div>

    @else
    {{-- BANK TRANSFER --}}
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 p-6 shadow-sm" x-data="transferPage()">
        <div class="flex items-center gap-3 mb-5">
            <div class="w-12 h-12 bg-orange-50 dark:bg-orange-900/30 rounded-xl flex items-center justify-center text-2xl">🏦</div>
            <div>
                <h3 class="font-bold text-slate-900 dark:text-white">Transfer Bank Manual</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400">Konfirmasi dalam 1-3 jam kerja</p>
            </div>
        </div>

        @if($order->bankAccount)
        <div class="bg-gradient-to-br from-primary-50 to-purple-50 dark:from-primary-900/20 dark:to-purple-900/20 rounded-2xl p-5 mb-5 border border-primary-100 dark:border-primary-800">
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider mb-3">Rekening Tujuan</p>
            <div class="flex items-center justify-between mb-1">
                <span class="font-black text-2xl text-slate-800 dark:text-slate-200">{{ $order->bankAccount->bank_name }}</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="font-mono font-black text-xl text-primary-700 dark:text-primary-300" id="acc-number">{{ $order->bankAccount->account_number }}</span>
                <button onclick="copyText('{{ $order->bankAccount->account_number }}')" class="text-xs bg-primary-100 hover:bg-primary-200 text-primary-700 px-3 py-1.5 rounded-lg transition-colors font-semibold">
                    <i class="fas fa-copy mr-1"></i>Salin
                </button>
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-400 mt-2">a.n. {{ $order->bankAccount->account_name }}</p>
        </div>

        <div class="bg-primary-50 dark:bg-primary-900/20 border border-primary-200 dark:border-primary-700 rounded-xl p-4 mb-5">
            <div class="flex items-center justify-between">
                <span class="text-sm font-semibold text-primary-700 dark:text-primary-300">Total Transfer:</span>
                <span class="font-black text-2xl text-primary-800 dark:text-primary-200">{{ $order->formatted_total }}</span>
            </div>
            <p class="text-xs text-primary-600 dark:text-primary-400 mt-1">⚠️ Transfer tepat sesuai nominal agar verifikasi lebih mudah</p>
        </div>
        @endif

        {{-- Upload Proof --}}
        @if(!$order->transfer_proof)
        <div class="mb-5">
            <label class="form-label">Upload Bukti Transfer <span class="text-red-500">*</span></label>
            <div class="border-2 border-dashed border-gray-200 dark:border-slate-600 hover:border-primary-300 dark:hover:border-primary-600 rounded-2xl p-8 text-center transition-colors cursor-pointer"
                 onclick="document.getElementById('proof-input').click()">
                <input type="file" id="proof-input" accept="image/*,.pdf" class="hidden" @change="previewFile($event)">
                <template x-if="!preview">
                    <div>
                        <div class="text-4xl mb-3">📎</div>
                        <p class="text-sm text-slate-500 dark:text-slate-400 font-medium">Klik untuk upload bukti transfer</p>
                        <p class="text-xs text-slate-400 mt-1">JPG, PNG, atau PDF — maks 5MB</p>
                    </div>
                </template>
                <template x-if="preview">
                    <div>
                        <img :src="preview" class="max-h-40 mx-auto rounded-xl shadow-md mb-2" alt="Preview">
                        <p class="text-xs text-green-600 font-semibold" x-text="fileName"></p>
                    </div>
                </template>
            </div>
            <button @click="uploadProof()" :disabled="!file || uploading"
                :class="!file || uploading ? 'opacity-50 cursor-not-allowed' : 'hover:from-primary-700 hover:to-purple-700 hover:scale-105'"
                class="w-full mt-3 bg-gradient-to-r from-primary-600 to-purple-600 text-white font-bold py-4 rounded-xl transition-all flex items-center justify-center gap-2 shadow-lg">
                <i class="fas fa-cloud-upload-alt"></i>
                <span x-text="uploading ? 'Mengupload...' : 'Kirim Bukti Transfer'"></span>
            </button>
        </div>
        @else
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl p-4 mb-4">
            <div class="flex items-center gap-2 text-green-700 dark:text-green-400 font-semibold">
                <i class="fas fa-check-circle text-xl"></i> Bukti transfer sudah diupload!
            </div>
            <p class="text-sm text-green-600 dark:text-green-400 mt-1">Admin akan memverifikasi dalam 1-3 jam kerja. Tiket dikirim setelah dikonfirmasi.</p>
        </div>
        @endif

        {{-- WA Confirm --}}
        <a href="{{ $waAdmin }}" target="_blank"
            class="w-full flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white font-bold py-3.5 rounded-xl transition-all">
            <i class="fab fa-whatsapp text-xl"></i> Konfirmasi via WhatsApp Admin
        </a>
    </div>
    @endif

    @endif
</div>

@push('scripts')
@if($order->payment_method === 'midtrans')
<script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
<script>
let snapToken = '{{ $order->snap_token }}';
const orderNumber = '{{ $order->order_number }}';

async function openMidtrans() {
    const btn = document.getElementById('pay-btn');
    const spinner = document.getElementById('pay-spinner');
    const btnText = document.getElementById('pay-btn-text');
    btn.disabled = true;
    spinner.classList.remove('hidden');
    btnText.textContent = 'Memuat payment...';

    if (!snapToken) {
        try {
            const res = await fetch('{{ route("payment.snap-token") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ order_number: orderNumber })
            });
            const data = await res.json();
            if (!data.success) {
                showStatus('error', data.message || 'Gagal memuat pembayaran.');
                resetBtn();
                return;
            }
            snapToken = data.snap_token;
        } catch(e) {
            showStatus('error', 'Koneksi gagal. Silakan coba lagi.');
            resetBtn();
            return;
        }
    }
    resetBtn();

    snap.pay(snapToken, {
        onSuccess: async function(result) {
            showStatus('success', '✅ Pembayaran berhasil! Mengalihkan...');
            try {
                const r = await fetch('{{ route("payment.midtrans-success") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ order_id: result.order_id, snap_token: snapToken, payment_type: result.payment_type })
                });
                const d = await r.json();
                if (d.redirect_to) window.location = d.redirect_to;
            } catch(e) { window.location = '{{ route("checkout.finish", $order->order_number) }}'; }
        },
        onPending: function() { showStatus('info', '⏳ Pembayaran sedang diproses. Cek email untuk konfirmasi.'); },
        onError: function() { showStatus('error', '❌ Pembayaran gagal. Silakan coba lagi.'); resetBtn(); },
        onClose: function() { resetBtn(); }
    });
}

function resetBtn() {
    const btn = document.getElementById('pay-btn');
    const spinner = document.getElementById('pay-spinner');
    const btnText = document.getElementById('pay-btn-text');
    btn.disabled = false;
    spinner.classList.add('hidden');
    btnText.textContent = '⚡ Bayar Sekarang — {{ $order->formatted_total }}';
}

function showStatus(type, msg) {
    const el = document.getElementById('midtrans-status');
    const styles = { success: 'bg-green-50 text-green-700 border border-green-200', error: 'bg-red-50 text-red-700 border border-red-200', info: 'bg-blue-50 text-blue-700 border border-blue-200' };
    el.className = 'mb-4 p-3 rounded-xl text-sm font-medium ' + (styles[type] || styles.info);
    el.textContent = msg;
    el.classList.remove('hidden');
}
</script>
@endif

<script>
function transferPage() {
    return {
        file: null, preview: null, fileName: '', uploading: false,
        previewFile(e) {
            const f = e.target.files[0];
            if (!f) return;
            this.file = f;
            this.fileName = f.name;
            if (f.type.startsWith('image/')) {
                const r = new FileReader();
                r.onload = ev => this.preview = ev.target.result;
                r.readAsDataURL(f);
            } else {
                this.preview = null;
            }
        },
        async uploadProof() {
            if (!this.file) return;
            this.uploading = true;
            const fd = new FormData();
            fd.append('order_number', '{{ $order->order_number }}');
            fd.append('proof', this.file);
            fd.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            try {
                const res = await fetch('{{ route("payment.upload-proof") }}', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    Swal.fire({ icon:'success', title:'Berhasil!', text: data.message, confirmButtonColor:'#6366f1' }).then(() => location.reload());
                } else {
                    Swal.fire({ icon:'error', title:'Gagal', text: data.message });
                }
            } catch(e) {
                Swal.fire({ icon:'error', title:'Error', text:'Terjadi kesalahan. Coba lagi.' });
            }
            this.uploading = false;
        }
    }
}

function copyText(text) {
    navigator.clipboard.writeText(text).then(() => {
        Swal.fire({ icon:'success', title:'Disalin!', text:'Nomor rekening berhasil disalin.', timer:1500, showConfirmButton:false, toast:true, position:'top-end' });
    });
}
</script>
@endpush
@endsection
