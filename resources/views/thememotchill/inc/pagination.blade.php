@if ($paginator->hasPages())
    <nav class="pagination " role="navigation">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
        @else
            <div class="pagination__item  "><a class="pagination__item__link  " href="{{ $paginator->previousPageUrl() }}" rel="prev"
                aria-label="@lang('pagination.previous')">« Trước</a></div>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <div class="pagination__item " aria-disabled="true"><span class="pagination__item__link">{{ $element }}</span></div>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <div class="pagination__item  pagination__item--active"><a href="javascript:void(0)" class="pagination__item__link ">{{ $page }}</a></div>
                    @else
                        <div class="pagination__item "><a class="pagination__item__link" href="{{ $url }}">{{ $page }}</a></div>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <div class="pagination__item  "><a class="pagination__item__link" href="{{ $paginator->nextPageUrl() }}" rel="next"
                aria-label="@lang('pagination.next')">Sau »</a></div>
        @else
        @endif
    </nav>
@endif
