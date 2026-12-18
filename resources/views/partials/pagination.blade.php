{{-- Accessible pagination. --}}
@if ($paginator->hasPages())
    <nav class="flex items-center justify-between gap-4" aria-label="Pagination">
        @if ($paginator->onFirstPage())
            <span class="btn btn-outline btn-sm opacity-40" aria-disabled="true">Previous</span>
        @else
            <a class="btn btn-outline btn-sm" href="{{ $paginator->previousPageUrl() }}" rel="prev">Previous</a>
        @endif
        <ol class="flex flex-wrap gap-1 font-mono text-sm">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="px-2 py-2 text-muted" aria-hidden="true">{{ $element }}</li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span class="grid size-10 place-items-center rounded-full bg-ink text-stone-light" aria-current="page">{{ $page }}</span>
                            @else
                                <a class="grid size-10 place-items-center rounded-full hover:bg-surface" href="{{ $url }}" aria-label="Page {{ $page }}">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
        </ol>
        @if ($paginator->hasMorePages())
            <a class="btn btn-outline btn-sm" href="{{ $paginator->nextPageUrl() }}" rel="next">Next</a>
        @else
            <span class="btn btn-outline btn-sm opacity-40" aria-disabled="true">Next</span>
        @endif
    </nav>
@endif
