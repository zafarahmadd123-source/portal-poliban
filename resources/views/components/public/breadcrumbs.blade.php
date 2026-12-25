@props(['items' => []])

<nav aria-label="Breadcrumb">
    <ol class="flex flex-wrap items-center gap-gutter-xs font-label text-label-md text-on-surface-variant">
        @foreach ($items as $item)
            <li class="inline-flex items-center gap-gutter-xs">
                @if (! empty($item['url']))
                    <a href="{{ $item['url'] }}" class="hover:text-primary transition-colors duration-150">{{ $item['label'] }}</a>
                    <span class="material-symbols-outlined text-label-md text-outline" aria-hidden="true">chevron_right</span>
                @else
                    <span class="text-primary" aria-current="page">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
