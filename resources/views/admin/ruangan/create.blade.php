@extends('layouts.admin')
@section('title', 'Tambah Ruangan')
@section('page-title', 'Tambah Ruangan')
@section('page-subtitle', 'Tambahkan ruangan atau unit baru')

@section('content')
<div class="max-w-xl">
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100">
            <a href="{{ route('admin.ruangan.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-2">
                <i class="fas fa-arrow-left text-xs"></i> Kembali ke daftar
            </a>
        </div>

        <form method="POST" action="{{ route('admin.ruangan.store') }}" class="px-6 py-6 space-y-5">
            @csrf

            @if($errors->any())
            <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                @foreach($errors->all() as $e)<p class="text-sm text-red-700">• {{ $e }}</p>@endforeach
            </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">
                    Nama Ruangan / Unit <span class="text-red-500">*</span>
                </label>
                <input type="text" name="nama_ruangan" value="{{ old('nama_ruangan') }}" required
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 @error('nama_ruangan') border-red-400 @enderror"
                    placeholder="contoh: Bidang Perencanaan">
                @error('nama_ruangan')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Kode Ruangan</label>
                <input type="text" name="kode_ruangan" value="{{ old('kode_ruangan') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400"
                    placeholder="contoh: BID-01">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-1.5">Nama Perwakilan</label>
                <input type="text" name="nama_perwakilan" value="{{ old('nama_perwakilan') }}"
                    class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400"
                    placeholder="Nama penanggung jawab / perwakilan ruangan">
            </div>

            <div class="flex items-center gap-3">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="aktif" value="1" {{ old('aktif', 1) ? 'checked' : '' }}
                        class="sr-only peer">
                    <div class="w-10 h-5 bg-gray-200 peer-focus:ring-2 peer-focus:ring-primary-400 rounded-full peer peer-checked:bg-primary-600 transition-all
                                after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-5"></div>
                </label>
                <span class="text-sm font-medium text-gray-700">Ruangan Aktif (tampil di formulir pengiriman surat)</span>
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.ruangan.index') }}"
                    class="flex-1 text-center px-4 py-2.5 text-sm font-medium text-gray-700 border border-gray-200 rounded-xl hover:bg-gray-50 transition-all">
                    Batal
                </a>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 text-sm font-medium text-white bg-primary-600 rounded-xl hover:bg-primary-700 transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-save text-xs"></i> Simpan Ruangan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
