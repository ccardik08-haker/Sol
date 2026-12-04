@if($paginator->hasPages())
    <nav class="pagination" aria-label="Постраничная навигация">
        @if($paginator->onFirstPage())
            <span class="page-link disabled">← Назад</span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}">← Назад</a>
        @endif

        @foreach($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
            @if($page === $paginator->currentPage())
                <span class="page-link active">{{ $page }}</span>
            @else
                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}">Вперёд →</a>
        @else
            <span class="page-link disabled">Вперёд →</span>
        @endif
    </nav>
@endif
