@if ($paginator->hasPages())
    <nav class="j-pagination-wrapper" aria-label="Pagination Navigation">
        
        {{-- ================= MOBILE VIEW ================= --}}
        <div class="d-flex justify-content-between w-100 d-sm-none gap-2">
            @if ($paginator->onFirstPage())
                <span class="j-page-btn disabled flex-fill text-center">Previous</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="j-page-btn flex-fill text-center" rel="prev">
                    Previous
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="j-page-btn flex-fill text-center" rel="next">
                    Next
                </a>
            @else
                <span class="j-page-btn disabled flex-fill text-center">Next</span>
            @endif
        </div>

        {{-- ================= DESKTOP VIEW ================= --}}
        <div class="d-none d-sm-flex align-items-center justify-content-between w-100 gap-3 flex-wrap">
            
            {{-- Results Text --}}
            <div class="j-pagination-info">
                Showing 
                <span>{{ $paginator->firstItem() }}</span> 
                to 
                <span>{{ $paginator->lastItem() }}</span> 
                of 
                <span>{{ $paginator->total() }}</span> 
                results
            </div>

            {{-- Page Numbers --}}
            <ul class="pagination j-pagination m-0">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                        <span class="page-link" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="@lang('pagination.previous')"><i class="bi bi-chevron-left"></i></a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <li class="page-item disabled" aria-disabled="true"><span class="page-link dots">{{ $element }}</span></li>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="@lang('pagination.next')"><i class="bi bi-chevron-right"></i></a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                        <span class="page-link" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
                    </li>
                @endif
            </ul>
        </div>
    </nav>
@endif