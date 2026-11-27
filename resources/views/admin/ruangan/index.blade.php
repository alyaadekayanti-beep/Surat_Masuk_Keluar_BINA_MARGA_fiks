@extends('layouts.admin')
@section('title', 'Manajemen Ruangan')
@section('page-title', 'Manajemen Ruangan / Unit')
@section('page-subtitle', 'Kelola daftar ruangan dan unit')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <form method="GET" class="flex gap-2">
        <div class="relative">
            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"><i class="fas fa-search"></i></span>
            <input type="text" name="search" value="{{ request('search') }}"
                class="pl-8 pr-4 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 w-56"
                placeholder="Cari ruangan...">
        </div>
        <button type="submit" class="px-3 py-2 bg-primary-600 text-white text-sm rounded-xl hover:bg-primary-700">
            <i class="fas fa-search"></i>
        </button>
        @if(request('search'))
        <a href="{{ route('admin.ruangan.index') }}" class="px-3 py-2 text-sm text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50">
            Reset
        </a>
        @endif
    </form>
    <a href="{{ route('admin.ruangan.create') }}"
        class="inline-flex items-center gap-2 px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-xl hover:bg-primary-700 transition-all">
        <i class="fas fa-plus text-xs"></i> Tambah Ruangan
    </a>
</div>

<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    @if($ruangan->count() > 0)
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">No</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Nama Ruangan</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Kode</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Perwakilan</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($ruangan as $item)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-5 py-3.5 text-gray-500 text-xs">{{ $ruangan->firstItem() + $loop->index }}</td>
                    <td class="px-5 py-3.5 font-medium text-gray-800">{{ $item->nama_ruangan }}</td>
                    <td class="px-5 py-3.5 text-gray-500">{{ $item->kode_ruangan ?: '-' }}</td>
                    <td class="px-5 py-3.5 text-gray-600">{{ $item->nama_perwakilan ?: '-' }}</td>
                    <td class="px-5 py-3.5">
                        @if($item->aktif)
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-green-100 text-green-700">Aktif</span>
                        @else
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-gray-100 text-gray-500">Non-aktif</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.ruangan.edit', $item) }}"
                                class="p-1.5 text-primary-600 hover:bg-primary-50 rounded-lg transition-colors" title="Edit">
                                <i class="fas fa-pencil-alt text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.ruangan.destroy', $item) }}"
                                onsubmit="return confirm('Hapus ruangan \'{{ $item->nama_ruangan }}\'? Surat masuk yang terkait tidak akan terhapus.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($ruangan->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $ruangan->links() }}
    </div>
    @endif

    @else
    <div class="py-16 text-center">
        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-door-open text-gray-300 text-2xl"></i>
        </div>
        <p class="text-sm font-medium text-gray-600">Belum ada data ruangan</p>
        <p class="text-xs text-gray-400 mt-1">Tambahkan ruangan untuk mengatur tujuan surat masuk per unit.</p>
        <a href="{{ route('admin.ruangan.create') }}"
            class="inline-flex items-center gap-2 mt-4 text-sm text-primary-600 hover:text-primary-800 font-medium">
            <i class="fas fa-plus text-xs"></i> Tambah Ruangan Pertama
        </a>
    </div>
    @endif
</div>

{{-- End content --}}
@endsection
