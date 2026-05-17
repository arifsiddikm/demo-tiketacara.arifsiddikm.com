<!DOCTYPE html>
<html lang="id" class="scroll-smooth" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }" :class="{ 'dark': darkMode }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'TiketAcara - Platform jual beli tiket event terpercaya di Indonesia. Temukan seminar, konser, workshop, festival dan banyak lagi.')">
    <meta name="keywords" content="@yield('meta_keywords', 'tiket event, jual tiket, beli tiket, seminar, konser, workshop, festival, tiketacara')">
    <meta property="og:title" content="@yield('title', 'TiketAcara') | Platform Tiket Event Indonesia">
    <meta property="og:description" content="@yield('meta_description', 'TiketAcara - Platform jual beli tiket event terpercaya di Indonesia.')">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <title>@yield('title', 'TiketAcara') | Platform Tiket Event Indonesia</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe',
                            300: '#a5b4fc', 400: '#818cf8', 500: '#6366f1',
                            600: '#4f46e5', 700: '#4338ca', 800: '#3730a3', 900: '#312e81',
                        },
                        accent: {
                            50: '#fdf4ff', 100: '#fae8ff', 200: '#f5d0fe',
                            300: '#f0abfc', 400: '#e879f9', 500: '#d946ef',
                            600: '#c026d3', 700: '#a21caf',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'float-delay': 'float 6s ease-in-out 2s infinite',
                        'pulse-slow': 'pulse 4s ease-in-out infinite',
                        'slide-up': 'slideUp 0.5s ease-out',
                        'fade-in': 'fadeIn 0.6s ease-out',
                    },
                    keyframes: {
                        float: { '0%, 100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-15px)' } },
                        slideUp: { from: { opacity: '0', transform: 'translateY(20px)' }, to: { opacity: '1', transform: 'translateY(0)' } },
                        fadeIn: { from: { opacity: '0' }, to: { opacity: '1' } },
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* ===== BASE ===== */
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #6366f1; border-radius: 3px; }

        /* ===== GRID BG ===== */
        .bg-grid {
            background-image: linear-gradient(rgba(99,102,241,0.06) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(99,102,241,0.06) 1px, transparent 1px);
            background-size: 40px 40px;
        }
        .dark .bg-grid {
            background-image: linear-gradient(rgba(99,102,241,0.1) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(99,102,241,0.1) 1px, transparent 1px);
        }

        /* ===== FORM INPUTS ===== */
        .form-input {
            display: block; width: 100%; padding: 0.625rem 0.875rem;
            font-size: 0.875rem; line-height: 1.5;
            color: #1e293b; background: #ffffff;
            border: 1.5px solid #e2e8f0; border-radius: 0.625rem;
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }
        .form-input:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
        .form-input::placeholder { color: #94a3b8; }
        .dark .form-input { background: #1e293b; border-color: #334155; color: #e2e8f0; }
        .dark .form-input:focus { border-color: #6366f1; }

        .form-label {
            display: block; font-size: 0.875rem; font-weight: 600;
            color: #374151; margin-bottom: 0.375rem;
        }
        .dark .form-label { color: #d1d5db; }

        .form-select {
            display: block; width: 100%; padding: 0.625rem 2.5rem 0.625rem 0.875rem;
            font-size: 0.875rem; color: #1e293b; background: #ffffff;
            border: 1.5px solid #e2e8f0; border-radius: 0.625rem;
            outline: none; cursor: pointer;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-repeat: no-repeat; background-position: right 0.625rem center;
            background-size: 1.25rem; appearance: none;
        }
        .form-select:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
        .dark .form-select { background-color: #1e293b; border-color: #334155; color: #e2e8f0; }

        .form-textarea {
            display: block; width: 100%; padding: 0.625rem 0.875rem;
            font-size: 0.875rem; color: #1e293b; background: #ffffff;
            border: 1.5px solid #e2e8f0; border-radius: 0.625rem;
            resize: vertical; min-height: 120px; outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-textarea:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.15); }
        .dark .form-textarea { background: #1e293b; border-color: #334155; color: #e2e8f0; }

        /* ===== CHECKBOX & RADIO ===== */
        .form-checkbox, .form-radio {
            width: 1.125rem; height: 1.125rem;
            color: #6366f1; border: 1.5px solid #d1d5db;
            border-radius: 0.25rem; cursor: pointer;
            accent-color: #6366f1;
        }
        .form-radio { border-radius: 50%; }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex; align-items: center; justify-content: center;
            gap: 0.5rem; padding: 0.625rem 1.25rem; font-size: 0.875rem;
            font-weight: 600; border-radius: 0.625rem; border: none;
            cursor: pointer; transition: all 0.15s; text-decoration: none;
            white-space: nowrap;
        }
        .btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .btn-primary { background: #6366f1; color: #ffffff; }
        .btn-primary:hover { background: #4f46e5; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(99,102,241,0.4); }
        .btn-secondary { background: #f1f5f9; color: #475569; border: 1.5px solid #e2e8f0; }
        .btn-secondary:hover { background: #e2e8f0; }
        .btn-success { background: #22c55e; color: #ffffff; }
        .btn-success:hover { background: #16a34a; }
        .btn-danger { background: #ef4444; color: #ffffff; }
        .btn-danger:hover { background: #dc2626; }
        .btn-warning { background: #f59e0b; color: #ffffff; }
        .btn-warning:hover { background: #d97706; }
        .btn-outline { background: transparent; color: #6366f1; border: 1.5px solid #6366f1; }
        .btn-outline:hover { background: #6366f1; color: #ffffff; }
        .btn-sm { padding: 0.375rem 0.75rem; font-size: 0.8rem; border-radius: 0.5rem; }
        .btn-lg { padding: 0.875rem 1.75rem; font-size: 1rem; border-radius: 0.75rem; }

        /* ===== BADGES ===== */
        .badge { display: inline-flex; align-items: center; padding: 0.2rem 0.6rem; font-size: 0.75rem; font-weight: 600; border-radius: 9999px; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef9c3; color: #854d0e; }
        .badge-danger  { background: #fee2e2; color: #991b1b; }
        .badge-info    { background: #dbeafe; color: #1e40af; }
        .badge-gray    { background: #f1f5f9; color: #475569; }
        .badge-purple  { background: #f3e8ff; color: #7e22ce; }

        /* ===== CARDS ===== */
        .card {
            background: #ffffff; border-radius: 1rem;
            border: 1px solid #f1f5f9;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .dark .card { background: #1e293b; border-color: #334155; }

        /* ===== NAV ===== */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 50;
            background: rgba(255,255,255,0.92); backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(241,245,249,0.8);
            transition: all 0.3s;
        }
        .dark .navbar { background: rgba(15,23,42,0.92); border-color: rgba(51,65,85,0.5); }

        .nav-link {
            font-size: 0.875rem; font-weight: 500; color: #475569;
            padding: 0.375rem 0.75rem; border-radius: 0.5rem;
            transition: all 0.15s; text-decoration: none;
        }
        .nav-link:hover { color: #6366f1; background: #eef2ff; }
        .dark .nav-link { color: #94a3b8; }
        .dark .nav-link:hover { color: #a5b4fc; background: rgba(99,102,241,0.1); }

        /* ===== GRADIENT TEXT ===== */
        .gradient-text {
            background: linear-gradient(135deg, #6366f1, #d946ef);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ===== EVENT CARD ===== */
        .event-card { transition: transform 0.2s, box-shadow 0.2s; }
        .event-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.1); }

        /* ===== SIDEBAR ADMIN ===== */
        .sidebar {
            width: 260px; min-height: 100vh;
            background: #0f172a;
            position: fixed; top: 0; left: 0; z-index: 40;
            transition: transform 0.3s;
            overflow-y: auto;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 0.75rem;
            padding: 0.625rem 1rem; margin: 0.125rem 0.75rem;
            font-size: 0.875rem; font-weight: 500; color: #94a3b8;
            border-radius: 0.625rem; text-decoration: none;
            transition: all 0.15s;
        }
        .sidebar-link:hover { color: #ffffff; background: rgba(99,102,241,0.15); }
        .sidebar-link.active { color: #ffffff; background: #6366f1; }
        .sidebar-link i { width: 1.25rem; text-align: center; }

        /* ===== ADMIN CONTENT ===== */
        .admin-content { margin-left: 260px; min-height: 100vh; background: #f8fafc; }
        .dark .admin-content { background: #0f172a; }

        /* ===== TABLE ===== */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            background: #f8fafc; padding: 0.75rem 1rem;
            text-align: left; font-size: 0.75rem; font-weight: 700;
            color: #64748b; text-transform: uppercase; letter-spacing: 0.05em;
            border-bottom: 1px solid #e2e8f0;
        }
        .dark .data-table th { background: #1e293b; color: #94a3b8; border-color: #334155; }
        .data-table td {
            padding: 0.875rem 1rem; font-size: 0.875rem;
            color: #374151; border-bottom: 1px solid #f1f5f9;
        }
        .dark .data-table td { color: #d1d5db; border-color: #1e293b; }
        .data-table tr:hover td { background: #f8fafc; }
        .dark .data-table tr:hover td { background: #1e293b; }

        /* ===== TICKET TYPE BADGE ===== */
        .ticket-regular { background: #f1f5f9; color: #475569; }
        .ticket-vip     { background: #fef9c3; color: #854d0e; }
        .ticket-vvip    { background: #f3e8ff; color: #7e22ce; }
        .ticket-free    { background: #dcfce7; color: #166534; }
        .ticket-early_bird { background: #dbeafe; color: #1e40af; }

        /* ===== PARALLAX ===== */
        .parallax-hero { will-change: transform; }

        /* ===== ANIMATIONS ===== */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-float-delay { animation: float 6s ease-in-out 2s infinite; }
        .animate-slide-up { animation: slideUp 0.6s ease-out both; }
        .animate-fade-in { animation: fadeIn 0.5s ease-out; }

        /* ===== RESPONSIVE MOBILE SIDEBAR ===== */
        @media (max-width: 1024px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .admin-content { margin-left: 0; }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-white dark:bg-slate-900 text-gray-800 dark:text-gray-100 transition-colors duration-300">

    {{-- NAVBAR --}}
    @unless(request()->routeIs('admin.*'))
    <nav class="navbar" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white font-black text-sm shadow-lg">
                        TA
                    </div>
                    <span class="font-display font-bold text-lg text-slate-900 dark:text-white">Tiket<span class="gradient-text">Acara</span></span>
                </a>

                {{-- Desktop Nav --}}
                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'text-primary-600 bg-primary-50' : '' }}">Beranda</a>
                    <a href="{{ route('events.index') }}" class="nav-link {{ request()->routeIs('events.*') ? 'text-primary-600 bg-primary-50' : '' }}">Events</a>
                    @auth
                    <a href="{{ route('checkout.my-orders') }}" class="nav-link">Pesanan Saya</a>
                    @endauth
                </div>

                {{-- Right side --}}
                <div class="flex items-center gap-2">
                    {{-- Dark mode toggle --}}
                    <button @click="darkMode = !darkMode" class="p-2 rounded-lg text-gray-500 hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-slate-800 transition-colors">
                        <i class="fas fa-sun text-sm" x-show="darkMode"></i>
                        <i class="fas fa-moon text-sm" x-show="!darkMode"></i>
                    </button>

                    @auth
                    <div x-data="{ open: false }" class="relative">
                        <button @click="open = !open" class="flex items-center gap-2 p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-slate-800 transition-colors">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary-400 to-accent-400 flex items-center justify-center text-white text-sm font-bold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <span class="hidden sm:block text-sm font-medium text-gray-700 dark:text-gray-300">{{ auth()->user()->name }}</span>
                            <i class="fas fa-chevron-down text-xs text-gray-400"></i>
                        </button>
                        <div x-show="open" @click.away="open = false" x-transition
                            class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-lg border border-gray-100 dark:border-slate-700 py-1 z-50">
                            @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700">
                                <i class="fas fa-tachometer-alt text-primary-500 w-4"></i> Admin Panel
                            </a>
                            @endif
                            <a href="{{ route('checkout.my-orders') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700">
                                <i class="fas fa-ticket-alt text-primary-500 w-4"></i> Pesanan Saya
                            </a>
                            <hr class="my-1 border-gray-100 dark:border-slate-700">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="button" onclick="confirmLogout()" class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 dark:hover:bg-slate-700">
                                    <i class="fas fa-sign-out-alt w-4"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                    @endauth

                    {{-- Mobile hamburger --}}
                    <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition-colors">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="mobileOpen" x-transition class="md:hidden border-t border-gray-100 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-3 space-y-1">
            <a href="{{ route('home') }}" class="block nav-link">Beranda</a>
            <a href="{{ route('events.index') }}" class="block nav-link">Events</a>
            @auth
            <a href="{{ route('checkout.my-orders') }}" class="block nav-link">Pesanan Saya</a>
            @endauth
        </div>
    </nav>
    <div class="pt-16"></div>
    @endunless

    {{-- Flash Messages --}}
    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
        class="fixed top-20 right-4 z-50 max-w-sm bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl shadow-lg flex items-center gap-3 animate-slide-up">
        <i class="fas fa-check-circle text-green-500"></i>
        <span class="text-sm font-medium">{{ session('success') }}</span>
        <button @click="show = false" class="ml-auto text-green-400 hover:text-green-600"><i class="fas fa-times text-xs"></i></button>
    </div>
    @endif
    @if(session('error'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
        class="fixed top-20 right-4 z-50 max-w-sm bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl shadow-lg flex items-center gap-3 animate-slide-up">
        <i class="fas fa-exclamation-circle text-red-500"></i>
        <span class="text-sm font-medium">{{ session('error') }}</span>
        <button @click="show = false" class="ml-auto text-red-400 hover:text-red-600"><i class="fas fa-times text-xs"></i></button>
    </div>
    @endif

    {{-- MAIN CONTENT --}}
    @yield('content')

    {{-- FOOTER (only for public pages) --}}
    @unless(request()->routeIs('admin.*'))
    <footer class="bg-slate-900 dark:bg-slate-950 text-white pt-16 pb-8 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
                <div class="md:col-span-1">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-accent-500 flex items-center justify-center text-white font-black text-sm">TA</div>
                        <span class="font-display font-bold text-lg">Tiket<span class="gradient-text">Acara</span></span>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed">Platform jual beli tiket event terpercaya di Indonesia. Seminar, konser, workshop, dan masih banyak lagi.</p>
                    <div class="flex gap-3 mt-4">
                        <a href="https://www.instagram.com/arifsiddikm/" target="_blank" class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-pink-600 transition-all"><i class="fab fa-instagram text-sm"></i></a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-blue-500 transition-all"><i class="fab fa-twitter text-sm"></i></a>
                        <a href="#" class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-blue-700 transition-all"><i class="fab fa-facebook text-sm"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3 text-sm uppercase tracking-wider">Event</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('events.index') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Semua Event</a></li>
                        <li><a href="{{ route('events.index', ['category' => 'seminar-workshop']) }}" class="text-slate-400 hover:text-white text-sm transition-colors">Seminar & Workshop</a></li>
                        <li><a href="{{ route('events.index', ['category' => 'konser-musik']) }}" class="text-slate-400 hover:text-white text-sm transition-colors">Konser & Musik</a></li>
                        <li><a href="{{ route('events.index', ['category' => 'festival-budaya']) }}" class="text-slate-400 hover:text-white text-sm transition-colors">Festival & Budaya</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3 text-sm uppercase tracking-wider">Akun</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('register') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Daftar Akun</a></li>
                        <li><a href="{{ route('login') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Masuk</a></li>
                        <li><a href="{{ route('checkout.my-orders') }}" class="text-slate-400 hover:text-white text-sm transition-colors">Pesanan Saya</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-white mb-3 text-sm uppercase tracking-wider">Kontak</h4>
                    <ul class="space-y-2">
                        <li class="flex items-center gap-2 text-slate-400 text-sm"><i class="fas fa-envelope w-4"></i> noreply@arifsiddikm.com</li>
                        <li class="flex items-center gap-2 text-slate-400 text-sm"><i class="fab fa-whatsapp w-4"></i> +62 895-1439-2694</li>
                        <li class="flex items-center gap-2 text-slate-400 text-sm"><i class="fas fa-map-marker-alt w-4"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-slate-500 text-sm">© {{ date('Y') }} TiketAcara. Semua hak dilindungi.</p>
                <div class="flex gap-4 text-sm text-slate-500">
                    <a href="#" class="hover:text-white transition-colors">Syarat & Ketentuan</a>
                    <a href="#" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Back to Top --}}
    <button id="backToTop" onclick="window.scrollTo({top:0,behavior:'smooth'})"
        class="fixed bottom-24 right-5 w-10 h-10 bg-primary-600 text-white rounded-full shadow-lg items-center justify-center hidden hover:bg-primary-700 transition-all z-40 text-sm">
        <i class="fas fa-arrow-up"></i>
    </button>

    {{-- Floating WhatsApp --}}
    <a href="https://wa.me/{{ config('midtrans.admin_whatsapp') }}" target="_blank"
        class="fixed bottom-5 right-5 w-14 h-14 bg-green-500 hover:bg-green-600 text-white rounded-full shadow-xl flex items-center justify-center transition-all hover:scale-110 z-40">
        <i class="fab fa-whatsapp text-2xl"></i>
    </a>
    @endunless

    <script>
        // Back to top visibility
        window.addEventListener('scroll', () => {
            const btn = document.getElementById('backToTop');
            if (btn) btn.style.display = window.scrollY > 400 ? 'flex' : 'none';
        });

        // Logout confirm
        function confirmLogout() {
            Swal.fire({
                title: 'Yakin ingin logout?',
                text: 'Kamu akan keluar dari akun ini.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#6366f1',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal',
                borderRadius: '1rem',
            }).then((result) => {
                if (result.isConfirmed) {
                    document.querySelector('form[action="{{ route('logout') }}"]').submit();
                }
            });
        }

        // SweetAlert for session flash (already handled by toast, but keep for admin too)
        @if(session('swal_success'))
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('swal_success') }}', confirmButtonColor: '#6366f1', borderRadius: '1rem' });
        @endif

        // Intersection Observer for animations
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-slide-up');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    </script>
    @stack('scripts')
</body>
</html>
