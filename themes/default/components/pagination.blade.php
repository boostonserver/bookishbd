@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-center gap-1.5 sm:gap-2 flex-wrap py-2">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="inline-flex items-center justify-center gap-1 px-3.5 py-1.5 rounded-full text-xs font-bold text-gray-400 bg-gray-100 border border-gray-200 cursor-not-allowed select-none">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                <span class="hidden sm:inline">পূর্ববর্তী</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex items-center justify-center gap-1 px-3.5 py-1.5 rounded-full text-xs font-bold text-[#181512] bg-white border border-[#E6D7B8] hover:bg-[#FAF5EA] hover:border-[#C9A84C] hover:text-[#9A7318] transition-all shadow-2xs" style="text-decoration: none;">
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                <span class="hidden sm:inline">পূর্ববর্তী</span>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="inline-flex items-center justify-center w-8 h-8 text-xs font-bold text-gray-400 select-none">
                    {{ $element }}
                </span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="inline-flex items-center justify-center min-w-[34px] h-[34px] px-2 rounded-full text-xs font-bold text-[#E8C96A] bg-[#181512] border border-[#C9A84C] shadow-sm select-none">
                            {{ $page }}
                        </span>
                    @else
                        <a href="{{ $url }}" class="inline-flex items-center justify-center min-w-[34px] h-[34px] px-2 rounded-full text-xs font-bold text-[#382F24] bg-white border border-[#E6D7B8] hover:bg-[#FAF5EA] hover:border-[#C9A84C] hover:text-[#9A7318] transition-all shadow-2xs" style="text-decoration: none;">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex items-center justify-center gap-1 px-3.5 py-1.5 rounded-full text-xs font-bold text-[#181512] bg-white border border-[#E6D7B8] hover:bg-[#FAF5EA] hover:border-[#C9A84C] hover:text-[#9A7318] transition-all shadow-2xs" style="text-decoration: none;">
                <span class="hidden sm:inline">পরবর্তী</span>
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </a>
        @else
            <span class="inline-flex items-center justify-center gap-1 px-3.5 py-1.5 rounded-full text-xs font-bold text-gray-400 bg-gray-100 border border-gray-200 cursor-not-allowed select-none">
                <span class="hidden sm:inline">পরবর্তী</span>
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </span>
        @endif
    </nav>
@endif
