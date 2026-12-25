@props(['title', 'description' => null])

<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-gutter-md">
    <div class="flex flex-col gap-gutter-xs">
        <h1 class="font-headline text-display-md-mobile md:text-display-md text-primary">{{ $title }}</h1>
        @if ($description)
            <p class="font-body text-body-lg text-on-surface-variant max-w-3xl">{{ $description }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-gutter-sm shrink-0">{{ $actions }}</div>
    @endisset
</div>
