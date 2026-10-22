<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — Bina Marga</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        primary: { 50:'#f0f7ff',100:'#e0effe',500:'#0c8ee8',600:'#006ec6',700:'#0057a1',800:'#044985',900:'#0a3d6f',950:'#06264a' }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="font-sans bg-slate-50 antialiased min-h-screen flex items-center justify-center p-4 py-10">

<div class="w-full max-w-md">

    <div class="text-center mb-8">
        <a href="{{ route('login', ['role' => $role]) }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 transition-colors">
            <i class="fas fa-arrow-left text-xs"></i> Sudah punya akun? Masuk
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Header --}}
        <div class="bg-primary-950 px-8 py-7">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-primary-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-plus text-white text-sm"></i>
                </div>
                <div>
                    <p class="text-xs text-primary-300 uppercase tracking-widest font-medium">Pendaftaran Akun</p>
                    <p class="text-lg font-semibold text-white">{{ $role === 'admin' ? 'Administrator' : 'Pengguna' }}</p>
                </div>
            </div>

            {{-- Role Switcher --}}
            <div class="flex bg-primary-900 rounded-xl p-1 gap-1">
                <a href="{{ route('register', ['role' => 'admin']) }}"
                   class="flex-1 text-center text-xs font-medium py-2 rounded-lg transition-all {{ $role === 'admin' ? 'bg-white text-primary-800 shadow-sm' : 'text-primary-300 hover:text-white' }}">
                    <i class="fas fa-shield-halved mr-1.5"></i>Admin
                </a>
                <a href="{{ route('register', ['role' => 'user']) }}"
                   class="flex-1 text-center text-xs font-medium py-2 rounded-lg transition-all {{ $role === 'user' ? 'bg-white text-primary-800 shadow-sm' : 'text-primary-300 hover:text-white' }}">
                    <i class="fas fa-user mr-1.5"></i>Pengguna
                </a>
            </div>
        </div>

        {{-- Form --}}
        <div class="px-8 py-7">
            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <input type="hidden" name="role" value="{{ $role }}">

                @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3 mb-5 flex items-start gap-2.5">
                    <i class="fas fa-circle-exclamation text-red-500 mt-0.5 text-sm flex-shrink-0"></i>
                    <div>
                        @foreach($errors->all() as $error)
                        <p class="text-sm text-red-700">{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="space-y-5">
                    {{-- Nama --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition-all @error('name') border-red-400 @enderror"
                                placeholder="Masukkan nama lengkap" required autofocus>
                        </div>
                        @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                            Alamat Email <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition-all @error('email') border-red-400 @enderror"
                                placeholder="email@instansi.go.id" required>
                        </div>
                        @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password" id="passInput"
                                class="w-full pl-10 pr-11 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition-all @error('password') border-red-400 @enderror"
                                placeholder="Minimal 8 karakter" required>
                            <button type="button" onclick="togglePass('passInput','eyePass')"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-sm">
                                <i id="eyePass" class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password_confirmation" id="passConfInput"
                                class="w-full pl-10 pr-11 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition-all"
                                placeholder="Ulangi password" required>
                            <button type="button" onclick="togglePass('passConfInput','eyeConf')"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 text-sm">
                                <i id="eyeConf" class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    {{-- Info role --}}
                    <div class="bg-primary-50 border border-primary-100 rounded-xl px-4 py-3 flex items-start gap-2.5">
                        <i class="fas fa-info-circle text-primary-500 mt-0.5 text-sm flex-shrink-0"></i>
                        <p class="text-xs text-primary-700">
                            Anda mendaftar sebagai <strong>{{ $role === 'admin' ? 'Administrator' : 'Pengguna' }}</strong>.
                            {{ $role === 'admin' ? 'Akun admin memiliki akses penuh ke seluruh data sistem.' : 'Anda dapat melacak status surat yang pernah Anda kirimkan.' }}
                        </p>
                    </div>

                    <button type="submit"
                        class="w-full bg-primary-600 text-white text-sm font-semibold py-3 px-4 rounded-xl hover:bg-primary-700 transition-all duration-200 flex items-center justify-center gap-2 shadow-sm shadow-primary-200">
                        <i class="fas fa-user-plus text-xs"></i>
                        Buat Akun {{ $role === 'admin' ? 'Admin' : 'Pengguna' }}
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                <p class="text-sm text-gray-500">
                    Sudah punya akun?
                    <a href="{{ route('login', ['role' => $role]) }}"
                       class="text-primary-600 font-semibold hover:text-primary-800 transition-colors">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>

    <p class="text-center text-xs text-gray-400 mt-6">
        © {{ date('Y') }} Dinas Bina Marga — Sistem Agenda Surat
    </p>
</div>

<script>
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>
