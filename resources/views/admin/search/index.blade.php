@extends('layouts.admin')
@section('title', 'Pencarian')
@section('page-title', 'Pencarian Surat')
@section('page-subtitle', 'Cari surat masuk dan keluar dengan filter lengkap')

@section('content')

{{-- ===== Form Pencarian ===== --}}
<div class="bg-white rounded-2xl border border-gray-100 p-5 mb-5">
    <form method="GET" action="{{ route('admin.search') }}" class="space-y-4">

        {{-- Baris 1: keyword + jenis --}}
        <div class="flex gap-3 flex-wrap">
            <div class="relative flex-1 min-w-56">
                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"><i class="fas fa-search"></i></span>
                <input type="text" name="q" value="{{ $keyword }}"
                    class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400"
                    placeholder="Kata kunci: perihal, pengirim/penerima, nomor surat..." autofocus>
            </div>
            <select name="jenis" class="px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 bg-white">
                <option value="semua"  {{ $jenis === 'semua'  ? 'selected' : '' }}>Semua Jenis</option>
                <option value="masuk"  {{ $jenis === 'masuk'  ? 'selected' : '' }}>Surat Masuk</option>
                <option value="keluar" {{ $jenis === 'keluar' ? 'selected' : '' }}>Surat Keluar</option>
            </select>
        </div>

        {{-- Baris 2: filter tambahan --}}
        <div class="flex gap-3 flex-wrap items-end">
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Tahun</label>
                <input type="number" name="tahun" value="{{ $tahun }}" placeholder="2026"
                    class="w-28 px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Dari Tanggal</label>
                <input type="date" name="date_from" value="{{ $dateFrom }}"
                    class="px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="date_to" value="{{ $dateTo }}"
                    class="px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
            </div>
            @if($jenis !== 'keluar')
            <div>
                <label class="block text-xs font-medium text-gray-500 mb-1">Status Disposisi</label>
                <select name="status" class="px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 bg-white">
                    <option value="">Semua Status</option>
                    <option value="belum"    {{ $status === 'belum'    ? 'selected' : '' }}>Belum Diproses</option>
                    <option value="Pending"  {{ $status === 'Pending'  ? 'selected' : '' }}>Pending</option>
                    <option value="Diproses" {{ $status === 'Diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="Selesai"  {{ $status === 'Selesai'  ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            @endif
            <div class="flex gap-2">
                <button type="submit"
                    class="flex items-center gap-2 px-5 py-2.5 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-700 transition-all">
                    <i class="fas fa-search text-xs"></i> Cari
                </button>
                @if($keyword || $tahun || $dateFrom || $dateTo || $status)
                <a href="{{ route('admin.search') }}"
                   class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50 transition-all">
                    <i class="fas fa-times text-xs"></i> Reset
                </a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- ===== Hasil ===== --}}
