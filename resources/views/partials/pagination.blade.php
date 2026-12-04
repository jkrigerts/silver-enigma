@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Lapas">
        @if ($paginator->onFirstPage())
            <span class="pagination__link is-disabled">← Iepriekšējā</span>
        @else
            <a class="pagination__link" href="{{ $paginator->previousPageUrl() }}">← Iepriekšējā</a>
        @endif

        <span class="pagination__info">{{ $paginator->currentPage() }}. lapa no {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="pagination__link" href="{{ $paginator->nextPageUrl() }}">Nākamā →</a>
        @else
            <span class="pagination__link is-disabled">Nākamā →</span>
        @endif
    </nav>
@endif
