@if ($paginator->hasPages())
    <nav class="gestion-pagination" aria-label="{{ $paginationLabel ?? 'Pages' }}">
        @if ($paginator->previousPageUrl())
            <a class="gestion-button gestion-button-neutral" href="{{ $paginator->previousPageUrl() }}">Précédente</a>
        @endif
        <span>Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}</span>
        @if ($paginator->nextPageUrl())
            <a class="gestion-button gestion-button-neutral" href="{{ $paginator->nextPageUrl() }}">Suivante</a>
        @endif
    </nav>
@endif
