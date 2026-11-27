@extends('layouts.admin')
@section('title', 'Edit Surat Keluar')
@section('page-title', 'Edit Surat Keluar')
@section('page-subtitle', 'Perbarui data surat keluar')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <a href="{{ route('admin.surat-keluar.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-2">
                <i class="fas fa-arrow-left text-xs"></i> Kembali ke daftar
            </a>
        </div>
        <form method="POST" action="{{ route('admin.surat-keluar.update', $suratKeluar) }}" enctype="multipart/form-data" class="px-6 py-6 space-y-5">
            @csrf @method('PUT')

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                @foreach($errors->all() as $e)<p class="text-sm text-red-700">• {{ $e }}</p>@endforeach
            </div>
            @endif

            {{-- Nomor surat otomatis — ditampilkan saja --}}
            <div class="flex items-center gap-3 bg-gray-50 border border-gray-200 rounded-xl px-4 py-3">
                <i class="fas fa-hashtag text-green-500 flex-shrink-0"></i>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide font-medium">Nomor Surat (Otomatis)</p>
                    <p class="text-sm font-mono font-bold text-green-700 mt-0.5">
                        {{ $suratKeluar->no_surat_auto ?? '—' }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">No. Berkas</label>
                    <input type="text" name="no_berkas" value="{{ old('no_berkas', $suratKeluar->no_berkas) }}"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">No. Surat (Manual)</label>
                    <input type="text" name="no_surat" value="{{ old('no_surat', $suratKeluar->no_surat) }}"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400"
                        placeholder="Opsional">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Alamat Penerima <span class="text-red-500">*</span></label>
                <textarea name="alamat_penerima" rows="2"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 resize-none">{{ old('alamat_penerima', $suratKeluar->alamat_penerima) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Email Penerima</label>
                <input type="email" name="email_penerima" value="{{ old('email_penerima', $suratKeluar->email_penerima) }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 @error('email_penerima') border-red-400 @enderror"
                    placeholder="email@contoh.com">
                @error('email_penerima')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-400 mt-1">Agar surat tampil di dashboard pengguna, isi dengan email akun atau email pada surat masuk.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Tanggal Surat <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat', $suratKeluar->tanggal_surat?->format('Y-m-d')) }}"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Bulan</label>
                    <select name="bulan" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
                        <option value="">— Pilih Bulan —</option>
                        @foreach(['JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'] as $b)
                        <option value="{{ $b }}" {{ old('bulan', $suratKeluar->bulan) === $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Perihal <span class="text-red-500">*</span></label>
                <input type="text" name="perihal" value="{{ old('perihal', $suratKeluar->perihal) }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">No. Petunjuk</label>
                <input type="text" name="no_petunjuk" value="{{ old('no_petunjuk', $suratKeluar->no_petunjuk) }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
            </div>

            @if($suratKeluar->file_path)
            <div class="bg-gray-50 rounded-xl p-3 flex items-center gap-3">
                <i class="fab fa-google-drive text-blue-400"></i>
                <p class="text-xs text-gray-600 flex-1">File saat ini:
                    <a href="{{ route('admin.surat-keluar.file.view', $suratKeluar) }}"
                       target="_blank" class="font-medium text-primary-600 hover:underline">
                        Lihat
                    </a>
                    &nbsp;|&nbsp;
                    <a href="{{ route('admin.surat-keluar.file.download', $suratKeluar) }}"
                       class="font-medium text-green-600 hover:underline">
                        Download
                    </a>
                </p>
                @if($suratKeluar->gdrive_file_id)
                <span class="text-xs text-blue-500 bg-blue-50 px-2 py-0.5 rounded-full flex-shrink-0">
                    <i class="fab fa-google-drive text-xs mr-0.5"></i>Drive
                </span>
                @endif
            </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                    {{ $suratKeluar->file_path ? 'Ganti File (opsional)' : 'Lampiran File' }}
                </label>
                <input type="file" name="file_surat" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                    class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.surat-keluar.index') }}"
                   class="flex-1 text-center px-4 py-2.5 text-sm font-medium text-gray-700 border border-gray-200 rounded-xl hover:bg-gray-50 transition-all">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 text-sm font-medium text-white bg-primary-600 rounded-xl hover:bg-primary-700 transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-save text-xs"></i> Perbarui Surat
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
