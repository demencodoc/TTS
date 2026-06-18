@if ($paginator->hasPages())
    <nav aria-label="Phân trang" style="width:100%;">
        <ul style="display:flex; justify-content:center; align-items:center; gap:6px; flex-wrap:wrap; list-style:none; padding:0; margin:0;">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li><span class="page-btn page-btn-disabled">&lsaquo;</span></li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="page-btn">&lsaquo;</a></li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="page-btn page-btn-dots">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="page-btn page-btn-active">{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}" class="page-btn">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" rel="next" class="page-btn">&rsaquo;</a></li>
            @else
                <li><span class="page-btn page-btn-disabled">&rsaquo;</span></li>
            @endif
        </ul>
    </nav>
@endif
