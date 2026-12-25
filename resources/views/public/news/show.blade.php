@extends('layouts.public')

@section('title', $post['title'] . ' — Politeknik Negeri Banjarmasin')
@section('meta_description', $post['excerpt'])

@section('content')
    <x-public.breadcrumbs :items="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Berita', 'url' => route('news.index')],
        ['label' => $post['title']],
    ]" />

    <article class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-xl flex flex-col gap-gutter-lg">
        <header class="flex flex-col gap-gutter-md">
            <div class="flex flex-wrap items-center gap-gutter-sm font-label text-label-md text-on-surface-variant">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container">{{ $post['category'] }}</span>
                <span class="inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">calendar_month</span>
                    {{ $post['published_at'] }}
                </span>
                <span class="inline-flex items-center gap-1">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">person</span>
                    {{ $post['author'] }}
                </span>
            </div>
            <h1 class="font-headline text-display-md-mobile md:text-display-md text-primary text-balance">{{ $post['title'] }}</h1>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $post['excerpt'] }}</p>
        </header>

        @if ($post['image'])
            <img src="{{ $post['image'] }}" alt="{{ $post['image_alt'] ?? $post['title'] }}" class="w-full max-h-[420px] object-cover rounded-lg border border-surface-glass shadow-md">
        @endif

        <div class="flex flex-col gap-gutter-md max-w-prose">
            @foreach ($post['content'] as $paragraph)
                <p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $paragraph }}</p>
            @endforeach
        </div>

        <footer class="pt-gutter-md border-t border-outline-variant/50 flex flex-wrap items-center justify-between gap-gutter-sm">
            <span class="font-label text-label-md text-on-surface-variant">Ditulis oleh {{ $post['author'] }}</span>
            <a href="{{ route('news.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 backdrop-blur-xl border border-surface-glass text-primary shadow-sm hover:bg-surface-glass transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span class="font-label text-label-lg">Kembali ke daftar berita</span>
            </a>
        </footer>
    </article>

    @if ($related->isNotEmpty())
        <section class="flex flex-col gap-gutter-lg">
            <x-public.section-heading
                eyebrow="Berita Lainnya"
                title="Baca Juga"
            />
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($related as $item)
                    <x-public.news-card :post="$item" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
