<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Agenda Surat — Bidang Bina Marga</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: {
                            50:'#f0f7ff', 100:'#e0effe', 200:'#bae0fd',
                            300:'#7cc8fb', 400:'#36aaf6', 500:'#0c8ee8',
                            600:'#006ec6', 700:'#0057a1', 800:'#044985',
                            900:'#0a3d6f', 950:'#06264a'
                        },
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .hero-pattern { background-image: radial-gradient(circle at 20% 50%, rgba(12,142,232,0.08) 0%, transparent 50%), radial-gradient(circle at 80% 20%, rgba(0,110,198,0.06) 0%, transparent 50%); }
        .form-input { @apply w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition-all; }
        .btn-primary { @apply inline-flex items-center justify-center gap-2 bg-primary-600 text-white text-sm font-medium px-6 py-2.5 rounded-xl hover:bg-primary-700 transition-all duration-200 disabled:opacity-60 disabled:cursor-not-allowed; }
    </style>
</head>
<body class="font-sans bg-white text-gray-800 antialiased">

{{-- ===== NAVBAR ===== --}}
<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-100">
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
        {{-- Logo --}}
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-primary-600 rounded-xl flex items-center justify-center shadow-sm">
                <img src="{{ asset('images/logo.binamarga.jpeg') }}"
                alt="Logo Bina Marga"
                class="w-9 h-9 object-cover rounded-lg">
            </div>
            <div>
                <p class="text-sm font-semibold text-gray-900 leading-tight">Bidang Bina Marga</p>
                <p class="text-xs text-gray-500">Sistem Agenda Surat</p>
            </div>
        </div>

        {{-- Nav Actions --}}
        <div class="flex items-center gap-3">
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('user.dashboard') }}"
                   class="btn-primary">
                    <i class="fas fa-th-large text-xs"></i> Dashboard
                </a>
            @else
                <a href="{{ route('register', ['role' => 'user']) }}"
                   class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-gray-900 px-4 py-2 rounded-xl border border-gray-200 hover:border-gray-300 transition-all">
                    <i class="fas fa-user-plus text-xs"></i> Daftar
                </a>
                <div class="relative" id="loginDropdownWrapper">
                    <button onclick="toggleLoginMenu()" class="btn-primary">
                        <i class="fas fa-sign-in-alt text-xs"></i> Masuk
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    <div id="loginMenu" class="hidden absolute right-0 top-12 w-52 bg-white rounded-2xl shadow-xl border border-gray-100 p-2 z-50">
                        <p class="text-xs text-gray-400 uppercase tracking-widest px-3 py-2 font-medium">Masuk sebagai</p>
                        <a href="{{ route('login', ['role' => 'admin']) }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-primary-50 text-sm font-medium text-gray-700 hover:text-primary-700 transition-all group">
                            <div class="w-7 h-7 bg-primary-100 rounded-lg flex items-center justify-center group-hover:bg-primary-200 transition-all">
                                <i class="fas fa-shield-halved text-primary-600 text-xs"></i>
                            </div>
                            Admin
                        </a>
                        <a href="{{ route('login', ['role' => 'user']) }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl hover:bg-slate-50 text-sm font-medium text-gray-700 hover:text-gray-900 transition-all group">
                            <div class="w-7 h-7 bg-slate-100 rounded-lg flex items-center justify-center group-hover:bg-slate-200 transition-all">
                                <i class="fas fa-user text-slate-600 text-xs"></i>
                            </div>
                            Pengguna
                        </a>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</header>

