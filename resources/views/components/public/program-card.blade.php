@props(['program'])

<article class="h-full p-gutter-lg rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-transform duration-150 ease-out flex flex-col justify-between gap-gutter-md">
    <header class="flex items-start justify-between gap-gutter-sm">
        <div>
            <h3 class="font-headline text-title-lg text-primary">
                <a href="{{ route('study-programs.show', $program['slug']) }}" class="hover:underline decoration-secondary decoration-2 underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary rounded-sm">
                    {{ $program['name'] }}
                </a>
            </h3>
            <p class="mt-0.5 font-label text-label-md text-on-surface-variant">{{ $program['department'] }} • {{ $program['degree'] }}</p>
        </div>
        <span class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 {{ $program['icon_tone'] === 'secondary' ? 'bg-secondary-container text-on-secondary-container' : 'bg-primary-container text-on-primary-container' }}">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $program['icon'] }}</span>
        </span>
    </header>

    <p class="font-body text-body-md text-on-surface-variant">{{ $program['summary'] }}</p>

    <footer class="pt-gutter-sm border-t border-outline-variant/50 flex items-center justify-between gap-gutter-sm">
        <span class="inline-flex items-center gap-1 font-label text-label-md text-primary">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified</span>
            Akreditasi {{ $program['accreditation'] }}
        </span>
        <a href="{{ route('study-programs.show', $program['slug']) }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:gap-2 transition-all duration-150" aria-label="Lihat detail {{ $program['name'] }}">
            Detail
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
    </footer>
</article>