@if(request()->hasAny(['q','tahun','date_from','date_to','status']))

    {{-- Summary --}}
    <div class="flex items-center justify-between mb-4">
        <p class="text-sm text-gray-600">
            Ditemukan <strong class="text-gray-900">{{ $totalHasil }}</strong> hasil
            @if($keyword) untuk "<em>{{ $keyword }}</em>" @endif
        </p>
        @if($totalHasil > 0)
        <div class="flex gap-2 text-xs">
            @if($suratMasuk->count() > 0)
            <span class="px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full font-medium">
                {{ $suratMasuk->count() }} Surat Masuk
            </span>
            @endif
            @if($suratKeluar->count() > 0)
            <span class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full font-medium">
                {{ $suratKeluar->count() }} Surat Keluar
            </span>
            @endif
        </div>
        @endif
    </div>

    {{-- ── Hasil Surat Masuk ── --}}
    @if($suratMasuk->count() > 0)
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden mb-5">
        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center gap-2">
            <div class="w-7 h-7 bg-blue-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-inbox text-blue-600 text-xs"></i>
            </div>
            <h3 class="text-sm font-semibold text-gray-800">Surat Masuk</h3>
            <span class="ml-auto text-xs text-blue-600 bg-blue-50 px-2 py-0.5 rounded-full">{{ $suratMasuk->count() }} hasil</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">No. Surat</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Pengirim</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Perihal</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tgl. Surat</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($suratMasuk as $surat)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-primary-700 text-xs font-mono font-semibold">
                            {{ $surat->no_surat_auto ?: '-' }}
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-gray-800 font-medium text-xs truncate max-w-[140px]">{{ $surat->alamat_pengirim }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-gray-700 truncate max-w-[200px] text-xs">{{ $surat->perihal }}</p>
                            @if($surat->ruangan)
                            <p class="text-xs text-sky-600 mt-0.5"><i class="fas fa-door-open text-xs mr-0.5"></i>{{ $surat->ruangan->nama_ruangan }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">{{ $surat->tanggal_surat?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            @if($surat->disposisi)
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                    {{ $surat->disposisi->status === 'Selesai' ? 'bg-green-100 text-green-700' : ($surat->disposisi->status === 'Diproses' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700') }}">
                                    {{ $surat->disposisi->status }}
                                </span>
                            @else
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">Belum Diproses</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.surat-masuk.show', $surat) }}"
                               class="text-xs text-primary-600 hover:text-primary-800 font-medium">
                                <i class="fas fa-eye text-xs mr-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ── Hasil Surat Keluar ── --}}
    @if($suratKeluar->count() > 0)
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden mb-5">
        <div class="px-5 py-3.5 border-b border-gray-100 flex items-center gap-2">
            <div class="w-7 h-7 bg-green-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-paper-plane text-green-600 text-xs"></i>
            </div>
            <h3 class="text-sm font-semibold text-gray-800">Surat Keluar</h3>
            <span class="ml-auto text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full">{{ $suratKeluar->count() }} hasil</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-50 text-left">
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">No. Surat</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Penerima</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Perihal</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tgl. Surat</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Bulan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($suratKeluar as $surat)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-green-700 text-xs font-mono font-semibold">
                            {{ $surat->no_surat_auto ?: ($surat->no_surat ?: '-') }}
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-gray-800 font-medium text-xs truncate max-w-[140px]">{{ $surat->alamat_penerima }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p class="text-gray-700 truncate max-w-[200px] text-xs">{{ $surat->perihal }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-500 text-xs whitespace-nowrap">{{ $surat->tanggal_surat?->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            @if($surat->bulan)
                            <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">{{ $surat->bulan }}</span>
                            @else
                            <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.surat-keluar.show', $surat) }}"
                               class="text-xs text-green-600 hover:text-green-800 font-medium">
                                <i class="fas fa-eye text-xs mr-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- Tidak ada hasil --}}
    @if($totalHasil === 0)
    <div class="bg-white rounded-2xl border border-gray-100 py-16 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-search text-gray-300 text-2xl"></i>
        </div>
        <p class="text-sm font-medium text-gray-600">Tidak ada hasil ditemukan</p>
        <p class="text-xs text-gray-400 mt-1">Coba ubah kata kunci atau filter pencarian Anda.</p>
    </div>
    @endif

@else
    {{-- Halaman pencarian kosong (belum ada query) --}}
    <div class="bg-white rounded-2xl border border-gray-100 py-20 text-center">
        <div class="w-20 h-20 bg-primary-50 rounded-full flex items-center justify-center mx-auto mb-5">
            <i class="fas fa-search text-primary-400 text-3xl"></i>
        </div>
        <h3 class="text-base font-semibold text-gray-700 mb-2">Siap untuk Mencari</h3>
        <p class="text-sm text-gray-400 max-w-sm mx-auto">
            Masukkan kata kunci di atas untuk mencari surat masuk dan keluar.
            Gunakan filter tambahan untuk hasil yang lebih spesifik.
        </p>
    </div>
@endif

@endsection
