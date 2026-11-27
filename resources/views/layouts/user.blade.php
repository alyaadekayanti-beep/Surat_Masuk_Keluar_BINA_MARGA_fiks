<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Pengguna') — Bidang Bina Marga</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: { 50:'#f0f7ff', 100:'#e0effe', 500:'#0c8ee8', 600:'#006ec6', 700:'#0057a1', 800:'#044985', 900:'#0a3d6f', 950:'#06264a' },
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="font-sans bg-slate-50 text-gray-800 antialiased">

<div class="min-h-screen flex flex-col">
    {{-- Top Navbar --}}
    <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                <img src="{{ asset('images/logo.binamarga.jpeg') }}"
                alt="Logo Bina Marga"
                class="w-9 h-9 object-cover rounded-lg">
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-800">Bidang Bina Marga</p>
                <p class="text-xs text-gray-500">Portal Surat</p>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center text-xs font-bold text-primary-700">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="hidden sm:block">
                    <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">Pengguna</p>
                </div>
            </div>
            <a href="{{ route('home') }}" class="text-sm text-gray-500 hover:text-gray-700 px-3 py-1.5 rounded-lg hover:bg-gray-100 transition-all">
                <i class="fas fa-home mr-1"></i> Beranda
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-red-500 hover:text-red-700 px-3 py-1.5 rounded-lg hover:bg-red-50 transition-all">
                    <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                </button>
            </form>
        </div>
    </header>

    {{-- Content --}}
    <main class="flex-1 p-6 max-w-6xl mx-auto w-full">
        @if(session('success'))
        <div class="mb-4 flex items-center gap-3 bg-green-50 border border-green-200 rounded-xl px-4 py-3">
            <i class="fas fa-check-circle text-green-500"></i>
            <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
        </div>
        @endif
        @yield('content')
    </main>

    <footer class="text-center py-4 text-xs text-gray-400 border-t border-gray-200">
        © {{ date('Y') }} Bidang Bina Marga — Sistem Agenda Surat
    </footer>
</div>

@stack('modals')
@stack('scripts')
</body>
</html>
