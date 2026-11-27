@extends('layouts.admin')
@section('title', 'Tambah Surat Masuk')
@section('page-title', 'Tambah Surat Masuk')
@section('page-subtitle', 'Input data surat masuk baru')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <a href="{{ route('admin.surat-masuk.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-2">
                <i class="fas fa-arrow-left text-xs"></i> Kembali ke daftar
            </a>
        </div>

        <form method="POST" action="{{ route('admin.surat-masuk.store') }}" enctype="multipart/form-data" class="px-6 py-6 space-y-5">
            @csrf

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                @foreach($errors->all() as $e)
                <p class="text-sm text-red-700">• {{ $e }}</p>
                @endforeach
            </div>
            @endif

            {{-- Info nomor otomatis --}}
            <div class="flex items-center gap-2.5 bg-blue-50 border border-blue-100 rounded-xl px-4 py-3">
                <i class="fas fa-info-circle text-blue-500 flex-shrink-0"></i>
                <p class="text-xs text-blue-700">
                    <strong>Nomor surat</strong> dibuat otomatis oleh sistem saat disimpan.
                    Format: <code class="bg-blue-100 px-1 rounded font-mono">001/SM/XI/2026</code>
                </p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">No. Berkas</label>
                <input type="text" name="no_berkas" value="{{ old('no_berkas') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400"
                    placeholder="Nomor berkas arsip">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                    Alamat Pengirim <span class="text-red-500">*</span>
                </label>
                <textarea name="alamat_pengirim" rows="2"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 resize-none @error('alamat_pengirim') border-red-400 @enderror"
                    placeholder="Nama instansi / perorangan beserta alamat">{{ old('alamat_pengirim') }}</textarea>
                @error('alamat_pengirim')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Email Pengirim</label>
                <input type="email" name="email_pengirim" value="{{ old('email_pengirim') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400"
                    placeholder="email@instansi.go.id">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                    Tanggal Surat <span class="text-red-500">*</span>
                </label>
                <input type="date" name="tanggal_surat" value="{{ old('tanggal_surat') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 @error('tanggal_surat') border-red-400 @enderror">
                @error('tanggal_surat')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                    Perihal <span class="text-red-500">*</span>
                </label>
                <input type="text" name="perihal" value="{{ old('perihal') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 @error('perihal') border-red-400 @enderror"
                    placeholder="Isi singkat / subjek surat">
                @error('perihal')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">No. Petunjuk</label>
                    <input type="text" name="no_petunjuk" value="{{ old('no_petunjuk') }}"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400"
                        placeholder="Kode klasifikasi">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">No. Paket</label>
                    <input type="text" name="no_paket" value="{{ old('no_paket') }}"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400"
                        placeholder="Nomor paket">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                    Tujuan Ruangan / Unit
                    <span class="text-gray-400 font-normal normal-case ml-1">(opsional)</span>
                </label>
                <select name="ruangan_id"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 bg-white">
                    <option value="">— Surat Umum / Tanpa Ruangan Spesifik —</option>
                    @foreach($ruangan as $r)
                        <option value="{{ $r->id }}" {{ old('ruangan_id') == $r->id ? 'selected' : '' }}>
                            {{ $r->nama_ruangan }}{{ $r->kode_ruangan ? ' (' . $r->kode_ruangan . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-400 mt-1">Pilih ruangan / unit tujuan surat ini.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Lampiran File</label>
                <div class="relative">
                    <input type="file" name="file_surat" id="fileSurat" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <div id="fileLabel" class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center hover:border-primary-300 hover:bg-primary-50 transition-all">
                        <i class="fas fa-cloud-upload-alt text-gray-300 text-xl mb-1"></i>
                        <p class="text-sm text-gray-500">Klik untuk upload file</p>
                        <p class="text-xs text-gray-400 mt-0.5">PDF, DOC, JPG, PNG — maks. 10MB</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.surat-masuk.index') }}"
                   class="flex-1 text-center px-4 py-2.5 text-sm font-medium text-gray-700 border border-gray-200 rounded-xl hover:bg-gray-50 transition-all">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 text-sm font-medium text-white bg-primary-600 rounded-xl hover:bg-primary-700 transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-save text-xs"></i> Simpan Surat Masuk
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('fileSurat').addEventListener('change', function() {
    if (this.files[0]) {
        document.getElementById('fileLabel').innerHTML = `
            <i class="fas fa-file-alt text-primary-400 text-xl mb-1"></i>
            <p class="text-sm text-gray-700 font-medium">${this.files[0].name}</p>
            <p class="text-xs text-gray-400">${(this.files[0].size/1024/1024).toFixed(2)} MB</p>`;
    }
});
</script>
@endpush
