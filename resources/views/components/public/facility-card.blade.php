@props(['facility'])

<article class="h-full flex flex-col overflow-hidden rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg hover:shadow-xl transition-shadow duration-150">
    @if ($facility['image'])
        <div class="relative h-44 overflow-hidden">
            <img src="{{ $facility['image'] }}" alt="{{ $facility['image_alt'] ?? $facility['name'] }}" class="w-full h-full object-cover">
            <div aria-hidden="true" class="absolute inset-0 bg-linear-to-t from-primary/70 via-primary/10 to-transparent"></div>
            <span class="absolute top-3 left-3 inline-flex items-center px-2.5 py-1 rounded-full bg-secondary-container text-on-secondary-container border border-secondary/30 font-label text-label-sm shadow-sm">{{ $facility['category'] }}</span>
        </div>
    @endif

    <div class="p-gutter-lg flex flex-col gap-gutter-sm flex-1">
        <header class="flex items-start justify-between gap-gutter-sm">
            <div>
                <h3 class="font-headline text-title-lg text-primary">{{ $facility['name'] }}</h3>
                @if (! $facility['image'])
                    <p class="mt-0.5 font-label text-label-md text-on-surface-variant">{{ $facility['category'] }}</p>
                @endif
            </div>
            <span class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $facility['icon'] }}</span>
            </span>
        </header>

        <p class="font-body text-body-md text-on-surface-variant">{{ $facility['description'] }}</p>

        <dl class="mt-auto pt-gutter-sm border-t border-outline-variant/50 grid grid-cols-2 gap-gutter-sm font-body text-body-md">
            <div>
                <dt class="font-label text-label-sm text-outline">Kapasitas</dt>
                <dd class="text-on-surface-variant">{{ $facility['capacity'] }}</dd>
            </div>
            <div>
                <dt class="font-label text-label-sm text-outline">Lokasi</dt>
                <dd class="text-on-surface-variant">{{ $facility['location'] }}</dd>
            </div>
        </dl>
    </div>
</article>
