@extends('layouts.admin')
@section('title', 'Surat Masuk')
@section('page-title', 'Agenda Surat Masuk')
@section('page-subtitle', 'Kelola seluruh surat masuk instansi')

@section('content')
<div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    {{-- Toolbar --}}
    <div class="px-5 py-4 border-b border-gray-100 flex flex-col sm:flex-row gap-3 items-start sm:items-center justify-between">
        <form method="GET" class="flex gap-2 flex-1 max-w-md">
            <div class="relative flex-1">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"><i class="fas fa-search"></i></span>
                <input type="text" name="search" value="{{ request('search') }}"
                    class="w-full pl-8 pr-4 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400"
                    placeholder="Cari perihal, pengirim...">
            </div>
            <input type="number" name="tahun" value="{{ request('tahun') }}" placeholder="Tahun"
                class="w-24 px-3 py-2 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
            <button type="submit" class="px-3 py-2 bg-primary-600 text-white text-sm rounded-xl hover:bg-primary-700 transition-all">
                <i class="fas fa-search"></i>
            </button>
        </form>
        <div class="flex items-center gap-2 flex-shrink-0">
            {{-- Ekspor --}}
            <a href="{{ route('admin.surat-masuk.export.excel', request()->query()) }}"
               class="flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-green-700 border border-green-200 rounded-xl hover:bg-green-50 transition-all">
                <i class="fas fa-file-excel text-green-600"></i> Excel
            </a>
            <a href="{{ route('admin.surat-masuk.export.pdf', request()->query()) }}"
               class="flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-red-700 border border-red-200 rounded-xl hover:bg-red-50 transition-all">
                <i class="fas fa-file-pdf text-red-500"></i> PDF
            </a>
            <a href="{{ route('admin.surat-masuk.create') }}"
               class="flex items-center gap-2 bg-primary-600 text-white text-sm font-medium px-4 py-2 rounded-xl hover:bg-primary-700 transition-all">
                <i class="fas fa-plus text-xs"></i> Tambah Surat
            </a>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">No.Urut</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">No. Berkas</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Alamat Pengirim</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Tgl. Surat</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">No. Surat</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Perihal</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                    <th class="px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wide text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($suratMasuk as $surat)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 text-gray-500 text-xs font-mono">{{ $suratMasuk->firstItem() + $loop->index }}</td>
                    <td class="px-4 py-3 text-gray-600 text-xs">{{ $surat->no_berkas ?: '-' }}</td>
                    <td class="px-4 py-3">
                        <p class="text-gray-800 font-medium truncate max-w-[150px]">{{ $surat->alamat_pengirim }}</p>
                    </td>
                    <td class="px-4 py-3 text-gray-600 text-xs whitespace-nowrap">{{ $surat->tanggal_surat?->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-primary-700 text-xs font-mono font-semibold">
                        {{ $surat->no_surat_auto ?: '-' }}
                    </td>
                    <td class="px-4 py-3">
                        <p class="text-gray-800 truncate max-w-[200px]">{{ $surat->perihal }}</p>
                        @if($surat->ruangan)
                        <p class="text-xs text-sky-700 mt-0.5">
                            <i class="fas fa-door-open mr-0.5"></i>{{ $surat->ruangan->nama_ruangan }}
                        </p>
                        @endif
                    </td>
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
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center gap-1">
                            {{-- Detail --}}
                            <a href="{{ route('admin.surat-masuk.show', $surat) }}"
                               class="p-1.5 text-gray-600 hover:bg-gray-100 rounded-lg transition-all" title="Detail">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            {{-- Tombol Disposisi --}}
                            <button type="button"
                                class="btn-disposisi p-1.5 text-orange-600 hover:bg-orange-50 rounded-lg transition-all"
                                data-surat-id="{{ $surat->id }}"
                                data-perihal="{{ $surat->perihal }}"
                                data-has-disposisi="{{ $surat->disposisi ? '1' : '0' }}"
                                data-disposisi="{{ $surat->disposisi ? $surat->disposisi->toJson() : '' }}"
                                title="Disposisi">
                                <i class="fas fa-tasks text-xs"></i>
                            </button>
                            {{-- Edit --}}
                            <a href="{{ route('admin.surat-masuk.edit', $surat) }}"
                               class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Edit">
                                <i class="fas fa-pencil text-xs"></i>
                            </a>
                            {{-- Hapus --}}
                            <form method="POST" action="{{ route('admin.surat-masuk.destroy', $surat) }}"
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
                    <td colspan="9" class="px-4 py-12 text-center text-gray-400">
                        <i class="fas fa-inbox text-3xl text-gray-200 mb-3 block"></i>
                        <p class="text-sm">Belum ada data surat masuk</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($suratMasuk->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $suratMasuk->links('vendor.pagination.simple-tailwind') }}
    </div>
    @endif
</div>
@endsection

@push('modals')
{{-- Modal Disposisi --}}
<div id="modalDisposisi" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeDisposisi()"></div>
    <div class="relative bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
        <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-semibold text-gray-900">Lembar Disposisi</h3>
                <p id="disposisiPerihal" class="text-xs text-gray-500 mt-0.5 truncate max-w-xs"></p>
            </div>
            <button onclick="closeDisposisi()" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <form id="formDisposisi" method="POST">
            @csrf
            <div class="px-6 py-5 space-y-5">
                {{-- Tujuan --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-2">
                        Diteruskan Kepada <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach(['Kasi Perencanaan','Kasi Pembangunan','PPK','SKPD - TP','Pembuat Dokumen','Sekretaris BM'] as $tujuan)
                        <label class="flex items-center gap-2 p-2.5 border border-gray-200 rounded-xl cursor-pointer hover:bg-primary-50 hover:border-primary-200 transition-all group">
                            <input type="checkbox" name="diteruskan_kepada[]" value="{{ $tujuan }}"
                                class="w-3.5 h-3.5 text-primary-600 rounded border-gray-300 focus:ring-primary-400 tujuan-cb">
                            <span class="text-xs text-gray-700 group-hover:text-primary-700">{{ $tujuan }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Sifat --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-2">
                        Sifat Surat <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-4 gap-2">
                        @foreach(['Biasa'=>'bg-gray-100 text-gray-700','Penting'=>'bg-blue-100 text-blue-700','Segera'=>'bg-orange-100 text-orange-700','Rahasia'=>'bg-red-100 text-red-700'] as $sifat => $cls)
                        <label class="cursor-pointer">
                            <input type="radio" name="sifat_surat" value="{{ $sifat }}" class="sr-only sifat-radio">
                            <span class="block text-center text-xs font-medium px-2 py-2 rounded-xl border-2 border-transparent transition-all hover:border-primary-300 {{ $cls }} sifat-label">{{ $sifat }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-2">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="disposisiStatus"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400">
                        <option value="Pending">Pending</option>
                        <option value="Diproses">Diproses</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>

                {{-- Catatan --}}
                <div>
                    <label class="block text-xs font-semibold text-gray-700 uppercase tracking-wide mb-2">
                        Catatan / Instruksi
                    </label>
                    <textarea name="catatan_instruksi" id="disposisiCatatan" rows="3"
                        class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-400 resize-none"
                        placeholder="Tulis instruksi atau catatan tambahan..."></textarea>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-100 flex gap-3">
                <button type="button" onclick="closeDisposisi()"
                    class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-700 border border-gray-200 rounded-xl hover:bg-gray-50 transition-all">
                    Batal
                </button>
                <button type="submit"
                    class="flex-1 px-4 py-2.5 text-sm font-medium text-white bg-primary-600 rounded-xl hover:bg-primary-700 transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-save text-xs"></i> Simpan Disposisi
                </button>
            </div>
        </form>
    </div>
</div>
@endpush

@push('scripts')
<script>
let currentSuratId = null;

function openDisposisi(suratId, perihal, hasDisposisi, disposisiData) {
    currentSuratId = suratId;
    document.getElementById('disposisiPerihal').textContent = perihal;

    // Set form action
    const form = document.getElementById('formDisposisi');
    if (hasDisposisi && disposisiData) {
        form.action = `/admin/disposisi/${disposisiData.id}`;
        // Tambah method PUT
        let methodInput = form.querySelector('input[name="_method"]');
        if (!methodInput) {
            methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            form.prepend(methodInput);
        }
        methodInput.value = 'PUT';

        // Fill data
        const tujuan = Array.isArray(disposisiData.diteruskan_kepada)
            ? disposisiData.diteruskan_kepada
            : JSON.parse(disposisiData.diteruskan_kepada || '[]');

        document.querySelectorAll('.tujuan-cb').forEach(cb => {
            cb.checked = tujuan.includes(cb.value);
        });

        document.querySelectorAll('.sifat-radio').forEach(r => {
            r.checked = r.value === disposisiData.sifat_surat;
        });

        document.getElementById('disposisiStatus').value = disposisiData.status;
        document.getElementById('disposisiCatatan').value = disposisiData.catatan_instruksi || '';
    } else {
        form.action = `/admin/surat-masuk/${suratId}/disposisi`;
        const mi = form.querySelector('input[name="_method"]');
        if (mi) mi.remove();

        // Reset form
        document.querySelectorAll('.tujuan-cb').forEach(cb => cb.checked = false);
        document.querySelectorAll('.sifat-radio').forEach(r => r.checked = r.value === 'Biasa');
        document.getElementById('disposisiStatus').value = 'Pending';
        document.getElementById('disposisiCatatan').value = '';
    }

    document.getElementById('modalDisposisi').classList.remove('hidden');
    document.getElementById('modalDisposisi').classList.add('flex');
}

function closeDisposisi() {
    document.getElementById('modalDisposisi').classList.add('hidden');
    document.getElementById('modalDisposisi').classList.remove('flex');
}

document.querySelectorAll('.btn-disposisi').forEach(button => {
    button.addEventListener('click', () => {
        const disposisiData = button.dataset.disposisi
            ? JSON.parse(button.dataset.disposisi)
            : null;

        openDisposisi(
            Number(button.dataset.suratId),
            button.dataset.perihal,
            button.dataset.hasDisposisi === '1',
            disposisiData
        );
    });
});

// Visual feedback untuk sifat surat
document.querySelectorAll('.sifat-radio').forEach(radio => {
    radio.addEventListener('change', function() {
        document.querySelectorAll('.sifat-label').forEach(l => l.style.border = '2px solid transparent');
        if (this.checked) {
            this.nextElementSibling.style.border = '2px solid #006ec6';
        }
    });
});
</script>
@endpush
