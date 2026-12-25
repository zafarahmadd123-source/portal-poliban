@props(['eyebrow' => null, 'title', 'description' => null])

<section class="relative overflow-hidden rounded-xl bg-primary text-on-primary shadow-xl p-gutter-xl lg:p-section">
    <div aria-hidden="true" class="absolute inset-0 bg-linear-to-br from-primary via-primary to-primary-hover"></div>
    <div aria-hidden="true" class="absolute -right-16 -top-16 w-64 h-64 rounded-full bg-secondary/20 blur-3xl"></div>
    <div aria-hidden="true" class="absolute -left-12 -bottom-20 w-56 h-56 rounded-full bg-primary-container/20 blur-3xl"></div>

    <div class="relative z-10 flex flex-col gap-gutter-md max-w-3xl">
        @if ($eyebrow)
            <span class="self-start inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-secondary-container text-on-secondary-container border border-secondary/30 shadow-sm">
                <span class="material-symbols-outlined text-label-md" aria-hidden="true">workspace_premium</span>
                <span class="font-label text-label-sm">{{ $eyebrow }}</span>
            </span>
        @endif
        <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-primary text-balance">{{ $title }}</h1>
        @if ($description)
            <p class="font-body text-body-lg text-primary-container text-pretty">{{ $description }}</p>
        @endif
        @isset($actions)
            <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">{{ $actions }}</div>
        @endisset
    </div>
</section>
