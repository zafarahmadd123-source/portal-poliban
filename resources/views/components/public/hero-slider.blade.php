@props(['slides' => [], 'metrics' => []])

<section
    x-data="heroSlider(@js($slides))"
    @mouseenter="stop()"
    @mouseleave="start()"
    @focusin="stop()"
    @focusout="start()"
    aria-label="Sorotan utama Politeknik Negeri Banjarmasin"
    class="relative w-full max-w-7xl mx-auto"
>
    <div class="relative rounded-xl overflow-hidden shadow-xl grid">
        @foreach ($slides as $index => $slide)
            <div
                x-show="active === {{ $index }}"
                @if ($index !== 0) style="display: none;" @endif
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                class="relative [grid-area:1/1] flex items-end min-h-[460px] md:min-h-[520px]"
            >
                <img src="{{ $slide['image'] }}" alt="{{ $slide['image_alt'] }}" class="absolute inset-0 w-full h-full object-cover">
                <div aria-hidden="true" class="absolute inset-0 bg-linear-to-r from-primary/95 via-primary/75 to-primary/25"></div>

                <div class="relative z-10 w-full p-gutter-xl lg:p-section grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-end">
                    <div class="lg:col-span-8 flex flex-col gap-gutter-md">
                        <span class="self-start inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-secondary-container text-on-secondary-container border border-secondary/30 shadow-sm">
                            <span class="material-symbols-outlined text-label-md" aria-hidden="true">workspace_premium</span>
                            <span class="font-label text-label-sm">{{ $slide['badge'] }}</span>
                        </span>

                        <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-primary text-balance">{{ $slide['title'] }}</h1>

                        <p class="font-body text-body-lg text-primary-container max-w-prose text-pretty">{{ $slide['description'] }}</p>

                        <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-xs">
                            <a href="{{ $slide['primary_button']['url'] }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-secondary text-on-secondary shadow-md hover:bg-secondary-hover transition-colors duration-150">
                                <span class="font-label text-label-lg">{{ $slide['primary_button']['label'] }}</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                            <a href="{{ $slide['secondary_button']['url'] }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-surface-glass/85 backdrop-blur-xl border border-surface-glass text-primary shadow-md hover:bg-surface-glass transition-colors duration-150">
                                <span class="font-label text-label-lg">{{ $slide['secondary_button']['label'] }}</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        @if (count($slides) > 1)
            <div class="absolute z-20 top-5 right-5 flex items-center gap-gutter-sm rounded-full bg-primary-hover/60 backdrop-blur-md border border-white/20 px-2 py-1.5">
                <button type="button" @click="prev()" aria-label="Slide sebelumnya" class="inline-flex items-center justify-center w-8 h-8 rounded-full text-on-primary hover:bg-white/10 transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_left</span>
                </button>
                <div class="flex items-center gap-1.5 px-1">
                    @foreach ($slides as $index => $slide)
                        <button
                            type="button"
                            @click="go({{ $index }})"
                            :aria-current="active === {{ $index }} ? 'true' : 'false'"
                            :class="active === {{ $index }} ? 'w-6 bg-secondary' : 'w-2 bg-white/60'"
                            class="h-2 rounded-full transition-all duration-150"
                            aria-label="Tampilkan slide {{ $index + 1 }}"
                        ></button>
                    @endforeach
                </div>
                <button type="button" @click="next()" aria-label="Slide berikutnya" class="inline-flex items-center justify-center w-8 h-8 rounded-full text-on-primary hover:bg-white/10 transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_right</span>
                </button>
            </div>
        @endif
    </div>

    @if (! empty($metrics))
        <div class="relative z-20 w-full max-w-5xl mx-auto -mt-6 px-gutter-md">
            <div class="liquid-glass bg-white/75 backdrop-blur-xl border border-white/80 rounded-xl shadow-xl p-4 grid grid-cols-2 lg:grid-cols-4 gap-3" data-scroll-group>
                @foreach ($metrics as $metric)
                    <a href="{{ $metric['url'] ?? '#' }}" data-scroll-item class="rounded-2xl border border-white/50 bg-white/45 p-4 shadow-sm flex items-center gap-3 hover:bg-white/70 transition-colors duration-150">
                        <span class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">{{ $metric['icon'] }}</span>
                        </span>
                        <span class="flex flex-col min-w-0">
                            <span class="font-headline text-headline-md text-primary tabular-nums truncate">{{ $metric['value'] }}</span>
                            <span class="font-label text-label-sm text-on-surface-variant">{{ $metric['label'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</section>
