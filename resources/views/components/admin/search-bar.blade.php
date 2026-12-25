@props(['action', 'search' => '', 'placeholder' => 'Cari data...', 'resetUrl' => null])

<form method="GET" action="{{ $action }}" role="search" class="p-gutter-md rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-md flex flex-col md:flex-row md:items-end gap-gutter-sm">
    <div class="relative flex-1">
        <label for="admin-search" class="sr-only">Cari</label>
        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline text-title-lg" aria-hidden="true">search</span>
        <input
            id="admin-search"
            name="q"
            type="search"
            value="{{ $search }}"
            placeholder="{{ $placeholder }}"
            class="w-full pl-12 pr-gutter-md py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 font-body text-body-md text-on-surface placeholder:text-outline"
        >
    </div>
    {{ $slot }}
    <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
        Cari
    </button>
    @if ($search !== '' || count(request()->except('q')) > 0)
        <a href="{{ $resetUrl ?? $action }}" class="inline-flex items-center justify-center px-gutter-md py-2.5 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
            Reset
        </a>
    @endif
</form>
