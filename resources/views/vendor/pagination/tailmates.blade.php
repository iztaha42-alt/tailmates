@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pages" class="flex flex-wrap items-center justify-between gap-4 border-t-[3px] border-ink pt-4">
        <p class="text-sm text-ink-soft">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
        </p>
        <ul class="flex items-center gap-1">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="flex h-10 items-center gap-1.5 px-3 font-semibold text-ink-soft/60" aria-disabled="true"><x-icon name="arrow-left" class="size-4" />Previous</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="flex h-10 items-center gap-1.5 px-3 font-semibold hover:underline decoration-2"><x-icon name="arrow-left" class="size-4" />Previous</a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="flex h-10 items-center px-2 text-ink-soft">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="code-num flex size-10 items-center justify-center rounded-sm bg-ink text-lg text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" aria-label="Page {{ $page }}" class="code-num flex size-10 items-center justify-center rounded-sm text-lg hover:bg-ink/10">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="flex h-10 items-center gap-1.5 px-3 font-semibold hover:underline decoration-2">Next<x-icon name="arrow-right" class="size-4" /></a>
                @else
                    <span class="flex h-10 items-center gap-1.5 px-3 font-semibold text-ink-soft/60" aria-disabled="true">Next<x-icon name="arrow-right" class="size-4" /></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
