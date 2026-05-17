@extends('layouts.admin')
@section('title', 'Detail Order')
@section('page_title', 'Detail Transaksi')
@section('page_subtitle', $order->order_number)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.orders.index') }}" class="text-sm text-primary-600 hover:underline flex items-center gap-1 w-fit">
        <i class="fas fa-arrow-left text-xs"></i> Kembali ke Daftar Transaksi
    </a>
</div>

<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
    <div class="xl:col-span-2 space-y-5">

        {{-- Order header --}}
        <div class="card p-6">
            <div class="flex items-start justify-between mb-5">
                <div>
                    <h2 class="font-black text-slate-900 dark:text-white text-xl">{{ $order->order_number }}</h2>
                    <p class="text-slate-500 dark:text-slate-400 text-sm mt-0.5">{{ $order->created_at->format('d M Y, H:i') }} WIB</p>
                </div>
                @php $bc = match($order->status) { 'completed'=>'badge-success','processing'=>'badge-warning','waiting_payment'=>'badge-info','cancelled','failed','expired'=>'badge-danger',default=>'badge-gray' }; @endphp
                <span class="badge {{ $bc }} text-sm px-3 py-1.5">{{ $order->status_label }}</span>
            </div>

            <div class="flex gap-4 p-4 bg-slate-50 dark:bg-slate-700 rounded-xl mb-5">
                <img src="{{ $order->event?->thumbnail_url }}" class="w-16 h-16 rounded-xl object-cover flex-shrink-0"
                     onerror="this.src='https://picsum.photos/seed/{{ $order->event_id + 500 }}/200/200'">
                <div>
                    <div class="font-bold text-slate-800 dark:text-slate-200">{{ $order->event?->title }}</div>
                    <div class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-2 mt-1"><i class="fas fa-calendar text-primary-400"></i>{{ $order->event?->event_start?->format('d M Y, H:i') }} WIB</div>
                    <div class="text-sm text-slate-500 dark:text-slate-400 flex items-center gap-2"><i class="fas fa-map-marker-alt text-primary-400"></i>{{ $order->event?->venue_name }}, {{ $order->event?->city }}</div>
                </div>
            </div>

            <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-3 text-sm">Rincian Tiket</h3>
            <div class="space-y-2 mb-4">
                @foreach($order->items as $item)
                <div class="flex justify-between items-center py-2 border-b border-gray-100 dark:border-slate-700 text-sm">
                    <div><span class="font-semibold text-slate-800 dark:text-slate-200">{{ $item->ticket_name }}</span><span class="text-slate-400 ml-1">x{{ $item->quantity }}</span></div>
                    <span class="font-bold text-slate-800 dark:text-slate-200">Rp {{ number_format($item->subtotal,0,',','.') }}</span>
                </div>
                @endforeach
                <div class="flex justify-between font-black text-base pt-2">
                    <span class="text-slate-900 dark:text-white">Total</span>
                    <span class="text-primary-600 dark:text-primary-400 text-xl">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>

        {{-- Transfer Proof (Bank Transfer) --}}
        @if($order->payment_method === 'bank_transfer')
        <div class="card p-6" x-data="adminUpload()">
            <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4 text-base flex items-center gap-2">
                <i class="fas fa-image text-primary-500"></i> Bukti Transfer
            </h3>

            @if($order->transfer_proof)
            {{-- Show inline --}}
            <div class="mb-4">
                <div class="rounded-xl overflow-hidden border border-gray-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700 text-center p-2">
                    @if(Str::endsWith($order->transfer_proof, '.pdf'))
                    <div class="py-8 text-slate-400">
                        <i class="fas fa-file-pdf text-5xl text-red-400 mb-3 block"></i>
                        <p class="text-sm font-semibold">File PDF</p>
                        <a href="{{ route('admin.orders.proof', $order) }}" target="_blank" class="inline-flex items-center gap-1 mt-2 text-primary-600 hover:underline text-sm">
                            <i class="fas fa-external-link-alt"></i> Buka PDF
                        </a>
                    </div>
                    @else
                    <img src="{{ asset('storage/' . $order->transfer_proof) }}" alt="Bukti Transfer"
                         class="max-h-80 mx-auto rounded-lg shadow-md object-contain">
                    @endif
                </div>
                <p class="text-xs text-slate-400 mt-2 text-center">Diupload {{ \Carbon\Carbon::createFromTimestamp(filemtime(storage_path('app/public/'.$order->transfer_proof)))->diffForHumans() ?? '' }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.orders.proof', $order) }}" target="_blank" class="btn btn-secondary btn-sm">
                    <i class="fas fa-external-link-alt"></i> Buka Full
                </a>
            </div>
            @else
            <div class="mb-4 p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-700 rounded-xl text-sm text-amber-700 dark:text-amber-400 flex items-center gap-2">
                <i class="fas fa-clock"></i> Belum ada bukti transfer yang diupload pembeli.
            </div>
            @endif

            {{-- Admin upload form (only if not yet completed) --}}
            @if(!in_array($order->status, ['completed', 'paid', 'cancelled', 'expired', 'failed']))
            <div class="border-t border-gray-100 dark:border-slate-700 pt-4 mt-4">
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-300 mb-3">
                    <i class="fas fa-upload mr-1 text-primary-500"></i>
                    {{ $order->transfer_proof ? 'Ganti / Upload Ulang Bukti TF' : 'Upload Bukti TF (dari Admin)' }}
                </p>

                <div class="border-2 border-dashed border-gray-200 dark:border-slate-600 hover:border-primary-300 rounded-xl p-5 text-center cursor-pointer transition-colors mb-3"
                     onclick="document.getElementById('admin-proof-input').click()">
                    <input type="file" id="admin-proof-input" accept="image/*,.pdf" class="hidden" @change="previewFile($event)">
                    <template x-if="!preview">
                        <div><i class="fas fa-cloud-upload-alt text-3xl text-slate-300 mb-2 block"></i><p class="text-sm text-slate-400">Klik untuk pilih file bukti transfer</p><p class="text-xs text-slate-300 mt-1">JPG, PNG, PDF · maks 5MB</p></div>
                    </template>
                    <template x-if="preview">
                        <div><img :src="preview" class="max-h-32 mx-auto rounded-lg shadow mb-2"><p class="text-xs text-green-600 font-semibold" x-text="fileName"></p></div>
                    </template>
                </div>

                {{-- Toggle: langsung konfirmasi? --}}
                <label class="flex items-center gap-3 cursor-pointer mb-4 p-3 rounded-xl bg-slate-50 dark:bg-slate-700">
                    <input type="checkbox" x-model="autoConfirm" class="form-checkbox w-5 h-5" style="accent-color:#6366f1;">
                    <div>
                        <div class="text-sm font-semibold text-slate-800 dark:text-slate-200">Selesaikan pesanan sekaligus</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">Centang untuk langsung konfirmasi pembayaran setelah upload</div>
                    </div>
                </label>

                <button @click="uploadProof()" :disabled="!file || uploading"
                    :class="!file || uploading ? 'opacity-50 cursor-not-allowed' : 'hover:from-primary-700 hover:to-purple-700'"
                    class="btn btn-primary w-full bg-gradient-to-r from-primary-600 to-purple-600">
                    <i class="fas fa-upload mr-1"></i>
                    <span x-text="uploading ? 'Mengupload...' : (autoConfirm ? 'Upload & Konfirmasi Pesanan' : 'Upload Bukti Transfer')"></span>
                </button>
            </div>
            @endif
        </div>
        @endif

        {{-- Attendees --}}
        @if($order->attendees->count() > 0)
        <div class="card p-6">
            <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4 text-base flex items-center gap-2">
                <i class="fas fa-qrcode text-primary-500"></i> Data Peserta & QR Code
            </h3>
            <div class="space-y-3">
                @foreach($order->attendees as $attendee)
                <div class="flex items-center gap-4 p-4 bg-slate-50 dark:bg-slate-700 rounded-xl">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ urlencode($attendee->qr_code) }}" alt="QR" class="w-16 h-16 rounded-lg flex-shrink-0">
                    <div class="flex-1 min-w-0">
                        <div class="font-semibold text-slate-800 dark:text-slate-200 text-sm">{{ $attendee->name }}</div>
                        <div class="text-xs text-slate-500 dark:text-slate-400">{{ $attendee->email }}</div>
                        <div class="text-xs font-mono text-primary-600 dark:text-primary-400 mt-0.5">{{ $attendee->qr_code }}</div>
                        <div class="text-xs font-semibold mt-1 text-slate-600 dark:text-slate-300">{{ $attendee->ticket?->name }}</div>
                    </div>
                    <div class="text-right flex-shrink-0">
                        @if($attendee->is_attended)
                        <span class="badge badge-success text-xs">✅ Hadir</span>
                        <div class="text-xs text-slate-400 mt-1">{{ $attendee->attended_at?->format('d/m H:i') }}</div>
                        @else
                        <span class="badge badge-gray text-xs">⏳ Belum</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Right sidebar --}}
    <div class="space-y-5">
        <div class="card p-5">
            <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4 text-sm flex items-center gap-2"><i class="fas fa-user text-primary-500"></i> Data Pembeli</h3>
            <div class="space-y-2 text-sm">
                <div><div class="text-xs text-slate-400">Nama</div><div class="font-semibold text-slate-800 dark:text-slate-200">{{ $order->buyer_name }}</div></div>
                <div><div class="text-xs text-slate-400">Email</div><div class="text-slate-700 dark:text-slate-300 text-xs break-all">{{ $order->buyer_email }}</div></div>
                <div><div class="text-xs text-slate-400">Telepon</div><div class="text-slate-700 dark:text-slate-300">{{ $order->buyer_phone ?? '-' }}</div></div>
                @if(!$order->user_id)
                <div class="mt-2 pt-2 border-t border-gray-100 dark:border-slate-700"><span class="text-xs bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full font-semibold">Guest Checkout</span></div>
                @endif
            </div>
        </div>

        <div class="card p-5">
            <h3 class="font-bold text-slate-800 dark:text-slate-200 mb-4 text-sm flex items-center gap-2"><i class="fas fa-credit-card text-primary-500"></i> Pembayaran</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-slate-400 text-xs">Metode</span><span class="font-semibold">{{ $order->payment_method === 'midtrans' ? '⚡ Midtrans' : '🏦 Transfer Bank' }}</span></div>
                @if($order->bankAccount)<div class="flex justify-between"><span class="text-slate-400 text-xs">Rekening</span><span class="font-semibold text-xs">{{ $order->bankAccount->bank_name }}</span></div>@endif
                @if($order->paid_at)<div class="flex justify-between"><span class="text-slate-400 text-xs">Dibayar</span><span class="font-semibold text-xs">{{ $order->paid_at->format('d/m/Y H:i') }}</span></div>@endif
                <div class="pt-2 border-t border-gray-100 dark:border-slate-700 flex justify-between font-black">
                    <span class="text-slate-900 dark:text-white">Total</span>
                    <span class="text-primary-600 dark:text-primary-400 text-base">{{ $order->formatted_total }}</span>
                </div>
            </div>
        </div>

        <div class="card p-5 space-y-2">
            @if(in_array($order->status, ['waiting_payment','processing']))
            <form action="{{ route('admin.orders.confirm', $order) }}" method="POST" id="confirm-form">@csrf</form>
            <button onclick="confirmAction('confirm-form','Konfirmasi Pembayaran?','Email tiket akan dikirim ke pembeli setelah dikonfirmasi.','Ya, Konfirmasi!')" class="btn btn-success w-full">
                <i class="fas fa-check-circle"></i> Konfirmasi Pembayaran
            </button>
            @endif
            @if(in_array($order->status, ['completed','paid']))
            <a href="{{ route('checkout.finish', $order->order_number) }}" target="_blank" class="btn btn-secondary w-full">
                <i class="fas fa-eye"></i> Halaman Tiket
            </a>
            @endif
            @if(!in_array($order->status, ['cancelled','completed','expired']))
            <form action="{{ route('admin.orders.cancel', $order) }}" method="POST" id="cancel-form">@csrf</form>
            <button onclick="confirmAction('cancel-form','Batalkan Order?','Order ini akan dibatalkan.','Ya, Batalkan')" class="btn btn-danger w-full">
                <i class="fas fa-times-circle"></i> Batalkan Order
            </button>
            @endif
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary w-full"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
</div>

@push('scripts')
<script>
function adminUpload() {
    return {
        file: null,
        preview: null,
        fileName: '',
        uploading: false,
        autoConfirm: true,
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
            fd.append('auto_confirm', this.autoConfirm ? '1' : '0');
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
                Swal.fire({ icon:'error', title:'Error', text:'Koneksi error. Coba lagi.' });
            }
            this.uploading = false;
        }
    }
}
</script>
@endpush
@endsection
