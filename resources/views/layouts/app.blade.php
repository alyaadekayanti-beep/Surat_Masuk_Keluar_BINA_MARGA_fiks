<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Agenda Surat') — Bidang Bina Marga</title>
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
    @yield('content')

    @if(session('success'))
    <div id="toast-success" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 bg-white border border-green-200 shadow-lg rounded-xl px-5 py-4 transition-all">
        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-check text-green-600 text-sm"></i>
        </div>
        <p class="text-sm font-medium text-gray-700">{{ session('success') }}</p>
        <button onclick="document.getElementById('toast-success').remove()" class="ml-2 text-gray-400 hover:text-gray-600">
            <i class="fas fa-times text-xs"></i>
        </button>
    </div>
    <script>setTimeout(() => { const t = document.getElementById('toast-success'); if(t) t.remove(); }, 4000);</script>
    @endif

    @if(session('error'))
    <div id="toast-error" class="fixed bottom-6 right-6 z-50 flex items-center gap-3 bg-white border border-red-200 shadow-lg rounded-xl px-5 py-4">
        <div class="w-8 h-8 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
            <i class="fas fa-exclamation text-red-600 text-sm"></i>
        </div>
        <p class="text-sm font-medium text-gray-700">{{ session('error') }}</p>
    </div>
    <script>setTimeout(() => { const t = document.getElementById('toast-error'); if(t) t.remove(); }, 4000);</script>
    @endif

    @stack('scripts')
</body>
</html>
