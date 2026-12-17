@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-4">
        <div>
            <p class="text-sm text-neutral-500">
                Menampilkan
                <span class="font-bold text-neutral-950">{{ $paginator->firstItem() }}</span>
                –
                <span class="font-bold text-neutral-950">{{ $paginator->lastItem() }}</span>
                dari
                <span class="font-bold text-neutral-950">{{ $paginator->total() }}</span>
            </p>
        </div>
        <ul class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <li class="grid h-9 w-9 place-items-center border border-neutral-950/15 text-neutral-300">‹</li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid h-9 w-9 place-items-center border border-neutral-950/20 hover:border-neutral-950">‹</a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="grid h-9 w-9 place-items-center border border-transparent text-neutral-400">{{ $element }}</li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="grid h-9 min-w-9 place-items-center border border-neutral-950 bg-neutral-950 px-1 font-mono text-sm font-bold text-white">{{ $page }}</li>
                        @else
                            <li>
                                <a href="{{ $url }}" class="grid h-9 min-w-9 place-items-center border border-neutral-950/20 px-1 font-mono text-sm hover:border-neutral-950">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid h-9 w-9 place-items-center border border-neutral-950/20 hover:border-neutral-950">›</a>
                </li>
            @else
                <li class="grid h-9 w-9 place-items-center border border-neutral-950/15 text-neutral-300">›</li>
            @endif
        </ul>
    </nav>
@endif
