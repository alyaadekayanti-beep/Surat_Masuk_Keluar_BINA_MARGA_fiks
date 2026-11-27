@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data agenda surat — {{ now()->translatedFormat("F Y") }}')

@section('content')

{{-- ===== ROW 1: Stats Utama ===== --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-5">
    @foreach([
        [
            'label'  => 'Surat Masuk',
            'value'  => $stats['total_surat_masuk'],
            'sub'    => $stats['surat_masuk_bulan'] . ' surat bulan ini',
            'icon'   => 'fa-inbox',
            'color'  => 'bg-blue-50 text-blue-600',
            'border' => 'border-blue-100',
            'link'   => route('admin.surat-masuk.index'),
        ],
        [
            'label'  => 'Surat Keluar',
            'value'  => $stats['total_surat_keluar'],
            'sub'    => $stats['surat_keluar_bulan'] . ' surat bulan ini',
            'icon'   => 'fa-paper-plane',
            'color'  => 'bg-green-50 text-green-600',
            'border' => 'border-green-100',
            'link'   => route('admin.surat-keluar.index'),
        ],
        [
            'label'  => 'Disposisi Pending',
            'value'  => $stats['disposisi_pending'],
            'sub'    => $stats['disposisi_selesai'] . ' selesai · ' . $stats['disposisi_diproses'] . ' diproses',
            'icon'   => 'fa-tasks',
            'color'  => 'bg-orange-50 text-orange-600',
            'border' => 'border-orange-100',
            'link'   => route('admin.surat-masuk.index'),
        ],
        [
            'label'  => 'Pengguna',
            'value'  => $stats['total_pengguna'],
            'sub'    => 'akun terdaftar',
            'icon'   => 'fa-users',
            'color'  => 'bg-purple-50 text-purple-600',
            'border' => 'border-purple-100',
            'link'   => '#',
        ],
    ] as $card)
    <a href="{{ $card['link'] }}" class="bg-white rounded-2xl border {{ $card['border'] }} p-5 hover:shadow-sm transition-shadow block">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 {{ $card['color'] }} rounded-xl flex items-center justify-center">
                <i class="fas {{ $card['icon'] }} text-sm"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ number_format($card['value']) }}</p>
        <p class="text-xs font-medium text-gray-700 mt-0.5">{{ $card['label'] }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $card['sub'] }}</p>
    </a>
    @endforeach
</div>

{{-- ===== ROW 2: Ruangan + Aksi Cepat ===== --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">

    {{-- Ruangan Aktif --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5">
        <div class="flex items-center gap-2 mb-3">
            <div class="w-8 h-8 bg-sky-50 rounded-lg flex items-center justify-center">
                <i class="fas fa-door-open text-sky-600 text-sm"></i>
            </div>
            <p class="text-sm font-semibold text-gray-800">Ruangan / Unit</p>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_ruangan'] }}</p>
        <p class="text-xs text-gray-500 mt-0.5">ruangan aktif terdaftar</p>
        <a href="{{ route('admin.ruangan.index') }}"
           class="mt-3 inline-flex items-center gap-1 text-xs text-primary-600 hover:text-primary-800 font-medium">
            Kelola Ruangan <i class="fas fa-arrow-right text-xs"></i>
        </a>
    </div>

    {{-- Aksi Cepat --}}
    <div class="bg-white rounded-2xl border border-gray-100 p-5 md:col-span-2">
        <p class="text-sm font-semibold text-gray-800 mb-3">Aksi Cepat</p>
        <div class="space-y-2">
            <a href="{{ route('admin.surat-masuk.create') }}"
               class="flex items-center gap-2.5 w-full px-3 py-2.5 bg-blue-600 text-white text-xs font-medium rounded-xl hover:bg-blue-700 transition-all">
                <i class="fas fa-plus text-xs"></i> Tambah Surat Masuk
            </a>
            <a href="{{ route('admin.surat-keluar.create') }}"
               class="flex items-center gap-2.5 w-full px-3 py-2.5 bg-green-600 text-white text-xs font-medium rounded-xl hover:bg-green-700 transition-all">
                <i class="fas fa-plus text-xs"></i> Tambah Surat Keluar
            </a>
            <a href="{{ route('admin.ruangan.create') }}"
               class="flex items-center gap-2.5 w-full px-3 py-2.5 bg-gray-100 text-gray-700 text-xs font-medium rounded-xl hover:bg-gray-200 transition-all">
                <i class="fas fa-door-open text-sky-600 text-xs"></i> Tambah Ruangan
            </a>
        </div>
    </div>

</div>

{{-- ===== ROW 3: Tabel Terbaru ===== --}}
<div class="grid lg:grid-cols-2 gap-5">

    {{-- Surat Masuk Terbaru --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-800">Surat Masuk Terbaru</h3>
            <a href="{{ route('admin.surat-masuk.index') }}"
               class="text-xs text-primary-600 hover:text-primary-800 font-medium">
                Lihat semua →
            </a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($surat_masuk_terbaru as $surat)
            <div class="px-5 py-3.5 flex items-center gap-3 hover:bg-gray-50 transition-colors">
                <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-envelope text-blue-500 text-xs"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate">{{ $surat->perihal }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        @if($surat->no_surat_auto)
                            <span class="font-mono text-primary-600">{{ $surat->no_surat_auto }}</span> ·
                        @endif
                        {{ $surat->tanggal_surat?->format('d M Y') }}
                        @if($surat->ruangan)
                            · <span class="text-sky-700"><i class="fas fa-door-open"></i> {{ $surat->ruangan->nama_ruangan }}</span>
                        @endif
                    </p>
                </div>
                @if($surat->disposisi)
                <span class="text-xs px-2 py-0.5 rounded-full font-medium flex-shrink-0
                    {{ $surat->disposisi->status === 'Selesai' ? 'bg-green-100 text-green-700' :
                       ($surat->disposisi->status === 'Diproses' ? 'bg-blue-100 text-blue-700' :
                       'bg-orange-100 text-orange-700') }}">
                    {{ $surat->disposisi->status }}
                </span>
                @else
                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 flex-shrink-0">Baru</span>
                @endif
            </div>
            @empty
            <div class="px-5 py-8 text-center text-sm text-gray-400">
                <i class="fas fa-inbox text-gray-200 text-2xl mb-2 block"></i>
                Belum ada surat masuk
            </div>
            @endforelse
        </div>
    </div>

    {{-- Surat Keluar Terbaru --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-800">Surat Keluar Terbaru</h3>
            <a href="{{ route('admin.surat-keluar.index') }}"
               class="text-xs text-primary-600 hover:text-primary-800 font-medium">
                Lihat semua →
            </a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($surat_keluar_terbaru as $surat)
            <div class="px-5 py-3.5 flex items-center gap-3 hover:bg-gray-50 transition-colors">
                <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-paper-plane text-green-500 text-xs"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate">{{ $surat->perihal }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $surat->alamat_penerima }} · {{ $surat->tanggal_surat?->format('d M Y') }}
                    </p>
                </div>
                @if($surat->bulan)
                <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700 font-medium flex-shrink-0">
                    {{ $surat->bulan }}
                </span>
                @endif
            </div>
            @empty
            <div class="px-5 py-8 text-center text-sm text-gray-400">
                <i class="fas fa-paper-plane text-gray-200 text-2xl mb-2 block"></i>
                Belum ada surat keluar
            </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
