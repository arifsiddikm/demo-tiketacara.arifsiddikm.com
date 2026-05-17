{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')
@section('title', 'Masuk — TiketAcara')

@section('content')
<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-br from-primary-500 to-violet-600 flex items-center justify-center shadow-lg">
                    <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20 12v6a2 2 0 01-2 2H6a2 2 0 01-2-2v-6a2 2 0 012-2h12a2 2 0 012 2z"/>
                        <path d="M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2"/>
                        <circle cx="12" cy="15" r="1.5"/>
                    </svg>
                </div>
                <span class="font-display font-800 text-xl text-gray-900 dark:text-white">Tiket<span class="gradient-text">Acara</span></span>
            </a>
            <h1 class="text-2xl font-display font-700 text-gray-900 dark:text-white mt-6">Masuk ke Akun</h1>
            <p class="text-gray-500 text-sm mt-1">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-primary-600 hover:underline font-500">Daftar Gratis</a>
            </p>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-100 dark:border-gray-700 p-8 shadow-sm">
            {{-- Alerts --}}
            @if(session('error'))
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-400 text-sm rounded-xl p-3 mb-5">
                {{ session('error') }}
            </div>
            @endif
            @if(session('success'))
            <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-700 dark:text-green-400 text-sm rounded-xl p-3 mb-5">
                {{ session('success') }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="email" class="form-label">Email</label>
                        <input
                            type="email"
                            id="login-email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            class="form-input @error('email') border-red-400 @enderror"
                            placeholder="nama@email.com"
                        >
                        @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="form-label">Password</label>
                        <div class="relative">
                            <input
                                type="password"
                                id="login-password"
                                name="password"
                                required
                                class="form-input pr-10 @error('password') border-red-400 @enderror"
                                placeholder="••••••••"
                            >
                            <button
                                type="button"
                                onclick="togglePass()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors"
                                title="Tampilkan/sembunyikan password"
                            >
                                <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="remember" class="form-checkbox">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Ingat saya</span>
                        </label>
                        @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-primary-600 hover:underline">Lupa password?</a>
                        @endif
                    </div>

                    <button type="submit" class="btn-primary w-full justify-center py-3 text-base font-600">
                        Masuk
                    </button>
                </div>
            </form>

            {{-- Autofill Buttons --}}
            <div class="mt-5 pt-5 border-t border-gray-100 dark:border-gray-700">
                <p class="text-xs text-gray-400 dark:text-gray-500 text-center mb-3 font-500 uppercase tracking-wide">Testing Cepat</p>
                <div class="grid grid-cols-2 gap-2">
                    <button
                        type="button"
                        onclick="autofillAdmin()"
                        class="flex items-center justify-center gap-1.5 px-3 py-2.5 border border-dashed border-primary-300 dark:border-primary-700 text-primary-600 dark:text-primary-400 rounded-xl text-xs font-600 hover:bg-primary-50 dark:hover:bg-primary-900/20 transition-colors"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Auto-isi Admin
                    </button>
                    <button
                        type="button"
                        onclick="autofillDemo()"
                        class="flex items-center justify-center gap-1.5 px-3 py-2.5 border border-dashed border-violet-300 dark:border-violet-700 text-violet-600 dark:text-violet-400 rounded-xl text-xs font-600 hover:bg-violet-50 dark:hover:bg-violet-900/20 transition-colors"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Auto-isi User Demo
                    </button>
                </div>
                <p class="text-xs text-gray-400 dark:text-gray-500 text-center mt-2">
                    Klik tombol di atas lalu tekan <span class="font-600">Masuk</span>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePass() {
    const input = document.getElementById('login-password');
    input.type = input.type === 'password' ? 'text' : 'password';
}

function autofillAdmin() {
    document.getElementById('login-email').value = 'admin@tiketacara.com';
    document.getElementById('login-password').value = 'password';
    Swal.fire({
        icon: 'info',
        title: '🔑 Form Admin Terisi!',
        html: '<span class="text-sm text-gray-600">Email: <b>admin@tiketacara.com</b><br>Klik tombol <b>Masuk</b> untuk login.</span>',
        timer: 2500,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
    });
}

function autofillDemo() {
    document.getElementById('login-email').value = 'demo@tiketacara.com';
    document.getElementById('login-password').value = 'password';
    Swal.fire({
        icon: 'info',
        title: '👤 Form User Demo Terisi!',
        html: '<span class="text-sm text-gray-600">Email: <b>demo@tiketacara.com</b><br>Klik tombol <b>Masuk</b> untuk login.</span>',
        timer: 2500,
        showConfirmButton: false,
        toast: true,
        position: 'top-end',
        background: document.documentElement.classList.contains('dark') ? '#1f2937' : '#fff',
    });
}
</script>
@endpush
