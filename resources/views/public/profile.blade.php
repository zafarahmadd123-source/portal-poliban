@extends('layouts.public')

@section('title', 'Profil Institusi — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Profil Politeknik Negeri Banjarmasin: visi, misi, gambaran umum institusi, dan komitmen pendidikan vokasi.')

@section('content')
    <x-public.page-header
        eyebrow="Profil Institusi"
        title="Mengenal Politeknik Negeri Banjarmasin"
        description="Perguruan tinggi vokasi negeri di Kalimantan Selatan yang berfokus pada pendidikan terapan, kemitraan industri, dan kesiapan kerja lulusan."
    />

    <section class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-stretch">
        <article class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col gap-gutter-md">
            <header class="flex items-center gap-gutter-sm">
                <span class="w-11 h-11 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
                </span>
                <h2 class="font-headline text-headline-lg text-primary">Visi</h2>
            </header>
            <p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $profile['vision'] }}</p>
        </article>

        <article class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col gap-gutter-md">
            <header class="flex items-center gap-gutter-sm">
                <span class="w-11 h-11 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">flag</span>
                </span>
                <h2 class="font-headline text-headline-lg text-primary">Misi</h2>
            </header>
            <ol class="flex flex-col gap-gutter-sm">
                @foreach ($profile['missions'] as $index => $mission)
                    <li class="flex items-start gap-gutter-sm">
                        <span class="w-6 h-6 rounded-full bg-secondary text-on-secondary font-label text-label-md flex items-center justify-center shrink-0 tabular-nums">{{ $index + 1 }}</span>
                        <span class="font-body text-body-md text-on-surface-variant">{{ $mission }}</span>
                    </li>
                @endforeach
            </ol>
        </article>
    </section>

    <section class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <div class="lg:col-span-5 overflow-hidden rounded-lg">
            <img src="{{ asset('images/hero_kampus_poliban.jpg') }}" alt="Gedung kampus Politeknik Negeri Banjarmasin" class="w-full h-80 object-cover rounded-lg">
        </div>
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <x-public.section-heading
                eyebrow="Gambaran Umum"
                title="Pendidikan Vokasi yang Terhubung dengan Industri"
            />
            @foreach ($profile['overview'] as $paragraph)
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $paragraph }}</p>
            @endforeach
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md pt-gutter-xs">
                @foreach ($profile['quickFacts'] as $fact)
                    <div class="p-gutter-md rounded-md bg-surface-glass/80 border border-surface-glass">
                        <dt class="font-label text-label-md text-outline">{{ $fact['label'] }}</dt>
                        <dd class="mt-1 font-title text-title-md text-primary">{{ $fact['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg grid grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
        @foreach ($stats as $stat)
            <div class="flex flex-col">
                <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stat['value'] }}</span>
                <span class="font-label text-label-md text-on-surface-variant">{{ $stat['label'] }}</span>
            </div>
        @endforeach
    </section>
@endsection
