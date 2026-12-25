@props(['paginator'])

@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $start = max(1, $current - 2);
        $end = min($last, $current + 2);
        $pages = $paginator->getUrlRange($start, $end);
        $base = 'inline-flex items-center justify-center min-w-10 h-10 px-gutter-sm rounded-full font-label text-label-lg transition-colors duration-150';
    @endphp

    <nav aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-center gap-gutter-xs pt-gutter-md">
        @if ($paginator->onFirstPage())
            <span class="{{ $base }} bg-surface-container-low/60 text-outline cursor-not-allowed" aria-disabled="true">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
                <span class="sr-only">Halaman sebelumnya</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $base }} bg-surface-glass/80 backdrop-blur-xl border border-surface-glass text-primary shadow-sm hover:bg-surface-glass" aria-label="Halaman sebelumnya">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_left</span>
            </a>
        @endif

        @foreach ($pages as $page => $url)
            @if ($page === $current)
                <span aria-current="page" class="{{ $base }} bg-primary text-on-primary shadow-sm">{{ $page }}</span>
            @else
                <a href="{{ $url }}" class="{{ $base }} bg-surface-glass/80 backdrop-blur-xl border border-surface-glass text-on-surface-variant hover:text-primary hover:bg-surface-glass" aria-label="Halaman {{ $page }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $base }} bg-surface-glass/80 backdrop-blur-xl border border-surface-glass text-primary shadow-sm hover:bg-surface-glass" aria-label="Halaman berikutnya">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
            </a>
        @else
            <span class="{{ $base }} bg-surface-container-low/60 text-outline cursor-not-allowed" aria-disabled="true">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                <span class="sr-only">Halaman berikutnya</span>
            </span>
        @endif
    </nav>
@endif
