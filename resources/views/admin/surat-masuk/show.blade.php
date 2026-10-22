@extends('layouts.admin')
@section('title', 'Detail Surat Masuk')
@section('page-title', 'Detail Surat Masuk')
@section('page-subtitle', 'Informasi lengkap surat masuk')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <a href="{{ route('admin.surat-masuk.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-2">
                <i class="fas fa-arrow-left text-xs"></i> Kembali
            </a>
            <a href="{{ route('admin.surat-masuk.edit', $suratMasuk) }}"
               class="flex items-center gap-2 text-sm font-medium text-primary-600 hover:text-primary-800 px-3 py-1.5 rounded-lg hover:bg-primary-50 transition-all">
                <i class="fas fa-pencil text-xs"></i> Edit
            </a>
        </div>

        <div class="px-6 py-6 space-y-4">
            <div class="flex items-center gap-3 pb-4 border-b border-gray-100">
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-envelope text-blue-500 text-lg"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-900">{{ $suratMasuk->perihal }}</p>
                    <p class="text-sm text-gray-500">No. Agenda: <span class="font-mono font-medium">#{{ str_pad($suratMasuk->no_urut, 4, '0', STR_PAD_LEFT) }}</span></p>
                </div>
            </div>

            @foreach([
                ['No. Berkas', $suratMasuk->no_berkas ?: '-'],
                ['No. Surat', $suratMasuk->no_surat ?: '-'],
                ['Alamat Pengirim', $suratMasuk->alamat_pengirim],
                ['Email Pengirim', $suratMasuk->email_pengirim ?: '-'],
                ['Tanggal Surat', $suratMasuk->tanggal_surat?->format('d F Y')],
                ['No. Petunjuk', $suratMasuk->no_petunjuk ?: '-'],
                ['No. Paket', $suratMasuk->no_paket ?: '-'],
            ] as [$label, $value])
            <div class="flex gap-4">
                <span class="text-xs text-gray-500 w-36 flex-shrink-0 mt-0.5">{{ $label }}</span>
                <span class="text-sm text-gray-800 font-medium">{{ $value }}</span>
            </div>
            @endforeach

            @if($suratMasuk->file_path)
            <div class="flex gap-4">
                <span class="text-xs text-gray-500 w-36 flex-shrink-0 mt-0.5">Lampiran</span>
                <a href="{{ asset('storage/' . $suratMasuk->file_path) }}" target="_blank"
                   class="text-sm text-primary-600 hover:text-primary-800 flex items-center gap-1.5">
                    <i class="fas fa-file text-xs"></i> {{ basename($suratMasuk->file_path) }}
                </a>
            </div>
            @endif

            @if($suratMasuk->disposisi)
            <div class="pt-4 border-t border-gray-100">
                <p class="text-xs font-semibold text-gray-700 uppercase tracking-wide mb-3">Informasi Disposisi</p>
                <div class="bg-orange-50 border border-orange-100 rounded-xl p-4 space-y-3">
                    <div class="flex gap-4">
                        <span class="text-xs text-gray-500 w-36 flex-shrink-0">Status</span>
                        <span class="text-xs font-semibold px-2 py-0.5 rounded-full
                            {{ $suratMasuk->disposisi->status === 'Selesai' ? 'bg-green-100 text-green-700' : ($suratMasuk->disposisi->status === 'Diproses' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700') }}">
                            {{ $suratMasuk->disposisi->status }}
                        </span>
                    </div>
                    <div class="flex gap-4">
                        <span class="text-xs text-gray-500 w-36 flex-shrink-0">Diteruskan ke</span>
                        <span class="text-sm text-gray-800">{{ implode(', ', (array) $suratMasuk->disposisi->diteruskan_kepada) }}</span>
                    </div>
                    <div class="flex gap-4">
                        <span class="text-xs text-gray-500 w-36 flex-shrink-0">Sifat Surat</span>
                        <span class="text-sm text-gray-800">{{ $suratMasuk->disposisi->sifat_surat }}</span>
                    </div>
                    @if($suratMasuk->disposisi->catatan_instruksi)
                    <div class="flex gap-4">
                        <span class="text-xs text-gray-500 w-36 flex-shrink-0">Catatan</span>
                        <span class="text-sm text-gray-700 italic">{{ $suratMasuk->disposisi->catatan_instruksi }}</span>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
