@extends('layouts.admin')
@section('title', 'Surat Keluar')
@section('page-title', 'Agenda Surat Keluar')
@section('page-subtitle', 'Kelola seluruh surat keluar instansi')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        <form method="GET" class="flex gap-2 flex-1 max-w-md">
            <div class="relative flex-1">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"><i class="fas fa-search"></i></span>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full pl-8 pr-4 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400"
                    placeholder="Cari perihal, penerima...">
            </div>
            <select name="bulan" class="px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
                <option value="">Semua Bulan</option>
                @foreach(['JANUARI','FEBRUARI','MARET','APRIL','MEI','JUNI','JULI','AGUSTUS','SEPTEMBER','OKTOBER','NOVEMBER','DESEMBER'] as $b)
                <option value="{{ $b }}" {{ request('bulan') === $b ? 'selected' : '' }}>{{ $b }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-3 py-2 bg-primary-600 text-white text-sm rounded-xl hover:bg-primary-700 transition-all">
                <i class="fas fa-search"></i>
            </button>
        </form>
        <div class="flex items-center gap-2 flex-shrink-0">
            {{-- Ekspor --}}
            <a href="{{ route('admin.surat-keluar.export.excel', request()->query()) }}"
               class="flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-green-700 border border-green-200 rounded-xl hover:bg-green-50 transition-all">
                <i class="fas fa-file-excel text-green-600"></i> Excel
            </a>
            <a href="{{ route('admin.surat-keluar.export.pdf', request()->query()) }}"
               class="flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-red-700 border border-red-200 rounded-xl hover:bg-red-50 transition-all">
                <i class="fas fa-file-pdf text-red-500"></i> PDF
            </a>
            <a href="{{ route('admin.surat-keluar.create') }}"
               class="flex items-center gap-2 bg-primary-600 text-white text-sm font-medium px-4 py-2 rounded-xl hover:bg-primary-700 transition-all">
                <i class="fas fa-plus text-xs"></i> Tambah Surat
            </a>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">No. Urut</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">No. Berkas</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">No. Surat</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Alamat Penerima</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tgl. Surat</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Perihal</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Bulan</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($suratKeluar as $surat)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 text-gray-500 text-xs font-mono">{{ $suratKeluar->firstItem() + $loop->index }}</td>
                    <td class="px-4 py-3 text-gray-600 text-xs">{{ $surat->no_berkas ?: '-' }}</td>
                    <td class="px-4 py-3 text-green-700 text-xs font-mono font-semibold">
                        {{ $surat->no_surat_auto ?: ($surat->no_surat ?: '-') }}
                    </td>
                    <td class="px-4 py-3"><p class="text-gray-800 font-medium truncate max-w-[150px]">{{ $surat->alamat_penerima }}</p></td>
                    <td class="px-4 py-3 text-gray-600 text-xs whitespace-nowrap">{{ $surat->tanggal_surat?->format('d/m/Y') }}</td>
                    <td class="px-4 py-3"><p class="text-gray-800 truncate max-w-[180px]">{{ $surat->perihal }}</p></td>
                    <td class="px-4 py-3">
                        @if($surat->bulan)
                        <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700 font-medium">{{ $surat->bulan }}</span>
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('admin.surat-keluar.show', $surat) }}"
                               class="p-1.5 text-gray-600 hover:bg-gray-100 rounded-lg transition-all" title="Detail">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            <a href="{{ route('admin.surat-keluar.edit', $surat) }}"
                               class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Edit">
                                <i class="fas fa-pencil text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.surat-keluar.destroy', $surat) }}"
                                onsubmit="return confirm('Hapus surat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center text-gray-400">
                        <i class="fas fa-paper-plane text-3xl text-gray-200 mb-3 block"></i>
                        <p class="text-sm">Belum ada data surat keluar</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($suratKeluar->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $suratKeluar->links() }}
    </div>
    @endif
</div>
@endsection
