@extends('layouts.user')
@section('title', 'Dashboard Saya')

@section('content')
{{-- Selamat Datang --}}
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-xl font-bold text-gray-900">Selamat datang, {{ auth()->user()->name }} 👋</h1>
        <p class="text-sm text-gray-500 mt-1">Berikut adalah riwayat dan status surat yang Anda kirimkan.</p>
    </div>
    <button type="button" onclick="bukaFormSurat()"
        class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white text-sm rounded-xl hover:bg-primary-700">
        <i class="fas fa-paper-plane"></i> Kirim Surat Sekarang
    </button>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['label'=>'Total Surat','value'=>$stats['total'],'icon'=>'fa-envelope','color'=>'bg-blue-50 text-blue-600'],
        ['label'=>'Pending','value'=>$stats['pending'],'icon'=>'fa-clock','color'=>'bg-orange-50 text-orange-600'],
        ['label'=>'Diproses','value'=>$stats['diproses'],'icon'=>'fa-spinner','color'=>'bg-sky-50 text-sky-600'],
        ['label'=>'Selesai','value'=>$stats['selesai'],'icon'=>'fa-check-circle','color'=>'bg-green-50 text-green-600'],
    ] as $s)
    <div class="bg-white rounded-2xl border border-gray-100 p-5 flex items-center gap-4">
        <div class="w-10 h-10 {{ $s['color'] }} rounded-xl flex items-center justify-center flex-shrink-0">
            <i class="fas {{ $s['icon'] }} text-sm"></i>
        </div>
        <div>
            <p class="text-2xl font-bold text-gray-900">{{ $s['value'] }}</p>
            <p class="text-xs text-gray-500">{{ $s['label'] }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Surat Balasan --}}
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden mb-6">
    <div class="px-5 py-4 border-b border-gray-100">
        <h2 class="text-sm font-semibold text-gray-800">Surat Balasan untuk Anda</h2>
        <p class="text-xs text-gray-500 mt-1">Surat keluar yang dikirim ke email akun atau email surat masuk Anda.</p>
    </div>
    @forelse($suratBalasan as $balasan)
    <div class="px-5 py-4 border-b border-gray-50 last:border-0">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-3 min-w-0">
                <div class="w-9 h-9 bg-green-50 text-green-600 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-reply text-sm"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-800">{{ $balasan->perihal }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        No. Surat: {{ $balasan->no_surat ?: '-' }} &nbsp;·&nbsp;
                        {{ $balasan->tanggal_surat?->format('d M Y') }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Kepada: {{ $balasan->alamat_penerima }}</p>
                </div>
            </div>
            @if($balasan->file_path)
            <a href="{{ route('user.surat-balasan.download', $balasan) }}"
                class="flex-shrink-0 text-xs font-medium text-primary-600 hover:text-primary-800">
                <i class="fas fa-file-download mr-1"></i> Download surat
            </a>
            @endif
        </div>
    </div>
    @empty
    <div class="px-5 py-8 text-center">
        <i class="fas fa-envelope-open-text text-2xl text-gray-300 mb-2"></i>
        <p class="text-sm text-gray-500">Belum ada surat balasan.</p>
    </div>
    @endforelse
</div>

{{-- Tabel Surat --}}
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between gap-3">
        <h2 class="text-sm font-semibold text-gray-800">Riwayat Surat Saya</h2>
        <form method="GET" class="flex gap-2">
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"><i class="fas fa-search"></i></span>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="pl-8 pr-4 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 w-48"
                    placeholder="Cari perihal...">
            </div>
            <button type="submit" class="px-3 py-2 bg-primary-600 text-white text-sm rounded-xl hover:bg-primary-700">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    @if($suratMasuk->count() > 0)
    <div class="divide-y divide-gray-50">
        @foreach($suratMasuk as $surat)
        <div class="px-5 py-4 hover:bg-gray-50 transition-colors">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="fas fa-envelope text-primary-500 text-sm"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-3 flex-wrap">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">{{ $surat->perihal }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                @if($surat->no_surat_auto)
                                    <span class="font-mono font-semibold text-primary-600">{{ $surat->no_surat_auto }}</span>
                                    &nbsp;·&nbsp;
                                @endif
                                {{ $surat->tanggal_surat?->format('d M Y') }}
                            </p>
                            @if($surat->ruangan)
                            <p class="text-xs text-sky-700 mt-0.5">
                                <i class="fas fa-door-open mr-1"></i> Tujuan: {{ $surat->ruangan->nama_ruangan }}
                            </p>
                            @endif
                        </div>
                        <div class="flex-shrink-0">
                            @if($surat->disposisi)
                                <span class="text-xs font-semibold px-3 py-1 rounded-full
                                    {{ $surat->disposisi->status === 'Selesai' ? 'bg-green-100 text-green-700' : ($surat->disposisi->status === 'Diproses' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700') }}">
                                    {{ $surat->disposisi->status }}
                                </span>
                            @else
                                <span class="text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-500">
                                    Menunggu Proses
                                </span>
                            @endif
                        </div>
                    </div>

                    @if($surat->disposisi)
                    <div class="mt-3 bg-slate-50 rounded-xl p-3 space-y-1.5">
                        @if($surat->disposisi->catatan_instruksi)
                        <div class="flex items-start gap-2">
                            <span class="text-xs text-gray-500 w-28 flex-shrink-0 mt-0.5">Catatan</span>
                            <span class="text-xs text-gray-600 italic">{{ $surat->disposisi->catatan_instruksi }}</span>
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($suratMasuk->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $suratMasuk->links() }}
    </div>
    @endif

    @else
    <div class="px-5 py-16 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-inbox text-gray-300 text-2xl"></i>
        </div>
        <p class="text-sm font-medium text-gray-600">Belum ada surat yang tercatat</p>
        <p class="text-xs text-gray-400 mt-1">Surat yang Anda kirim melalui halaman beranda akan muncul di sini.</p>
        <button type="button" onclick="bukaFormSurat()" class="inline-flex items-center gap-2 mt-4 text-sm text-primary-600 hover:text-primary-800 font-medium">
            <i class="fas fa-paper-plane text-xs"></i> Kirim Surat Sekarang
        </button>
    </div>
    @endif
</div>
@endsection

@push('modals')
<div id="modalFormSurat"
    class="{{ $errors->any() ? 'flex' : 'hidden' }} fixed inset-0 z-50 items-center justify-center bg-black/50 p-4"
    onclick="tutupFormSurat(event)" role="dialog" aria-modal="true" aria-labelledby="judulFormSurat">
    <div class="w-full max-w-2xl max-h-[90vh] overflow-y-auto rounded-2xl bg-white p-6 shadow-xl"
        onclick="event.stopPropagation()">
        <div class="mb-5 flex items-center justify-between">
            <h2 id="judulFormSurat" class="text-lg font-bold text-gray-900">Kirim Surat</h2>
            <button type="button" onclick="tutupFormSurat()" class="text-gray-500 hover:text-gray-800" aria-label="Tutup">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('user.surat-masuk.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            {{-- Info nomor otomatis --}}
            <div class="flex items-center gap-2.5 bg-blue-50 border border-blue-100 rounded-xl px-4 py-3">
                <i class="fas fa-info-circle text-blue-500 text-sm flex-shrink-0"></i>
                <p class="text-xs text-blue-700">
                    <strong>Nomor surat</strong> akan dibuat otomatis oleh sistem setelah surat dikirim.
                    Format: <code class="bg-blue-100 px-1 rounded">001/SM/XI/2026</code>
                </p>
            </div>

            <div>
                <label for="alamat_pengirim" class="mb-1 block text-sm font-medium">Alamat / Instansi Pengirim <span class="text-red-500">*</span></label>
                <textarea id="alamat_pengirim" name="alamat_pengirim" rows="2" required
                    class="w-full rounded-lg border border-gray-300 p-3 text-sm">{{ old('alamat_pengirim') }}</textarea>
                @error('alamat_pengirim') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email_pengirim" class="mb-1 block text-sm font-medium">Email Akun Pengirim</label>
                <input id="email_pengirim" type="email" value="{{ auth()->user()->email }}" readonly
                    class="w-full rounded-lg border border-gray-300 bg-gray-100 p-3 text-sm text-gray-600">
            </div>

            <div>
                <label for="tanggal_surat" class="mb-1 block text-sm font-medium">Tanggal Surat <span class="text-red-500">*</span></label>
                <input id="tanggal_surat" type="date" name="tanggal_surat" required value="{{ old('tanggal_surat') }}"
                    class="w-full rounded-lg border border-gray-300 p-3 text-sm">
                @error('tanggal_surat') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="perihal" class="mb-1 block text-sm font-medium">Perihal Surat <span class="text-red-500">*</span></label>
                <input id="perihal" type="text" name="perihal" required value="{{ old('perihal') }}"
                    class="w-full rounded-lg border border-gray-300 p-3 text-sm">
                @error('perihal') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Pilihan Ruangan Tujuan --}}
            <div>
                <label for="ruangan_id" class="mb-1 block text-sm font-medium">
                    Tujuan Ruangan / Unit
                    <span class="ml-1 text-xs text-gray-400 font-normal">(opsional)</span>
                </label>
                <select id="ruangan_id" name="ruangan_id"
                    class="w-full rounded-lg border border-gray-300 p-3 text-sm bg-white">
                    <option value="">— Surat Umum / Tanpa Ruangan Spesifik —</option>
                    @foreach($ruangan as $r)
                        <option value="{{ $r->id }}" {{ old('ruangan_id') == $r->id ? 'selected' : '' }}>
                            {{ $r->nama_ruangan }}{{ $r->kode_ruangan ? ' (' . $r->kode_ruangan . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-400">
                    Pilih ruangan / unit tujuan surat ini.
                </p>
                @error('ruangan_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="no_petunjuk" class="mb-1 block text-sm font-medium">No. Petunjuk</label>
                    <input id="no_petunjuk" type="text" name="no_petunjuk" value="{{ old('no_petunjuk') }}"
                        class="w-full rounded-lg border border-gray-300 p-3 text-sm">
                    @error('no_petunjuk') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="no_paket" class="mb-1 block text-sm font-medium">No. Paket</label>
                    <input id="no_paket" type="text" name="no_paket" value="{{ old('no_paket') }}"
                        class="w-full rounded-lg border border-gray-300 p-3 text-sm">
                    @error('no_paket') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="file_surat" class="mb-1 block text-sm font-medium">Lampiran (opsional, maksimal 10 MB)</label>
                <input id="file_surat" type="file" name="file_surat" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                    class="w-full rounded-lg border border-gray-300 p-3 text-sm">
                @error('file_surat') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="w-full rounded-xl bg-primary-600 px-4 py-3 text-sm font-semibold text-white hover:bg-primary-700">
                <i class="fas fa-paper-plane mr-2"></i>Kirim Surat
            </button>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
    function bukaFormSurat() {
        const modal = document.getElementById('modalFormSurat');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupFormSurat(event) {
        const modal = document.getElementById('modalFormSurat');
        if (event && event.target !== modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') tutupFormSurat();
    });
</script>
@endpush
