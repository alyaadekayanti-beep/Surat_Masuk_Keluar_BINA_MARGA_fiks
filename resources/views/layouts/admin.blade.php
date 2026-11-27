<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Admin') — Bidang Bina Marga</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: { 50:'#f0f7ff', 100:'#e0effe', 200:'#bae0fd', 300:'#7cc8fb', 400:'#36aaf6', 500:'#0c8ee8', 600:'#006ec6', 700:'#0057a1', 800:'#044985', 900:'#0a3d6f', 950:'#06264a' },
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @stack('styles')
</head>
<body class="font-sans bg-gray-50 text-gray-800 antialiased">

<div class="flex h-screen overflow-hidden">

    {{-- Sidebar --}}
    <aside id="sidebar" class="w-64 bg-primary-950 text-white flex flex-col flex-shrink-0 transition-all duration-300 z-40">
        {{-- Logo --}}
        <div class="px-6 py-5 border-b border-primary-800">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.binamarga.jpeg') }}"
                alt="Logo Bina Marga"
                class="w-9 h-9 object-cover rounded-lg">
                <div>
                    <p class="text-xs text-primary-300 font-medium uppercase tracking-widest">PUPR Provinsi NTB</p>
                    <p class="text-sm font-semibold text-white leading-tight">Bidang Bina Marga</p>
                </div>
            </div>
        </div>

        {{-- User Info }}
        <div class="px-6 py-4 border-b border-primary-800">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center text-xs font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->name }}</p>
                    <span class="text-xs text-primary-300 bg-primary-800 px-2 py-0.5 rounded-full">Admin</span>
                </div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            <p class="text-xs text-primary-400 uppercase tracking-widest px-3 mb-2 font-medium">Menu Utama</p>

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600 text-white' : 'text-primary-200 hover:bg-primary-800 hover:text-white' }}">
                <i class="fas fa-chart-pie w-4 text-center"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('admin.surat-masuk.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('admin.surat-masuk.*') ? 'bg-primary-600 text-white' : 'text-primary-200 hover:bg-primary-800 hover:text-white' }}">
                <i class="fas fa-inbox w-4 text-center"></i>
                <span>Surat Masuk</span>
            </a>

            <a href="{{ route('admin.surat-keluar.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('admin.surat-keluar.*') ? 'bg-primary-600 text-white' : 'text-primary-200 hover:bg-primary-800 hover:text-white' }}">
                <i class="fas fa-paper-plane w-4 text-center"></i>
                <span>Surat Keluar</span>
            </a>

            <a href="{{ route('admin.search') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('admin.search') ? 'bg-primary-600 text-white' : 'text-primary-200 hover:bg-primary-800 hover:text-white' }}">
                <i class="fas fa-search w-4 text-center"></i>
                <span>Pencarian</span>
            </a>

            <a href="{{ route('admin.ruangan.index') }}"
               class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all {{ request()->routeIs('admin.ruangan.*') ? 'bg-primary-600 text-white' : 'text-primary-200 hover:bg-primary-800 hover:text-white' }}">
                <i class="fas fa-door-open w-4 text-center"></i>
                <span>Ruangan</span>
            </a>

            <div class="pt-2">
                <p class="text-xs text-primary-400 uppercase tracking-widest px-3 mb-2 font-medium">Akun</p>
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-primary-200 hover:bg-primary-800 hover:text-white transition-all">
                    <i class="fas fa-home w-4 text-center"></i>
                    <span>Ke Beranda</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-primary-200 hover:bg-red-600 hover:text-white transition-all">
                        <i class="fas fa-sign-out-alt w-4 text-center"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    {{-- Main Content --}}
    <div class="flex-1 flex flex-col overflow-hidden">

        {{-- Top Header --}}
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="text-gray-500 hover:text-gray-700 lg:hidden">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h1 class="text-base font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-gray-500">@yield('page-subtitle', 'Kelola data surat instansi')</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-sm text-gray-500 hidden sm:block">{{ now()->isoFormat('dddd, D MMMM YYYY') }}</span>
                <div class="w-8 h-8 bg-primary-600 rounded-full flex items-center justify-center text-xs font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto p-6">
            @if(session('success'))
            <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 rounded-xl px-4 py-3">
                <i class="fas fa-check-circle text-green-500"></i>
                <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
            </div>
            @endif
            @if(session('error'))
            <div class="mb-4 flex items-center gap-3 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                <i class="fas fa-exclamation-circle text-red-500"></i>
                <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
            </div>
            @endif
            @yield('content')
        </main>
    </div>
</div>

@stack('modals')

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('-translate-x-full');
}
</script>
@stack('scripts')
</body>
</html>
