<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sistem Agenda Surat — Dinas Bina Marga</title>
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
                <p class="text-sm font-semibold text-gray-900 leading-tight">Dinas Bina Marga</p>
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
                
                <div class="relative" id="loginDropdownWrapper">
                    <button onclick="toggleLoginMenu()" class="btn-primary">
                        <i class="fas fa-user text-xs"></i> Masuk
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
                    Platform pengelolaan agenda surat masuk, surat keluar, dan disposisi Dinas Bina Marga yang terintegrasi, mudah digunakan, dan dapat diakses kapan saja.
                </p>

                <div class="flex flex-wrap gap-4 mb-10">
                    <a href="#form-surat" class="btn-primary py-3 px-7 shadow-lg shadow-primary-200">
                        <i class="fas fa-paper-plane text-xs"></i> Kirim Surat Sekarang
                    </a>
                    <a href="#fitur" class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-gray-900 px-4 py-3 rounded-xl border border-gray-200 hover:border-gray-300 transition-all">
                        Pelajari Fitur <i class="fas fa-arrow-down text-xs"></i>
                    </a>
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

{{-- ===== FORM KIRIM SURAT ===== --}}
<section id="form-surat" class="py-20 px-6 bg-white">
    <div class="max-w-2xl mx-auto">
        <div class="text-center mb-10">
            <p class="text-xs text-primary-600 font-semibold uppercase tracking-widest mb-3">Layanan Publik</p>
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Kirim Surat ke Kami</h2>
            <p class="text-gray-500 text-sm leading-relaxed">Isi formulir di bawah untuk mengirimkan surat secara resmi. Konfirmasi akan dikirim ke email Anda.</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm p-8">
            <form id="formSurat" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="space-y-5">
                    {{-- Alamat Pengirim --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wide">
                            Alamat / Instansi Pengirim <span class="text-red-500">*</span>
                        </label>
                        <textarea name="alamat_pengirim" rows="2" class="form-input resize-none"
                            placeholder="Nama instansi atau perorangan beserta alamat lengkap"></textarea>
                        <p class="error-msg hidden text-xs text-red-500 mt-1"></p>
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wide">
                            Email Pengirim <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email_pengirim" class="form-input"
                            placeholder="instansi@gmail.com">
                        <p class="error-msg hidden text-xs text-red-500 mt-1"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        {{-- Tanggal Surat --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wide">
                                Tanggal Surat <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="tanggal_surat" class="form-input">
                            <p class="error-msg hidden text-xs text-red-500 mt-1"></p>
                        </div>

                        {{-- Nomor Surat --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wide">
                                Nomor Surat
                            </label>
                            <input type="text" name="no_surat" class="form-input"
                                placeholder="Contoh: 001/A/2024">
                        </div>
                    </div>

                    {{-- Perihal --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wide">
                            Perihal Surat <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="perihal" class="form-input"
                            placeholder="Isi singkat / subjek surat">
                        <p class="error-msg hidden text-xs text-red-500 mt-1"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        {{-- No Petunjuk --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wide">
                                No. Petunjuk <span class="text-gray-400 font-normal normal-case">(opsional)</span>
                            </label>
                            <input type="text" name="no_petunjuk" class="form-input" placeholder="Kode klasifikasi">
                        </div>

                        {{-- No Paket --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wide">
                                No. Paket <span class="text-gray-400 font-normal normal-case">(opsional)</span>
                            </label>
                            <input type="text" name="no_paket" class="form-input" placeholder="Nomor paket">
                        </div>
                    </div>

                    {{-- Upload File --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5 uppercase tracking-wide">
                            Lampiran Dokumen <span class="text-gray-400 font-normal normal-case">(opsional, maks. 10MB)</span>
                        </label>
                        <div class="relative">
                            <input type="file" name="file_surat" id="file_surat"
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                            <div id="file-label" class="border-2 border-dashed border-gray-200 rounded-xl p-5 text-center hover:border-primary-300 hover:bg-primary-50 transition-all">
                                <i class="fas fa-cloud-upload-alt text-gray-300 text-2xl mb-2"></i>
                                <p class="text-sm text-gray-500">Klik atau seret file ke sini</p>
                                <p class="text-xs text-gray-400 mt-1">PDF, DOC, DOCX, JPG, PNG</p>
                            </div>
                        </div>
                        <p class="error-msg hidden text-xs text-red-500 mt-1"></p>
                    </div>

                    {{-- Submit --}}
                    <button type="submit" id="btnSubmit" class="btn-primary w-full py-3 text-base shadow-lg shadow-primary-200">
                        <i class="fas fa-paper-plane"></i>
                        <span id="btnText">Kirim Surat</span>
                    </button>
                </div>
            </form>
        </div>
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
                <p class="text-sm font-semibold text-white">Dinas Bina Marga</p>
                <p class="text-xs text-primary-400">Sistem Agenda Surat Digital</p>
            </div>
        </div>
        <p class="text-xs text-primary-500">© {{ date('Y') }} Dinas Bina Marga. Hak cipta dilindungi.</p>
    </div>
</footer>

{{-- ===== MODAL SUKSES ===== --}}
<div id="modalSukses" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="tutupModal()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl max-w-sm w-full p-8 text-center transform transition-all">
        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-5">
            <i class="fas fa-check text-green-500 text-2xl"></i>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Surat Berhasil Dikirim!</h3>
        <p id="modalPesan" class="text-sm text-gray-500 mb-2">Surat Anda telah kami terima.</p>
        <div class="bg-gray-50 rounded-xl px-4 py-3 mb-6">
            <p class="text-xs text-gray-500 mb-1">Nomor Agenda Surat</p>
            <p id="modalNoUrut" class="text-2xl font-bold text-primary-600"></p>
        </div>
        <button onclick="tutupModal()" class="btn-primary w-full py-3">
            <i class="fas fa-check-circle"></i> Tutup
        </button>
    </div>
</div>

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

// Preview nama file
document.getElementById('file_surat')?.addEventListener('change', function() {
    const label = document.getElementById('file-label');
    if (this.files[0]) {
        label.innerHTML = `
            <i class="fas fa-file-alt text-primary-400 text-2xl mb-2"></i>
            <p class="text-sm text-gray-700 font-medium">${this.files[0].name}</p>
            <p class="text-xs text-gray-400 mt-1">${(this.files[0].size / 1024 / 1024).toFixed(2)} MB</p>
        `;
    }
});

// Submit form
document.getElementById('formSurat').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('btnSubmit');
    const btnText = document.getElementById('btnText');
    btn.disabled = true;
    btnText.textContent = 'Mengirim...';

    // Clear errors
    document.querySelectorAll('.error-msg').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.form-input').forEach(el => el.classList.remove('border-red-400'));

    const formData = new FormData(this);

    try {
        const res = await fetch('{{ route("surat.kirim") }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: formData
        });

        const data = await res.json();

        if (data.success) {
            document.getElementById('modalPesan').textContent = data.message;
            document.getElementById('modalNoUrut').textContent = '#' + data.no_urut;
            document.getElementById('modalSukses').classList.remove('hidden');
            document.getElementById('modalSukses').classList.add('flex');
            this.reset();
            document.getElementById('file-label').innerHTML = `
                <i class="fas fa-cloud-upload-alt text-gray-300 text-2xl mb-2"></i>
                <p class="text-sm text-gray-500">Klik atau seret file ke sini</p>
                <p class="text-xs text-gray-400 mt-1">PDF, DOC, DOCX, JPG, PNG</p>
            `;
        } else if (data.errors) {
            // Tampilkan errors validasi
            for (const [field, messages] of Object.entries(data.errors)) {
                const input = document.querySelector(`[name="${field}"]`);
                if (input) {
                    input.classList.add('border-red-400');
                    const errEl = input.closest('div').querySelector('.error-msg');
                    if (errEl) {
                        errEl.textContent = messages[0];
                        errEl.classList.remove('hidden');
                    }
                }
            }
        }
    } catch (err) {
        alert('Terjadi kesalahan. Silakan coba lagi.');
    } finally {
        btn.disabled = false;
        btnText.textContent = 'Kirim Surat';
    }
});

function tutupModal() {
    document.getElementById('modalSukses').classList.add('hidden');
    document.getElementById('modalSukses').classList.remove('flex');
}
</script>
</body>
</html>