{{-- ===== HERO SECTION ===== --}}
<section class="hero-pattern pt-28 pb-20 px-6">
    <div class="max-w-6xl mx-auto">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            {{-- Left: Teks --}}
            <div>
                <div class="inline-flex items-center gap-2 bg-primary-50 text-primary-700 text-xs font-medium px-3 py-1.5 rounded-full border border-primary-100 mb-6">
                    <span class="w-1.5 h-1.5 bg-primary-500 rounded-full animate-pulse"></span>
                    Sistem Digital Terpadu
                </div>
                <h1 class="text-4xl lg:text-5xl font-bold text-gray-900 leading-tight mb-5">
                    Kelola Surat<br>
                    <span class="text-primary-600">Lebih Efisien</span>
                </h1>
                <p class="text-gray-500 text-base leading-relaxed mb-8 max-w-md">
                    Platform pengelolaan agenda surat masuk, surat keluar, dan disposisi Bidang Bina Marga yang terintegrasi, mudah digunakan, dan dapat diakses kapan saja.
                </p>

                <div class="flex flex-wrap gap-4 mb-10">
                    @auth
                        <a href="{{ route('user.dashboard') }}" class="btn-primary py-3 px-7 shadow-lg shadow-primary-200">
                            <i class="fas fa-paper-plane text-xs"></i> Kirim Surat Sekarang
                        </a>
                    @else
                        <a href="{{ route('register', ['role' => 'user']) }}" class="btn-primary py-3 px-7 shadow-lg shadow-primary-200">
                            <i class="fas fa-user-plus text-xs"></i> Daftar & Kirim Surat
                        </a>
                        <a href="{{ route('login', ['role' => 'user']) }}" class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-gray-900 px-4 py-3 rounded-xl border border-gray-200 hover:border-gray-300 transition-all">
                            Sudah punya akun? Masuk <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    @endauth
                </div>

                {{-- Stats --}}
                <div class="flex gap-8">
                    <div>
                        <p class="text-2xl font-bold text-gray-900">100%</p>
                        <p class="text-xs text-gray-500 mt-0.5">Terdigitalisasi</p>
                    </div>
                    <div class="w-px bg-gray-200"></div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">Real-time</p>
                        <p class="text-xs text-gray-500 mt-0.5">Tracking Status</p>
                    </div>
                    <div class="w-px bg-gray-200"></div>
                    <div>
                        <p class="text-2xl font-bold text-gray-900">Aman</p>
                        <p class="text-xs text-gray-500 mt-0.5">Multi-role Akses</p>
                    </div>
                </div>
            </div>

            {{-- Right: Visual Card --}}
            <div class="hidden lg:block">
                <div class="relative">
                    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6">
                        <div class="flex items-center justify-between mb-5">
                            <p class="text-sm font-semibold text-gray-800">Agenda Surat Terbaru</p>
                            <span class="text-xs text-primary-600 bg-primary-50 px-2.5 py-1 rounded-full font-medium">Live</span>
                        </div>
                        <div class="space-y-3">
                            @foreach([['Surat Undangan Rapat Koordinasi','Dinas PU','Penting','bg-orange-100 text-orange-600'],['Permohonan Data Jalan','BPKAD','Biasa','bg-blue-100 text-blue-600'],['Laporan Bulanan Infrastruktur','Internal','Segera','bg-red-100 text-red-600']] as $item)
                            <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                                <div class="w-8 h-8 bg-primary-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-envelope text-primary-600 text-xs"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-xs font-medium text-gray-800 truncate">{{ $item[0] }}</p>
                                    <p class="text-xs text-gray-500">{{ $item[1] }}</p>
                                </div>
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full {{ $item[3] }}">{{ $item[2] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    {{-- Floating badge --}}
                    <div class="absolute -top-4 -right-4 bg-green-500 text-white text-xs font-semibold px-3 py-1.5 rounded-full shadow-lg">
                        <i class="fas fa-check mr-1"></i> Terkirim
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== FITUR ===== --}}
<section id="fitur" class="py-20 px-6 bg-gray-50">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-12">
            <p class="text-xs text-primary-600 font-semibold uppercase tracking-widest mb-3">Fitur Unggulan</p>
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Semua yang Anda Butuhkan</h2>
            <p class="text-gray-500 max-w-lg mx-auto text-sm leading-relaxed">Pengelolaan surat yang lengkap dalam satu platform terintegrasi.</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['fa-inbox','bg-blue-50 text-blue-600','Surat Masuk','Catat dan kelola seluruh surat masuk dengan nomor agenda otomatis.'],
                ['fa-paper-plane','bg-green-50 text-green-600','Surat Keluar','Rekap surat keluar lengkap dengan klasifikasi dan arsip digital.'],
                ['fa-tasks','bg-orange-50 text-orange-600','Disposisi','Teruskan surat ke bagian terkait dengan catatan instruksi.'],
                ['fa-chart-bar','bg-purple-50 text-purple-600','Rekapitulasi','Ekspor data ke PDF/Excel sesuai format buku agenda fisik.'],
            ] as $f)
            <div class="bg-white rounded-2xl p-6 border border-gray-100 hover:shadow-md transition-all group">
                <div class="w-11 h-11 {{ $f[1] }} rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <i class="fas {{ $f[0] }} text-base"></i>
                </div>
                <h3 class="text-sm font-semibold text-gray-800 mb-2">{{ $f[2] }}</h3>
                <p class="text-xs text-gray-500 leading-relaxed">{{ $f[3] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== CTA KIRIM SURAT ===== --}}
