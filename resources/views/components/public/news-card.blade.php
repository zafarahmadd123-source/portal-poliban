@props(['post'])

<article class="group h-full p-gutter-lg rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-md hover:shadow-xl hover:-translate-y-0.5 transition-transform duration-150 ease-out flex flex-col justify-between gap-gutter-sm">
    <div class="flex flex-col gap-gutter-xs">
        <div class="flex flex-wrap items-center gap-gutter-sm font-label text-label-md text-on-surface-variant">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container">{{ $post['category'] }}</span>
            <span class="inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                {{ $post['published_at'] }}
            </span>
        </div>
        <h3 class="font-headline text-title-lg text-primary">
            <a href="{{ route('news.show', $post['slug']) }}" class="hover:underline decoration-secondary decoration-2 underline-offset-4 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary rounded-sm">
                {{ $post['title'] }}
            </a>
        </h3>
        <p class="font-body text-body-md text-on-surface-variant">{{ $post['excerpt'] }}</p>
    </div>
    <footer class="pt-gutter-sm border-t border-outline-variant/50 flex items-center justify-between gap-gutter-sm">
        <span class="font-label text-label-md text-on-surface-variant">{{ $post['author'] }}</span>
        <a href="{{ route('news.show', $post['slug']) }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:gap-2 transition-all duration-150" aria-label="Baca selengkapnya: {{ $post['title'] }}">
            Baca selengkapnya
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
    </footer>
</article>
