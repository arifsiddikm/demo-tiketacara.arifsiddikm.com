@extends('layouts.app')
@section('title', 'Daftar Akun')
@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-primary-50 to-purple-50 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 flex items-center justify-center p-4 bg-grid">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 mb-4">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white font-black shadow-lg">TA</div>
                <span class="font-display font-bold text-xl text-slate-900 dark:text-white">Tiket<span style="background:linear-gradient(135deg,#6366f1,#d946ef);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;">Acara</span></span>
            </a>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Buat Akun Baru</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm">Daftar gratis, mulai beli tiket sekarang</p>
        </div>

        <div style="background:#fff;border-radius:1rem;border:1px solid #f1f5f9;box-shadow:0 4px 24px rgba(0,0,0,.08);overflow:hidden;" class="p-6 dark:bg-slate-800">
            @if($errors->any())
            <div class="mb-4 p-3 rounded-xl text-sm" style="background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
                @csrf
                @php
                $fieldStyle = "display:block;width:100%;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;transition:border-color .15s,box-shadow .15s;box-sizing:border-box;";
                $focusJS = "this.style.borderColor='#6366f1';this.style.boxShadow='0 0 0 3px rgba(99,102,241,.15)'";
                $blurJS = "this.style.borderColor='#e2e8f0';this.style.boxShadow='none'";
                @endphp

                <div>
                    <label class="block text-sm font-semibold mb-1.5" style="color:#374151;">Nama Lengkap <span style="color:#ef4444;">*</span></label>
                    <div class="relative">
                        <i class="fas fa-user absolute text-gray-400 text-sm" style="left:.875rem;top:50%;transform:translateY(-50%);pointer-events:none;z-index:1;"></i>
                        <input type="text" name="name" value="{{ old('name') }}"
                            style="{{ $fieldStyle }}padding:.65rem .875rem .65rem 2.75rem;"
                            onfocus="{{ $focusJS }}" onblur="{{ $blurJS }}"
                            placeholder="Nama lengkap Anda" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1.5" style="color:#374151;">Email <span style="color:#ef4444;">*</span></label>
                    <div class="relative">
                        <i class="fas fa-envelope absolute text-gray-400 text-sm" style="left:.875rem;top:50%;transform:translateY(-50%);pointer-events:none;z-index:1;"></i>
                        <input type="email" name="email" value="{{ old('email') }}"
                            style="{{ $fieldStyle }}padding:.65rem .875rem .65rem 2.75rem;"
                            onfocus="{{ $focusJS }}" onblur="{{ $blurJS }}"
                            placeholder="nama@email.com" required>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1.5" style="color:#374151;">No. Telepon</label>
                    <div class="relative">
                        <i class="fas fa-phone absolute text-gray-400 text-sm" style="left:.875rem;top:50%;transform:translateY(-50%);pointer-events:none;z-index:1;"></i>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            style="{{ $fieldStyle }}padding:.65rem .875rem .65rem 2.75rem;"
                            onfocus="{{ $focusJS }}" onblur="{{ $blurJS }}"
                            placeholder="08xxxxxxxxxx">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1.5" style="color:#374151;">Password <span style="color:#ef4444;">*</span></label>
                    <div class="relative" x-data="{ show: false }">
                        <i class="fas fa-lock absolute text-gray-400 text-sm" style="left:.875rem;top:50%;transform:translateY(-50%);pointer-events:none;z-index:1;"></i>
                        <input :type="show ? 'text' : 'password'" name="password"
                            style="{{ $fieldStyle }}padding:.65rem 3rem .65rem 2.75rem;"
                            onfocus="{{ $focusJS }}" onblur="{{ $blurJS }}"
                            placeholder="Min. 8 karakter" required>
                        <button type="button" @click="show = !show"
                            style="position:absolute;right:.875rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;padding:0;">
                            <i class="fas text-sm" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold mb-1.5" style="color:#374151;">Konfirmasi Password <span style="color:#ef4444;">*</span></label>
                    <div class="relative" x-data="{ show: false }">
                        <i class="fas fa-lock absolute text-gray-400 text-sm" style="left:.875rem;top:50%;transform:translateY(-50%);pointer-events:none;z-index:1;"></i>
                        <input :type="show ? 'text' : 'password'" name="password_confirmation"
                            style="{{ $fieldStyle }}padding:.65rem 3rem .65rem 2.75rem;"
                            onfocus="{{ $focusJS }}" onblur="{{ $blurJS }}"
                            placeholder="Ulangi password" required>
                        <button type="button" @click="show = !show"
                            style="position:absolute;right:.875rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;padding:0;">
                            <i class="fas text-sm" :class="show ? 'fa-eye-slash' : 'fa-eye'"></i>
                        </button>
                    </div>
                </div>
                <button type="submit"
                    style="display:flex;align-items:center;justify-content:center;gap:.5rem;width:100%;padding:.875rem;background:#6366f1;color:#fff;font-size:1rem;font-weight:700;border-radius:.75rem;border:none;cursor:pointer;transition:background .15s;"
                    onmouseover="this.style.background='#4f46e5'" onmouseout="this.style.background='#6366f1'">
                    <i class="fas fa-user-plus"></i> Buat Akun
                </button>
            </form>

            <p class="text-center text-sm mt-4" style="color:#94a3b8;">
                Sudah punya akun?
                <a href="{{ route('login') }}" style="color:#6366f1;font-weight:600;text-decoration:none;">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
<style>
.bg-grid{background-image:linear-gradient(rgba(99,102,241,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(99,102,241,.05) 1px,transparent 1px);background-size:40px 40px;}
</style>
@endsection
