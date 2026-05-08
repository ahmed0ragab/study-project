@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination">
    <div class="flex items-center justify-center gap-1 mt-6">

        {{-- Previous button --}}
        @if ($paginator->onFirstPage())
            <span class="px-3 py-2 text-sm text-gray-400 cursor-not-allowed rounded-lg border border-gray-200">
                &laquo; Prev
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}"
               class="px-3 py-2 text-sm text-gray-700 rounded-lg border border-gray-300 hover:bg-gray-50 transition">
                &laquo; Prev
            </a>
        @endif

        {{-- Page numbers --}}
        @foreach ($elements as $element)

            {{-- "..." dots --}}
            @if (is_string($element))
                <span class="px-3 py-2 text-sm text-gray-500">{{ $element }}</span>
            @endif

            {{-- Numbered pages --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}"
                           class="px-3 py-2 text-sm text-gray-700 rounded-lg border border-gray-300 hover:bg-gray-50 transition">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif

        @endforeach

        {{-- Next button --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}"
               class="px-3 py-2 text-sm text-gray-700 rounded-lg border border-gray-300 hover:bg-gray-50 transition">
                Next &raquo;
            </a>
        @else
            <span class="px-3 py-2 text-sm text-gray-400 cursor-not-allowed rounded-lg border border-gray-200">
                Next &raquo;
            </span>
        @endif

    </div>
</nav>
@endif