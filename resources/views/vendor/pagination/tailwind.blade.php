@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination" class="flex items-center justify-between gap-2 flex-wrap">

    {{-- Previous --}}
    @if ($paginator->onFirstPage())
        <span class="px-3 py-1.5 text-xs text-gray-300 bg-gray-50 border border-gray-200 rounded-xl cursor-not-allowed">
            &laquo; Sebelumnya
        </span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}"
           class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-primary-50 hover:text-primary-700 transition-all">
            &laquo; Sebelumnya
        </a>
    @endif

    {{-- Nomor halaman --}}
    <div class="flex items-center gap-1 flex-wrap">
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2.5 py-1.5 text-xs text-gray-400">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-3 py-1.5 text-xs font-semibold bg-primary-600 text-white rounded-xl">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                           class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-primary-50 hover:text-primary-700 transition-all">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach
    </div>

    {{-- Next --}}
    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"
           class="px-3 py-1.5 text-xs text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-primary-50 hover:text-primary-700 transition-all">
            Selanjutnya &raquo;
        </a>
    @else
        <span class="px-3 py-1.5 text-xs text-gray-300 bg-gray-50 border border-gray-200 rounded-xl cursor-not-allowed">
            Selanjutnya &raquo;
        </span>
    @endif

</nav>
@endif
