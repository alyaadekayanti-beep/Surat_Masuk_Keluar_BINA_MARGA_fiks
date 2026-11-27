@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination" class="flex items-center justify-between gap-3">
    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-300 bg-gray-50 border border-gray-200 rounded-xl cursor-not-allowed">
            <i class="fas fa-chevron-left text-xs"></i> Sebelumnya
        </span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:text-primary-600 transition-all">
            <i class="fas fa-chevron-left text-xs"></i> Sebelumnya
        </a>
    @endif

    <span class="text-xs text-gray-500">
        Halaman {{ $paginator->currentPage() }}
    </span>

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 hover:text-primary-600 transition-all">
            Selanjutnya <i class="fas fa-chevron-right text-xs"></i>
        </a>
    @else
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-300 bg-gray-50 border border-gray-200 rounded-xl cursor-not-allowed">
            Selanjutnya <i class="fas fa-chevron-right text-xs"></i>
        </span>
    @endif
</nav>
@endif
