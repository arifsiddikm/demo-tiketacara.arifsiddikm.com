@extends('layouts.app')
@section('title', 'Checkout — ' . $event->title)
@section('content')

{{-- Ticket data for JS --}}
<script>
const ticketData = {
    @foreach($event->tickets->where('is_active', true) as $t)
    {{ $t->id }}: { price: {{ (float)$t->price }}, name: '{{ addslashes($t->name) }}', available: {{ (int)$t->available }}, type: '{{ $t->type }}' },
    @endforeach
};
</script>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
     x-data="checkoutForm()"
     x-init="init()">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-slate-400 mb-6">
        <a href="{{ route('home') }}" class="hover:text-primary-600">Beranda</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <a href="{{ route('events.show', $event->slug) }}" class="hover:text-primary-600 truncate max-w-xs">{{ $event->title }}</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-slate-600 dark:text-slate-300">Checkout</span>
    </div>

    @if(session('error'))
    <div class="mb-5 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 rounded-xl text-red-700 dark:text-red-400 text-sm flex items-center gap-2">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

        {{-- ===== FORM (3 cols) ===== --}}
        <div class="lg:col-span-3">
            <h1 class="text-2xl font-black text-slate-900 dark:text-white mb-6">🎟️ Formulir Pemesanan</h1>

            <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form">
                @csrf
                <input type="hidden" name="event_id" value="{{ $event->id }}">

                {{-- STEP 1: Pilih Tiket --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 mb-5">
                    <h2 class="font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-xs font-black">1</span>
                        Pilih Tiket
                    </h2>
                    <div class="space-y-3">
                        @forelse($event->tickets->where('is_active', true) as $ticket)
                        @if($ticket->isAvailable())
                        <label class="block cursor-pointer">
                            <div class="border-2 rounded-xl p-4 transition-all hover:border-primary-300 dark:hover:border-primary-600"
                                 :class="selectedTicketId == {{ $ticket->id }} ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : 'border-gray-200 dark:border-slate-600'">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="ticket_id" value="{{ $ticket->id }}"
                                           @change="selectTicket({{ $ticket->id }})"
                                           {{ old('ticket_id', request('ticket')) == $ticket->id ? 'checked' : '' }}
                                           style="width:1.1rem;height:1.1rem;accent-color:#6366f1;cursor:pointer;flex-shrink:0;">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center justify-between flex-wrap gap-2">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-slate-800 dark:text-slate-200">{{ $ticket->name }}</span>
                                                <span class="text-xs px-2 py-0.5 rounded-full font-semibold
                                                    {{ $ticket->type === 'vip' ? 'bg-yellow-100 text-yellow-800' :
                                                       ($ticket->type === 'vvip' ? 'bg-purple-100 text-purple-800' :
                                                       ($ticket->type === 'free' ? 'bg-green-100 text-green-700' : 'bg-slate-100 text-slate-600')) }}">
                                                    {{ strtoupper($ticket->type) }}
                                                </span>
                                            </div>
                                            <span class="font-black text-primary-600 dark:text-primary-400">{{ $ticket->formatted_price }}</span>
                                        </div>
                                        @if($ticket->description)
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $ticket->description }}</p>
                                        @endif
                                        <div class="flex items-center gap-3 mt-1 text-xs text-slate-400">
                                            <span><i class="fas fa-users mr-1"></i>{{ $ticket->available }} tersisa</span>
                                            <span><i class="fas fa-calendar mr-1"></i>s/d {{ $ticket->sale_end->format('d M Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>
                        @endif
                        @empty
                        <div class="text-center py-6 text-slate-400 text-sm">Belum ada tiket tersedia</div>
                        @endforelse
                    </div>

                    {{-- Quantity --}}
                    <div class="mt-5 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Jumlah Tiket</label>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="decreaseQty()"
                                class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-primary-100 dark:hover:bg-primary-900/30 font-bold text-xl flex items-center justify-center transition-colors text-slate-700 dark:text-slate-200">
                                −
                            </button>
                            <input type="number" name="quantity" x-model.number="qty" min="1" max="10"
                                @change="qty = Math.max(1, Math.min(10, parseInt($event.target.value) || 1))"
                                style="width:4rem;text-align:center;padding:.5rem;font-weight:700;font-size:1.1rem;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;"
                                onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='#e2e8f0'">
                            <button type="button" @click="increaseQty()"
                                class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-700 hover:bg-primary-100 dark:hover:bg-primary-900/30 font-bold text-xl flex items-center justify-center transition-colors text-slate-700 dark:text-slate-200">
                                +
                            </button>
                            <span class="text-slate-400 text-sm">maks. 10 tiket</span>
                        </div>
                    </div>
                </div>

                {{-- STEP 2: Data Pemesan + Nama Tiap Peserta --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 mb-5">
                    <h2 class="font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-xs font-black">2</span>
                        Data Pemesan &amp; Peserta
                    </h2>

                    @auth
                    <div class="mb-4 p-3 bg-primary-50 dark:bg-primary-900/20 border border-primary-200 dark:border-primary-700 rounded-xl flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary-600 flex items-center justify-center text-white font-bold text-sm flex-shrink-0">{{ substr(auth()->user()->name, 0, 1) }}</div>
                        <div class="text-sm"><div class="font-semibold text-primary-700 dark:text-primary-300">{{ auth()->user()->name }}</div><div class="text-primary-600 dark:text-primary-400 text-xs">{{ auth()->user()->email }}</div></div>
                        <span class="ml-auto text-xs bg-primary-100 dark:bg-primary-800 text-primary-600 dark:text-primary-300 px-2 py-0.5 rounded-full font-semibold flex-shrink-0">Login ✓</span>
                    </div>
                    @endauth

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Nama Pemesan <span class="text-red-500">*</span></label>
                            <input type="text" name="buyer_name" value="{{ old('buyer_name', auth()->user()?->name) }}"
                                style="display:block;width:100%;padding:.65rem .875rem;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;box-sizing:border-box;"
                                onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.15)'"
                                onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'"
                                class="dark:bg-slate-700 dark:text-white dark:border-slate-600"
                                placeholder="Nama sesuai KTP" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1.5">Email Pemesan <span class="text-red-500">*</span></label>
                            <input type="email" name="buyer_email" value="{{ old('buyer_email', auth()->user()?->email) }}"
                                style="display:block;width:100%;padding:.65rem .875rem;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;box-sizing:border-box;"
                                onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.15)'"
                                onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'"
                                class="dark:bg-slate-700 dark:text-white dark:border-slate-600"
                                placeholder="Tiket QR dikirim ke email ini" required>
                            <p class="text-xs text-slate-400 mt-1"><i class="fas fa-info-circle mr-1"></i>QR code &amp; PDF tiket dikirim ke email ini</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-1.5">No. WhatsApp</label>
                            <input type="text" name="buyer_phone" value="{{ old('buyer_phone', auth()->user()?->phone) }}"
                                style="display:block;width:100%;padding:.65rem .875rem;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;box-sizing:border-box;"
                                onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.15)'"
                                onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'"
                                class="dark:bg-slate-700 dark:text-white dark:border-slate-600"
                                placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    {{-- Nama tiap peserta (muncul jika qty > 0 dan tiket dipilih) --}}
                    <div x-show="qty > 0 && selectedTicketId" x-transition class="mt-5 pt-4 border-t border-gray-100 dark:border-slate-700">
                        <h3 class="font-bold text-slate-700 dark:text-slate-300 text-sm mb-3 flex items-center gap-2">
                            <i class="fas fa-users text-primary-500 text-xs"></i>
                            Nama Peserta (per tiket)
                            <span class="text-xs text-slate-400 font-normal">— boleh beda dengan pemesan</span>
                        </h3>
                        <div class="space-y-2">
                            <template x-for="i in qty" :key="i">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-full bg-primary-100 dark:bg-primary-900/30 flex items-center justify-center text-primary-600 dark:text-primary-400 font-black text-xs flex-shrink-0" x-text="i"></div>
                                    <input type="text" :name="'attendee_names[' + (i-1) + ']'"
                                        :placeholder="'Nama peserta tiket ke-' + i"
                                        style="display:block;width:100%;padding:.55rem .875rem;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;box-sizing:border-box;"
                                        onfocus="this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.15)'"
                                        onblur="this.style.borderColor='#e2e8f0';this.style.boxShadow='none'"
                                        class="dark:bg-slate-700 dark:text-white dark:border-slate-600"
                                        required>
                                </div>
                            </template>
                        </div>
                        <p class="text-xs text-slate-400 mt-2">Nama peserta akan tertera di QR code masing-masing tiket</p>
                    </div>
                </div>

                {{-- STEP 3: Metode Bayar --}}
                <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 mb-5">
                    <h2 class="font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center gap-2">
                        <span class="w-6 h-6 bg-primary-600 text-white rounded-full flex items-center justify-center text-xs font-black">3</span>
                        Metode Pembayaran
                    </h2>
                    <div class="space-y-3">
                        <label class="block cursor-pointer">
                            <div class="border-2 rounded-xl p-4 transition-all"
                                 :class="paymentMethod === 'midtrans' ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : 'border-gray-200 dark:border-slate-600 hover:border-primary-300'">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="midtrans" x-model="paymentMethod"
                                           style="width:1.1rem;height:1.1rem;accent-color:#6366f1;cursor:pointer;flex-shrink:0;">
                                    <div class="flex-1">
                                        <div class="font-bold text-slate-800 dark:text-slate-200 text-sm">⚡ Midtrans (QRIS, GoPay, VA, Kartu Kredit)</div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Pembayaran digital instan, dikonfirmasi otomatis</div>
                                    </div>
                                    <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-semibold flex-shrink-0">Recommended</span>
                                </div>
                            </div>
                        </label>
                        <label class="block cursor-pointer">
                            <div class="border-2 rounded-xl p-4 transition-all"
                                 :class="paymentMethod === 'bank_transfer' ? 'border-primary-500 bg-primary-50 dark:bg-primary-900/20' : 'border-gray-200 dark:border-slate-600 hover:border-primary-300'">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="bank_transfer" x-model="paymentMethod"
                                           style="width:1.1rem;height:1.1rem;accent-color:#6366f1;cursor:pointer;flex-shrink:0;">
                                    <div>
                                        <div class="font-bold text-slate-800 dark:text-slate-200 text-sm">🏦 Transfer Bank Manual</div>
                                        <div class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Konfirmasi 1-3 jam kerja, upload bukti TF</div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    {{-- Bank accounts --}}
                    <div x-show="paymentMethod === 'bank_transfer'" x-transition class="mt-4">
                        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">Rekening Tujuan <span class="text-red-500">*</span></label>
                        <div class="space-y-2">
                            @foreach($bankAccounts as $bank)
                            <label class="block cursor-pointer">
                                <div class="border-2 border-gray-200 dark:border-slate-600 rounded-xl p-3 hover:border-primary-300 transition-all flex items-center gap-3">
                                    <input type="radio" name="bank_account_id" value="{{ $bank->id }}"
                                           style="width:1.1rem;height:1.1rem;accent-color:#6366f1;cursor:pointer;">
                                    <div>
                                        <div class="font-bold text-slate-800 dark:text-slate-200 text-sm">{{ $bank->bank_name }}</div>
                                        <div class="text-slate-500 dark:text-slate-400 text-xs">{{ $bank->account_number }} · a.n. {{ $bank->account_name }}</div>
                                    </div>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Submit --}}
                <button type="button" @click="submitForm()"
                    class="w-full bg-gradient-to-r from-primary-600 to-purple-600 hover:from-primary-700 hover:to-purple-700 text-white font-black py-4 rounded-2xl text-base transition-all hover:scale-105 shadow-lg shadow-primary-500/30 flex items-center justify-center gap-2">
                    <i class="fas fa-lock"></i>
                    <span>Lanjut ke Pembayaran</span>
                    <span x-show="ticketPrice > 0" class="ml-1 opacity-90 font-normal text-sm" x-text="'— ' + formattedTotal"></span>
                </button>
                <p class="text-center text-xs text-slate-400 mt-2"><i class="fas fa-shield-alt mr-1"></i> Pembayaran aman &amp; terenkripsi</p>
            </form>
        </div>

        {{-- ===== SUMMARY (2 cols) ===== --}}
        <div class="lg:col-span-2">
            <div class="sticky top-24 space-y-4">
                <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 overflow-hidden shadow-sm">
                    <div class="bg-gradient-to-r from-primary-600 to-purple-600 p-5">
                        <h3 class="font-bold text-white text-base">📋 Ringkasan Pesanan</h3>
                    </div>
                    <div class="p-5">
                        {{-- Event --}}
                        <div class="flex gap-3 mb-4 pb-4 border-b border-gray-100 dark:border-slate-700">
                            <img src="{{ $event->thumbnail_url }}" alt="{{ $event->title }}"
                                 class="w-14 h-14 rounded-xl object-cover flex-shrink-0 shadow-sm"
                                 onerror="this.src='https://picsum.photos/seed/{{ $event->id + 300 }}/200/200'">
                            <div class="min-w-0">
                                <div class="font-bold text-slate-800 dark:text-slate-200 text-sm leading-tight line-clamp-2">{{ $event->title }}</div>
                                <div class="flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400 mt-1">
                                    <i class="fas fa-calendar text-primary-400 flex-shrink-0"></i>
                                    <span>{{ $event->event_start->translatedFormat('d M Y') }}</span>
                                </div>
                                <div class="flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400">
                                    <i class="fas fa-map-marker-alt text-primary-400 flex-shrink-0"></i>
                                    <span class="truncate">{{ $event->city }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Detail rows --}}
                        <div class="space-y-3">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-slate-500 dark:text-slate-400">Tiket</span>
                                <span class="text-sm font-semibold text-slate-800 dark:text-slate-200 text-right max-w-32 truncate"
                                      x-text="ticketName || '—'"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-slate-500 dark:text-slate-400">Jumlah</span>
                                <span class="text-sm font-semibold text-slate-800 dark:text-slate-200"
                                      x-text="qty + ' tiket'"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-slate-500 dark:text-slate-400">Harga satuan</span>
                                <span class="text-sm font-semibold text-slate-800 dark:text-slate-200"
                                      x-text="ticketPrice > 0 ? 'Rp ' + Number(ticketPrice).toLocaleString('id-ID') : '—'"></span>
                            </div>

                            {{-- Divider --}}
                            <div class="border-t border-dashed border-gray-200 dark:border-slate-600 pt-3 mt-1">
                                <div class="flex justify-between items-center">
                                    <span class="font-black text-slate-900 dark:text-white">Total</span>
                                    <span class="font-black text-xl text-primary-600 dark:text-primary-400"
                                          x-text="ticketPrice > 0 ? 'Rp ' + Number(ticketPrice * qty).toLocaleString('id-ID') : '—'"></span>
                                </div>
                                <div x-show="ticketPrice === 0 && selectedTicketId"
                                     class="text-xs text-center text-green-600 font-bold mt-1">
                                    🎉 GRATIS
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-2xl border border-blue-200 dark:border-blue-800">
                    <p class="text-xs text-blue-700 dark:text-blue-300 font-semibold mb-2"><i class="fas fa-info-circle mr-1"></i> Info Penting</p>
                    <ul class="text-xs text-blue-600 dark:text-blue-400 space-y-1">
                        <li>• QR code &amp; PDF tiket dikirim ke email setelah pembayaran</li>
                        <li>• Tunjukkan QR code saat masuk venue</li>
                        <li>• Tiket tidak bisa di-refund setelah dibayar</li>
                        <li>• Bisa checkout tanpa login</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function checkoutForm() {
    const preSelected = '{{ old("ticket_id", request("ticket")) }}' || null;
    const initTicket  = preSelected && ticketData[preSelected] ? ticketData[preSelected] : null;

    return {
        selectedTicketId: preSelected ? Number(preSelected) : null,
        qty:              {{ old('quantity', 1) }},
        ticketPrice:      initTicket ? initTicket.price  : 0,
        ticketName:       initTicket ? initTicket.name   : '',
        paymentMethod:    '{{ old("payment_method", "midtrans") }}',

        init() {
            // nothing extra needed — Alpine will bind from initial values
        },

        selectTicket(id) {
            this.selectedTicketId = id;
            if (ticketData[id]) {
                this.ticketPrice = ticketData[id].price;
                this.ticketName  = ticketData[id].name;
            }
        },

        increaseQty() { if (this.qty < 10) this.qty++; },
        decreaseQty() { if (this.qty > 1)  this.qty--; },

        get formattedTotal() {
            if (!this.ticketPrice && this.ticketPrice !== 0) return '—';
            if (this.ticketPrice === 0) return 'Gratis';
            return 'Rp ' + Number(this.ticketPrice * this.qty).toLocaleString('id-ID');
        },

        submitForm() {
            if (!this.selectedTicketId) {
                Swal.fire({ icon:'warning', title:'Pilih Tiket', text:'Silakan pilih jenis tiket terlebih dahulu.', confirmButtonColor:'#6366f1' });
                return;
            }
            const buyerName  = document.querySelector('[name="buyer_name"]').value.trim();
            const buyerEmail = document.querySelector('[name="buyer_email"]').value.trim();
            if (!buyerName || !buyerEmail) {
                Swal.fire({ icon:'warning', title:'Lengkapi Data', text:'Nama dan email pemesan wajib diisi.', confirmButtonColor:'#6366f1' });
                return;
            }
            // Validate attendee names
            const attendeeInputs = document.querySelectorAll('[name^="attendee_names"]');
            for (let inp of attendeeInputs) {
                if (!inp.value.trim()) {
                    Swal.fire({ icon:'warning', title:'Nama Peserta Kosong', text:'Isi nama semua peserta sebelum lanjut.', confirmButtonColor:'#6366f1' });
                    inp.focus();
                    return;
                }
            }
            if (this.paymentMethod === 'bank_transfer' && !document.querySelector('input[name="bank_account_id"]:checked')) {
                Swal.fire({ icon:'warning', title:'Pilih Rekening', text:'Silakan pilih rekening tujuan transfer.', confirmButtonColor:'#6366f1' });
                return;
            }
            Swal.fire({
                title: 'Konfirmasi Pesanan',
                html: `
                    <div style="text-align:left;font-size:.875rem;line-height:1.8">
                        <div style="margin-bottom:.25rem">🎟️ <strong>${this.ticketName}</strong></div>
                        <div style="margin-bottom:.25rem">👥 <strong>${this.qty}</strong> tiket</div>
                        <div style="margin-bottom:.25rem">💳 ${this.paymentMethod === 'midtrans' ? '⚡ Midtrans' : '🏦 Transfer Bank'}</div>
                        <div style="margin-top:.75rem;padding:.75rem;background:#eef2ff;border-radius:.5rem;font-size:1rem;font-weight:900;color:#4338ca">
                            Total: ${this.formattedTotal}
                        </div>
                    </div>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: '✅ Ya, Pesan Sekarang!',
                cancelButtonText: 'Cek Lagi',
            }).then((result) => {
                if (result.isConfirmed) document.getElementById('checkout-form').submit();
            });
        }
    }
}
</script>
@endsection
