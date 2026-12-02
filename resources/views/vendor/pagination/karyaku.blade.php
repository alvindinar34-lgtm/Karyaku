@if ($paginator->hasPages())
<nav class="pager" aria-label="Halaman">
    @if ($paginator->onFirstPage())<span class="off">&larr; Sebelumnya</span>@else<a href="{{ $paginator->previousPageUrl() }}">&larr; Sebelumnya</a>@endif
    <span class="num">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
    @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">Berikutnya &rarr;</a>@else<span class="off">Berikutnya &rarr;</span>@endif
</nav>
@endif
