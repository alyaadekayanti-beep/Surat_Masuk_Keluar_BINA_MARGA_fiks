@extends('layouts.admin')
@section('title', 'Detail Surat Keluar')
@section('page-title', 'Detail Surat Keluar')
@section('page-subtitle', 'Informasi lengkap surat keluar')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <a href="{{ route('admin.surat-keluar.index') }}"
               class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-2">
                <i class="fas fa-arrow-left text-xs"></i> Kembali
            </a>
            <a href="{{ route('admin.surat-keluar.edit', $suratKeluar) }}"
               class="flex items-center gap-2 text-sm font-medium text-primary-600 hover:text-primary-800 px-3 py-1.5 rounded-lg hover:bg-primary-50 transition-all">
                <i class="fas fa-pencil text-xs"></i> Edit
            </a>
        </div>

        <div class="px-6 py-6 space-y-4">

            {{-- Header perihal --}}
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-paper-plane text-green-500 text-lg"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">{{ $suratKeluar->perihal }}</p>
                    <div class="flex items-center gap-2 mt-1 flex-wrap">
                        <p class="text-sm text-gray-500">No. Agenda: <span class="font-mono font-medium">#{{ str_pad($suratKeluar->no_urut, 4, '0', STR_PAD_LEFT) }}</span></p>
                        @if($suratKeluar->no_surat_auto)
                        <span class="inline-flex items-center gap-1 bg-green-50 text-green-700 text-xs font-semibold px-2.5 py-0.5 rounded-full border border-green-100">
                            <i class="fas fa-hashtag text-xs"></i> {{ $suratKeluar->no_surat_auto }}
                        </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Data detail --}}
            @foreach([
                ['No. Berkas',      $suratKeluar->no_berkas ?: '-'],
                ['No. Surat',       $suratKeluar->no_surat ?: '-'],
                ['Alamat Penerima', $suratKeluar->alamat_penerima],
                ['Email Penerima',  $suratKeluar->email_penerima ?: '-'],
                ['Tanggal Surat',   $suratKeluar->tanggal_surat?->format('d F Y')],
                ['No. Petunjuk',    $suratKeluar->no_petunjuk ?: '-'],
                ['Bulan',           $suratKeluar->bulan ?: '-'],
            ] as [$label, $value])
            <div class="flex gap-4">
                <span class="text-xs text-gray-500 w-36 flex-shrink-0 mt-0.5">{{ $label }}</span>
                <span class="text-sm text-gray-800 font-medium">{{ $value }}</span>
            </div>
            @endforeach

            {{-- Lampiran file --}}
            @if($suratKeluar->file_path)
            <div class="flex gap-4">
                <span class="text-xs text-gray-500 w-36 flex-shrink-0 mt-0.5">Lampiran</span>
                <div class="space-y-2">
                    <div class="flex items-center gap-3 flex-wrap">
                        <a href="{{ $fileViewUrl }}" target="_blank"
                           class="inline-flex items-center gap-1.5 text-sm text-primary-600 hover:text-primary-800 font-medium">
                            <i class="fas fa-eye text-xs"></i> Lihat Surat
                        </a>
                        <span class="text-gray-300">|</span>
                        <a href="{{ $fileDownloadUrl }}"
                           class="inline-flex items-center gap-1.5 text-sm text-green-600 hover:text-green-800 font-medium">
                            <i class="fas fa-file-download text-xs"></i> Download Surat
                        </a>
                    </div>
                    @if($hasDrive)
                    <div class="inline-flex items-center gap-1.5 text-xs text-gray-400 bg-gray-50 px-2.5 py-1 rounded-lg">
                        <i class="fab fa-google-drive text-blue-400"></i>
                        Tersimpan di Google Drive — ARSIP SURAT/Surat Keluar
                    </div>
                    @else
                    <div class="inline-flex items-center gap-1.5 text-xs text-gray-400 bg-gray-50 px-2.5 py-1 rounded-lg">
                        <i class="fas fa-server text-gray-400"></i>
                        Tersimpan di server lokal
                    </div>
                    @endif
                </div>
            </div>
            @endif

        </div>

        {{-- Tombol hapus --}}
        <div class="px-6 pb-6">
            <form method="POST" action="{{ route('admin.surat-keluar.destroy', $suratKeluar) }}"
                  onsubmit="return confirm('Hapus surat keluar ini secara permanen?')">
                @csrf @method('DELETE')
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-red-600 border border-red-200 rounded-xl hover:bg-red-50 transition-all">
                    <i class="fas fa-trash text-xs"></i> Hapus Surat Ini
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
