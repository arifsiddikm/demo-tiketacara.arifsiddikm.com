<!DOCTYPE html>
<html lang="id" class="scroll-smooth" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', sidebarOpen: window.innerWidth >= 1024 }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin — @yield('title', 'Dashboard') | TiketAcara</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'], display: ['Poppins', 'sans-serif'] }, colors: { primary: { 50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81' } } } }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; }
        .form-input { display:block;width:100%;padding:.6rem .875rem;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;transition:border-color .15s,box-shadow .15s; }
        .form-input:focus { border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.15); }
        .dark .form-input { background:#1e293b;border-color:#334155;color:#e2e8f0; }
        .form-label { display:block;font-size:.875rem;font-weight:600;color:#374151;margin-bottom:.375rem; }
        .dark .form-label { color:#d1d5db; }
        .form-select { display:block;width:100%;padding:.6rem 2.5rem .6rem .875rem;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;outline:none;cursor:pointer;appearance:none;background-image:url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");background-repeat:no-repeat;background-position:right .625rem center;background-size:1.25rem; }
        .form-select:focus { border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.15); }
        .dark .form-select { background-color:#1e293b;border-color:#334155;color:#e2e8f0; }
        .form-textarea { display:block;width:100%;padding:.6rem .875rem;font-size:.875rem;color:#1e293b;background:#fff;border:1.5px solid #e2e8f0;border-radius:.625rem;resize:vertical;min-height:100px;outline:none; }
        .form-textarea:focus { border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.15); }
        .dark .form-textarea { background:#1e293b;border-color:#334155;color:#e2e8f0; }
        .form-checkbox,.form-radio { width:1.1rem;height:1.1rem;accent-color:#6366f1;cursor:pointer; }
        .btn { display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:.6rem 1.2rem;font-size:.875rem;font-weight:600;border-radius:.625rem;border:none;cursor:pointer;transition:all .15s;text-decoration:none;white-space:nowrap; }
        .btn:disabled { opacity:.5;cursor:not-allowed; }
        .btn-primary { background:#6366f1;color:#fff; }
        .btn-primary:hover { background:#4f46e5;transform:translateY(-1px);box-shadow:0 4px 12px rgba(99,102,241,.4); }
        .btn-secondary { background:#f1f5f9;color:#475569;border:1.5px solid #e2e8f0; }
        .btn-secondary:hover { background:#e2e8f0; }
        .btn-success { background:#22c55e;color:#fff; }
        .btn-success:hover { background:#16a34a; }
        .btn-danger { background:#ef4444;color:#fff; }
        .btn-danger:hover { background:#dc2626; }
        .btn-warning { background:#f59e0b;color:#fff; }
        .btn-warning:hover { background:#d97706; }
        .btn-sm { padding:.375rem .75rem;font-size:.8rem;border-radius:.5rem; }
        .badge { display:inline-flex;align-items:center;padding:.2rem .6rem;font-size:.75rem;font-weight:600;border-radius:9999px; }
        .badge-success { background:#dcfce7;color:#166534; }
        .badge-warning { background:#fef9c3;color:#854d0e; }
        .badge-danger  { background:#fee2e2;color:#991b1b; }
        .badge-info    { background:#dbeafe;color:#1e40af; }
        .badge-gray    { background:#f1f5f9;color:#475569; }
        .badge-purple  { background:#f3e8ff;color:#7e22ce; }
        .data-table { width:100%;border-collapse:collapse; }
        .data-table th { background:#f8fafc;padding:.75rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #e2e8f0; }
        .dark .data-table th { background:#1e293b;color:#94a3b8;border-color:#334155; }
        .data-table td { padding:.875rem 1rem;font-size:.875rem;color:#374151;border-bottom:1px solid #f1f5f9;vertical-align:middle; }
        .dark .data-table td { color:#d1d5db;border-color:#1e293b; }
        .data-table tr:hover td { background:#f8fafc; }
        .dark .data-table tr:hover td { background:#1e293b; }
        .sidebar { width:260px;min-height:100vh;background:#0f172a;position:fixed;top:0;left:0;z-index:40;overflow-y:auto;transition:transform .3s ease,opacity .3s; }
        .sidebar-link { display:flex;align-items:center;gap:.75rem;padding:.625rem 1rem;margin:.125rem .75rem;font-size:.875rem;font-weight:500;color:#94a3b8;border-radius:.625rem;text-decoration:none;transition:all .15s; }
        .sidebar-link:hover { color:#fff;background:rgba(99,102,241,.15); }
        .sidebar-link.active { color:#fff;background:#6366f1; }
        .sidebar-link i { width:1.25rem;text-align:center; }
        .admin-content { min-height:100vh;background:#f8fafc;transition:margin-left .3s ease; }
        .dark .admin-content { background:#0f172a; }
        .admin-topbar { background:#fff;border-bottom:1px solid #e2e8f0;padding:.875rem 1.5rem;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:30; }
        .dark .admin-topbar { background:#1e293b;border-color:#334155; }
        .stat-card { background:#fff;border-radius:1rem;padding:1.25rem;border:1px solid #f1f5f9;box-shadow:0 1px 3px rgba(0,0,0,.04);transition:transform .2s,box-shadow .2s; }
        .stat-card:hover { transform:translateY(-2px);box-shadow:0 4px 12px rgba(0,0,0,.08); }
        .dark .stat-card { background:#1e293b;border-color:#334155; }
        .card { background:#fff;border-radius:1rem;border:1px solid #f1f5f9;box-shadow:0 1px 3px rgba(0,0,0,.04);overflow:hidden; }
        .dark .card { background:#1e293b;border-color:#334155; }
        .gradient-text { background:linear-gradient(135deg,#6366f1,#d946ef);-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text; }
        /* Sidebar overlay for mobile */
        .sidebar-overlay { display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:39; }
        @media(max-width:1023px) { .sidebar-overlay.show { display:block; } }
    </style>
    @stack('styles')
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-gray-800 dark:text-gray-100 transition-colors duration-300">

<div class="flex" x-data="adminLayout()" x-init="init()">
    {{-- SIDEBAR --}}
    {{-- Overlay for mobile --}}
    <div class="sidebar-overlay" :class="{ show: sidebarOpen && isMobile }" @click="sidebarOpen = false"></div>

    <aside class="sidebar" :style="sidebarOpen ? 'transform:translateX(0)' : 'transform:translateX(-100%)'">
        {{-- Logo --}}
        <div class="p-5 border-b border-slate-700">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500 to-purple-600 flex items-center justify-center text-white font-black text-sm">TA</div>
                <div>
                    <div class="font-display font-bold text-white text-sm">TiketAcara</div>
                    <div class="text-xs text-slate-500">Admin Panel</div>
                </div>
            </a>
        </div>

        {{-- Admin info --}}
        <div class="p-4 border-b border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-primary-400 to-purple-400 flex items-center justify-center text-white font-bold text-sm">
                    {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                </div>
                <div>
                    <div class="text-white text-sm font-semibold">{{ auth()->user()->name ?? 'Admin' }}</div>
                    <div class="text-slate-500 text-xs">Administrator</div>
                </div>
            </div>
        </div>

        {{-- Nav links --}}
        <nav class="py-3">
            <div class="px-4 mb-1">
                <span class="text-xs font-semibold text-slate-600 uppercase tracking-wider">Utama</span>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="{{ route('admin.events.index') }}" class="sidebar-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i> Events
            </a>
            <a href="{{ route('admin.orders.index') }}" class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                <i class="fas fa-shopping-bag"></i> Transaksi
                @php $pendingCount = \App\Models\Order::whereIn('status', ['waiting_payment', 'processing'])->count(); @endphp
                @if($pendingCount > 0)
                <span class="ml-auto bg-red-500 text-white text-xs rounded-full px-1.5 py-0.5 min-w-[1.25rem] text-center">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.scanner') }}" class="sidebar-link {{ request()->routeIs('admin.scanner') ? 'active' : '' }}">
                <i class="fas fa-qrcode"></i> Scanner QR
            </a>
            <a href="{{ route('admin.attendees') }}" class="sidebar-link {{ request()->routeIs('admin.attendees') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i> Data Absensi
            </a>

            <div class="px-4 mt-4 mb-1">
                <span class="text-xs font-semibold text-slate-600 uppercase tracking-wider">Master Data</span>
            </div>
            <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <a href="{{ route('admin.reports.index') }}" class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i> Laporan
            </a>
            <a href="{{ route('admin.reviews.index') }}" class="sidebar-link {{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}">
                <i class="fas fa-star"></i> Ulasan User
                @php $pendingReviews = \App\Models\Review::where('status','pending')->count(); @endphp
                @if($pendingReviews > 0)
                <span class="ml-auto bg-amber-500 text-white text-xs rounded-full px-1.5 py-0.5 min-w-[1.25rem] text-center">{{ $pendingReviews }}</span>
                @endif
            </a>
            <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">
                <i class="fas fa-quote-left"></i> Testimoni
                @php $pendingTesti = \App\Models\Testimonial::where('status','pending')->count(); @endphp
                @if($pendingTesti > 0)
                <span class="ml-auto bg-amber-500 text-white text-xs rounded-full px-1.5 py-0.5 min-w-[1.25rem] text-center">{{ $pendingTesti }}</span>
                @endif
            </a>

            <div class="px-4 mt-4 mb-1">
                <span class="text-xs font-semibold text-slate-600 uppercase tracking-wider">Aksi</span>
            </div>
            <a href="{{ route('home') }}" target="_blank" class="sidebar-link">
                <i class="fas fa-external-link-alt"></i> Lihat Website
            </a>
            <form method="POST" action="{{ route('logout') }}" id="logout-form">@csrf</form>
            <button type="button" onclick="confirmLogout()" class="sidebar-link w-full text-left text-red-400 hover:text-red-300 hover:bg-red-900/20">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </nav>
    </aside>

    {{-- MAIN CONTENT --}}
    <div class="admin-content flex-1" :style="sidebarOpen && !isMobile ? 'margin-left:260px' : 'margin-left:0'">
        {{-- TOP BAR --}}
        <div class="admin-topbar dark:bg-slate-800 dark:border-slate-700">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h1 class="font-semibold text-gray-800 dark:text-white text-sm">@yield('page_title', 'Dashboard')</h1>
                    <p class="text-xs text-gray-400">@yield('page_subtitle', 'TiketAcara Admin Panel')</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="window.location.href='{{ route('admin.scanner') }}'" class="btn btn-sm" style="background:#22c55e;color:#fff">
                    <i class="fas fa-qrcode"></i> <span class="hidden sm:inline">Scanner</span>
                </button>
                <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">
                    <i class="fas fa-moon" x-show="!darkMode"></i>
                    <i class="fas fa-sun" x-show="darkMode"></i>
                </button>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
            class="mx-6 mt-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl">
            <i class="fas fa-check-circle text-green-500"></i>
            <span class="text-sm font-medium">{{ session('success') }}</span>
            <button @click="show = false" class="ml-auto text-green-400"><i class="fas fa-times text-xs"></i></button>
        </div>
        @endif
        @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
            class="mx-6 mt-4 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl">
            <i class="fas fa-exclamation-circle text-red-500"></i>
            <span class="text-sm font-medium">{{ session('error') }}</span>
            <button @click="show = false" class="ml-auto text-red-400"><i class="fas fa-times text-xs"></i></button>
        </div>
        @endif

        <main class="p-6">
            @yield('content')
        </main>
    </div>
</div>

<script>
function confirmLogout() {
    Swal.fire({
        title: 'Yakin ingin logout?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('logout-form').submit();
        }
    });
}

function confirmDelete(formId, itemName) {
    Swal.fire({
        title: 'Hapus ' + (itemName || 'item') + '?',
        text: 'Data yang dihapus tidak dapat dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

function confirmAction(formId, title, text, confirmText) {
    Swal.fire({
        title: title || 'Konfirmasi',
        text: text || '',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#6366f1',
        cancelButtonColor: '#94a3b8',
        confirmButtonText: confirmText || 'Ya',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}
</script>
@stack('scripts')
<script>
function adminLayout() {
    return {
        sidebarOpen: window.innerWidth >= 1024,
        isMobile: window.innerWidth < 1024,
        init() {
            // Respond to window resize
            window.addEventListener('resize', () => {
                this.isMobile = window.innerWidth < 1024;
                if (window.innerWidth >= 1024) {
                    this.sidebarOpen = true;
                }
            });
        }
    }
}
</script>
</body>
</html>
