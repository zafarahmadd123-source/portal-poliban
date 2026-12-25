@props(['eyebrow' => null, 'title', 'description' => null, 'align' => 'left'])

<div class="flex flex-col gap-gutter-md md:flex-row md:items-end md:justify-between">
    <div class="{{ $align === 'center' ? 'mx-auto max-w-3xl text-center' : 'max-w-3xl' }}">
        @if ($eyebrow)
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container border border-secondary/30 font-label text-label-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-secondary" aria-hidden="true"></span>
                {{ $eyebrow }}
            </span>
        @endif
        <h2 class="mt-gutter-xs font-headline text-display-md-mobile md:text-display-md text-primary text-balance">{{ $title }}</h2>
        @if ($description)
            <p class="mt-gutter-sm font-body text-body-lg text-on-surface-variant text-pretty {{ $align === 'center' ? 'mx-auto' : '' }}">{{ $description }}</p>
        @endif
    </div>
    @isset($action)
        <div class="shrink-0">{{ $action }}</div>
    @endisset
</div>
