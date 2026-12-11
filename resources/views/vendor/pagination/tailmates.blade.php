@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pages" class="d-flex flex-wrap align-items-center justify-content-between gap-3 section-rule">
        <p class="small text-ink-soft mb-0">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>
        <ul class="pagination flex-wrap mb-0">
            <li @class(['page-item', 'disabled' => $paginator->onFirstPage()])>
                @if ($paginator->onFirstPage())
                    <span class="page-link" aria-disabled="true"><x-icon name="arrow-left" class="icon-sm" />Previous</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="page-link"><x-icon name="arrow-left" class="icon-sm" />Previous</a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="page-item active" aria-current="page"><span class="page-link page-num">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a href="{{ $url }}" aria-label="Page {{ $page }}" class="page-link page-num">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach
            <li @class(['page-item', 'disabled' => !$paginator->hasMorePages()])>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="page-link">Next<x-icon name="arrow-right" class="icon-sm" /></a>
                @else
                    <span class="page-link" aria-disabled="true">Next<x-icon name="arrow-right" class="icon-sm" /></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