<section id="form-surat" class="py-20 px-6 bg-white">
    <div class="max-w-2xl mx-auto text-center">
        <div class="text-center mb-10">
            <p class="text-xs text-primary-600 font-semibold uppercase tracking-widest mb-3">Layanan Pengiriman Surat</p>
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Kirim Surat ke Kami</h2>
            <p class="text-gray-500 text-sm leading-relaxed max-w-lg mx-auto">
                Untuk mengirimkan surat secara resmi, Anda perlu <strong>mendaftar akun</strong> terlebih dahulu.
                Dengan akun, Anda dapat memantau status surat dan menerima balasan langsung di dashboard.
            </p>
        </div>

        @auth
            {{-- Sudah login → langsung ke dashboard --}}
            <div class="bg-green-50 border border-green-100 rounded-2xl p-8">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                </div>
                <p class="text-sm font-semibold text-gray-800 mb-1">Anda sudah masuk sebagai <span class="text-green-700">{{ auth()->user()->name }}</span></p>
                <p class="text-xs text-gray-500 mb-5">Klik tombol di bawah untuk membuka dashboard dan mengirim surat.</p>
                <a href="{{ route('user.dashboard') }}"
                   class="btn-primary py-3 px-8 shadow-lg shadow-primary-200">
                    <i class="fas fa-paper-plane text-xs"></i> Kirim Surat di Dashboard
                </a>
            </div>
        @else
            {{-- Belum login → tampilkan pilihan --}}
            <div class="grid md:grid-cols-2 gap-6">
                {{-- Daftar Akun Baru --}}
                <div class="bg-primary-50 border border-primary-100 rounded-2xl p-7 flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-primary-600 rounded-2xl flex items-center justify-center mb-4 shadow-lg shadow-primary-200">
                        <i class="fas fa-user-plus text-white text-xl"></i>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 mb-2">Belum punya akun?</h3>
                    <p class="text-xs text-gray-500 mb-5 leading-relaxed">
                        Daftar gratis dalam 1 menit. Setelah mendaftar, Anda langsung bisa mengirim surat dan memantau statusnya.
                    </p>
                    <a href="{{ route('register', ['role' => 'user']) }}"
                       class="btn-primary w-full py-2.5 justify-center shadow-md shadow-primary-100">
                        <i class="fas fa-user-plus text-xs"></i> Daftar Sekarang
                    </a>
                </div>

                {{-- Sudah Punya Akun --}}
                <div class="bg-white border border-gray-200 rounded-2xl p-7 flex flex-col items-center text-center">
                    <div class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mb-4">
                        <i class="fas fa-sign-in-alt text-slate-600 text-xl"></i>
                    </div>
                    <h3 class="text-base font-bold text-gray-900 mb-2">Sudah punya akun?</h3>
                    <p class="text-xs text-gray-500 mb-5 leading-relaxed">
                        Masuk ke akun Anda untuk mulai mengirim surat dan melihat riwayat pengiriman.
                    </p>
                    <a href="{{ route('login', ['role' => 'user']) }}"
                       class="inline-flex items-center justify-center gap-2 w-full py-2.5 text-sm font-medium text-gray-700 border border-gray-200 rounded-xl hover:bg-gray-50 transition-all">
                        <i class="fas fa-sign-in-alt text-xs"></i> Masuk ke Akun
                    </a>
                </div>
            </div>

            {{-- Info alur --}}
            <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-6 text-xs text-gray-400">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0">1</span>
                    Daftar akun
                </div>
                <i class="fas fa-arrow-right text-gray-300 hidden sm:block"></i>
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0">2</span>
                    Masuk ke dashboard
                </div>
                <i class="fas fa-arrow-right text-gray-300 hidden sm:block"></i>
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center font-bold text-xs flex-shrink-0">3</span>
                    Kirim surat & pantau status
                </div>
            </div>
        @endauth
    </div>
</section>

{{-- ===== FOOTER ===== --}}
<footer class="bg-primary-950 text-primary-300 py-10 px-6">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center">
                <img src="{{ asset('images/logo.binamarga.jpeg') }}"
                alt="Logo Bina Marga"
                class="w-9 h-9 object-cover rounded-lg">
            </div>
            <div>
                <p class="text-sm font-semibold text-white">Bidang Bina Marga</p>
                <p class="text-xs text-primary-400">Sistem Agenda Surat Digital</p>
            </div>
        </div>
        <p class="text-xs text-primary-500">© {{ date('Y') }} Bidang Bina Marga. Hak cipta dilindungi.</p>
    </div>
</footer>

{{-- ===== MODAL SUKSES ===== --}}
{{-- Dihapus: form kirim surat dipindah ke dashboard user --}}

<script>
// Toggle login dropdown
function toggleLoginMenu() {
    const menu = document.getElementById('loginMenu');
    menu.classList.toggle('hidden');
}
// Tutup menu saat klik di luar
document.addEventListener('click', function(e) {
    const wrapper = document.getElementById('loginDropdownWrapper');
    if (wrapper && !wrapper.contains(e.target)) {
        document.getElementById('loginMenu')?.classList.add('hidden');
    }
});
</script>
</body>
</html>
