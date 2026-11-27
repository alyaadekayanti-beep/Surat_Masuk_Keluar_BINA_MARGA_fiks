@extends('layouts.admin')
@section('title', 'Tambah Surat Keluar')
@section('page-title', 'Tambah Surat Keluar')
@section('page-subtitle', 'Input data surat keluar baru')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <a href="{{ route('admin.surat-keluar.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-2">
                <i class="fas fa-arrow-left text-xs"></i> Kembali ke daftar
            </a>
        </div>

        <form method="POST" action="{{ route('admin.surat-keluar.store') }}" enctype="multipart/form-data" class="px-6 py-6 space-y-5">
            @csrf

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                @foreach($errors->all() as $e)<p class="text-sm text-red-700">• {{ $e }}</p>@endforeach
            </div>
            @endif

            {{-- Info nomor otomatis --}}
            <div class="flex items-center gap-2.5 bg-green-50 border border-green-100 rounded-xl px-4 py-3">
                <i class="fas fa-info-circle text-green-500 flex-shrink-0"></i>
                <p class="text-xs text-green-700">
                    <strong>Nomor surat</strong> dibuat otomatis oleh sistem saat disimpan.
                    Format: <code class="bg-green-100 px-1 rounded font-mono">001/SK/XI/2026</code>
                </p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">No. Berkas</label>
                <input type="text" name="no_berkas" value="{{ old('no_berkas') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                    Alamat Penerima <span class="text-red-500">*</span>
                </label>
                <textarea name="alamat_penerima" rows="2"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 resize-none @error('alamat_penerima') border-red-400 @enderror"
                    placeholder="Nama instansi / pihak penerima">{{ old('alamat_penerima') }}</textarea>
                @error('alamat_penerima')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                    Email Penerima <span class="text-red-500">*</span>
                </label>
                <input type="email" name="email_penerima" value="{{ old('email_penerima') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 @error('email_penerima') border-red-400 @enderror"
                    placeholder="email@contoh.com">
                @error('email_penerima')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                <p class="text-xs text-gray-400 mt-1">Surat balasan akan tampil di dashboard pengguna dengan email ini.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                        Tanggal Surat <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat') }}"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 @error('tanggal_surat') border-red-400 @enderror">
                    @error('tanggal_surat')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Bulan</label>
                    <select name="bulan"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
                        <option value="">— Pilih Bulan —</option>
                        @foreach(['JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'] as $b)
                        <option value="{{ $b }}" {{ old('bulan') === $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                    Perihal <span class="text-red-500">*</span>
                </label>
                <input type="text" name="perihal" value="{{ old('perihal') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 @error('perihal') border-red-400 @enderror">
                @error('perihal')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">No. Petunjuk</label>
                <input type="text" name="no_petunjuk" value="{{ old('no_petunjuk') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Lampiran File</label>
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
                    <i class="fas fa-save text-xs"></i> Simpan Surat Keluar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
