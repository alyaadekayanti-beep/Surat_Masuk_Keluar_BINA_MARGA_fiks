@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data agenda surat')

@section('content')
{{-- Stats Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['label'=>'Surat Masuk','value'=>$stats['total_surat_masuk'],'icon'=>'fa-inbox','color'=>'bg-blue-50 text-blue-600','border'=>'border-blue-100','sub'=>$stats['surat_masuk_bulan'].' bulan ini'],
        ['label'=>'Surat Keluar','value'=>$stats['total_surat_keluar'],'icon'=>'fa-paper-plane','color'=>'bg-green-50 text-green-600','border'=>'border-green-100','sub'=>$stats['surat_keluar_bulan'].' bulan ini'],
        ['label'=>'Total Disposisi','value'=>$stats['total_disposisi'],'icon'=>'fa-tasks','color'=>'bg-orange-50 text-orange-600','border'=>'border-orange-100','sub'=>$stats['disposisi_pending'].' pending'],
        ['label'=>'Pengguna','value'=>$stats['total_pengguna'],'icon'=>'fa-users','color'=>'bg-purple-50 text-purple-600','border'=>'border-purple-100','sub'=>'Terdaftar'],
    ] as $card)
    <div class="bg-white rounded-2xl border {{ $card['border'] }} p-5">
        <div class="flex items-start justify-between mb-3">
            <div class="w-10 h-10 {{ $card['color'] }} rounded-xl flex items-center justify-center">
                <i class="fas {{ $card['icon'] }} text-sm"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ number_format($card['value']) }}</p>
        <p class="text-xs font-medium text-gray-700 mt-0.5">{{ $card['label'] }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $card['sub'] }}</p>
    </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-2 gap-6">
    {{-- Surat Masuk Terbaru --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-800">Surat Masuk Terbaru</h3>
            <a href="{{ route('admin.surat-masuk.index') }}" class="text-xs text-primary-600 hover:text-primary-800 font-medium">Lihat semua →</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($surat_masuk_terbaru as $surat)
            <div class="px-5 py-3.5 flex items-center gap-3 hover:bg-gray-50 transition-colors">
                <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-envelope text-blue-500 text-xs"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate">{{ $surat->perihal }}</p>
                    <p class="text-xs text-gray-400">{{ $surat->alamat_pengirim }} · {{ $surat->tanggal_surat?->format('d M Y') }}</p>
                </div>
                @if($surat->disposisi)
                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                    {{ $surat->disposisi->status === 'Selesai' ? 'bg-green-100 text-green-700' : ($surat->disposisi->status === 'Diproses' ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700') }}">
                    {{ $surat->disposisi->status }}
                </span>
                @else
                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">Baru</span>
                @endif
            </div>
            @empty
            <div class="px-5 py-8 text-center text-sm text-gray-400">
                <i class="fas fa-inbox text-gray-200 text-2xl mb-2"></i>
                <p>Belum ada surat masuk</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Surat Keluar Terbaru --}}
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-800">Surat Keluar Terbaru</h3>
            <a href="{{ route('admin.surat-keluar.index') }}" class="text-xs text-primary-600 hover:text-primary-800 font-medium">Lihat semua →</a>
        </div>
        <div class="divide-y divide-gray-50">
            @forelse($surat_keluar_terbaru as $surat)
            <div class="px-5 py-3.5 flex items-center gap-3 hover:bg-gray-50 transition-colors">
                <div class="w-8 h-8 bg-green-50 rounded-lg flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-paper-plane text-green-500 text-xs"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 truncate">{{ $surat->perihal }}</p>
                    <p class="text-xs text-gray-400">{{ $surat->alamat_penerima }} · {{ $surat->tanggal_surat?->format('d M Y') }}</p>
                </div>
                @if($surat->bulan)
                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 font-medium">{{ $surat->bulan }}</span>
                @endif
            </div>
            @empty
            <div class="px-5 py-8 text-center text-sm text-gray-400">
                <i class="fas fa-paper-plane text-gray-200 text-2xl mb-2"></i>
                <p>Belum ada surat keluar</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Aksi Cepat --}}
<div class="mt-6 bg-white rounded-2xl border border-gray-100 p-5">
    <h3 class="text-sm font-semibold text-gray-800 mb-4">Aksi Cepat</h3>
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.surat-masuk.create') }}"
           class="flex items-center gap-2 bg-blue-600 text-white text-sm font-medium px-4 py-2.5 rounded-xl hover:bg-blue-700 transition-all">
            <i class="fas fa-plus text-xs"></i> Tambah Surat Masuk
        </a>
        <a href="{{ route('admin.surat-keluar.create') }}"
           class="flex items-center gap-2 bg-green-600 text-white text-sm font-medium px-4 py-2.5 rounded-xl hover:bg-green-700 transition-all">
            <i class="fas fa-plus text-xs"></i> Tambah Surat Keluar
        </a>
    </div>
</div>
@endsection
