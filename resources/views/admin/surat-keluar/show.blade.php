@extends('layouts.admin')
@section('title', 'Detail Surat Keluar')
@section('page-title', 'Detail Surat Keluar')
@section('page-subtitle', 'Informasi lengkap surat keluar')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <a href="{{ route('admin.surat-keluar.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-2">
                <i class="fas fa-arrow-left text-xs"></i> Kembali
            </a>
            <a href="{{ route('admin.surat-keluar.edit', $suratKeluar) }}"
               class="flex items-center gap-2 text-sm font-medium text-primary-600 hover:text-primary-800 px-3 py-1.5 rounded-lg hover:bg-primary-50 transition-all">
                <i class="fas fa-pencil text-xs"></i> Edit
            </a>
        </div>
        <div class="px-6 py-6 space-y-4">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-paper-plane text-green-500 text-lg"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">{{ $suratKeluar->perihal }}</p>
                    <p class="text-sm text-gray-500">No. Agenda: <span class="font-mono font-medium">#{{ str_pad($suratKeluar->no_urut, 4, '0', STR_PAD_LEFT) }}</span></p>
                </div>
            </div>
            @foreach([
                ['No. Berkas', $suratKeluar->no_berkas ?: '-'],
                ['No. Surat', $suratKeluar->no_surat ?: '-'],
                ['Alamat Penerima', $suratKeluar->alamat_penerima],
                ['Tanggal Surat', $suratKeluar->tanggal_surat?->format('d F Y')],
                ['No. Petunjuk', $suratKeluar->no_petunjuk ?: '-'],
                ['Bulan', $suratKeluar->bulan ?: '-'],
            ] as [$label, $value])
            <div class="flex gap-4">
                <span class="text-xs text-gray-500 w-36 flex-shrink-0 mt-0.5">{{ $label }}</span>
                <span class="text-sm text-gray-800 font-medium">{{ $value }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
