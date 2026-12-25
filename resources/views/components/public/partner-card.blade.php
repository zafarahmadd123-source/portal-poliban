@props(['partner'])

@php
    $words = preg_split('/\s+/', trim($partner['name'])) ?: [];
    $words = array_values(array_filter($words, fn ($word) => ! in_array(strtoupper($word), ['PT', 'CV', 'PERSERO'], true)));
    $monogram = strtoupper(mb_substr($words[0] ?? 'M', 0, 1) . mb_substr($words[1] ?? '', 0, 1));
@endphp

<article class="h-full p-gutter-lg rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-transform duration-150 ease-out flex flex-col gap-gutter-md">
    <header class="flex items-start justify-between gap-gutter-sm">
        <div class="flex items-center gap-gutter-sm">
            @if ($partner['logo'])
                <img src="{{ $partner['logo'] }}" alt="Logo {{ $partner['name'] }}" class="w-12 h-12 rounded-full object-contain bg-surface-glass p-1 border border-surface-glass shadow-sm shrink-0">
            @else
                <span class="w-12 h-12 rounded-full bg-primary-container text-on-primary-container font-headline text-title-lg flex items-center justify-center border border-surface-glass shadow-sm shrink-0" aria-hidden="true">{{ $monogram }}</span>
            @endif
            <div>
                <h3 class="font-headline text-title-lg text-primary">{{ $partner['name'] }}</h3>
                <p class="font-label text-label-md text-on-surface-variant">{{ $partner['industry'] }}</p>
            </div>
        </div>
        @if ($partner['is_active'])
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success/10 text-success border border-success/20 font-label text-label-sm shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-success" aria-hidden="true"></span>
                Aktif
            </span>
        @endif
    </header>

    <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $partner['description'] }}</p>

    <footer class="mt-auto pt-gutter-sm border-t border-outline-variant/50 flex items-center justify-between gap-gutter-sm">
        <span class="inline-flex items-center gap-1 font-label text-label-md text-outline">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">factory</span>
            Mitra Industri
        </span>
        @if ($partner['website'])
            <a href="{{ $partner['website'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
                Kunjungi situs
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
            </a>
        @endif
    </footer>
</article>
