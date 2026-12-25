@extends('layouts.public')

@section('title', $program['name'] . ' — Politeknik Negeri Banjarmasin')
@section('meta_description', $program['summary'])

@section('content')
    <x-public.breadcrumbs :items="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Program Studi', 'url' => route('study-programs.index')],
        ['label' => $program['name']],
    ]" />

    <x-public.page-header
        :eyebrow="$program['degree'] . ' • ' . $program['department']"
        :title="$program['name']"
        :description="$program['summary']"
    >
        <x-slot:actions>
            <a href="{{ route('study-programs.index') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-surface-glass/85 backdrop-blur-xl border border-surface-glass text-primary shadow-md hover:bg-surface-glass transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span class="font-label text-label-lg">Semua Program Studi</span>
            </a>
            <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-secondary text-on-secondary shadow-md hover:bg-secondary-hover transition-colors duration-150">
                <span class="font-label text-label-lg">Lowongan Magang</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
            </a>
        </x-slot:actions>
    </x-public.page-header>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-start">
        <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
            <article class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-lg text-primary">Tentang Program Studi</h2>
                <p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $program['description'] }}</p>
            </article>

            <article class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-lg text-primary">Mata Kuliah Inti</h2>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                    @foreach ($program['courses'] as $course)
                        <li class="flex items-start gap-gutter-sm p-gutter-md rounded-md bg-surface-glass/80 border border-surface-glass">
                            <span class="material-symbols-outlined text-primary text-title-lg mt-0.5" aria-hidden="true">menu_book</span>
                            <span class="font-body text-body-md text-on-surface-variant">{{ $course }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>

            <article class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-lg text-primary">Prospek Karier</h2>
                <div class="flex flex-wrap gap-gutter-sm">
                    @foreach ($program['careers'] as $career)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">
                            <span class="material-symbols-outlined text-label-md" aria-hidden="true">work</span>
                            {{ $career }}
                        </span>
                    @endforeach
                </div>
            </article>
        </div>

        <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
            <div class="p-gutter-lg rounded-lg bg-surface-glass/85 backdrop-blur-xl border border-surface-glass shadow-md flex flex-col gap-gutter-md">
                <h2 class="font-headline text-title-lg text-primary">Informasi Program</h2>
                <dl class="flex flex-col gap-gutter-sm">
                    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-outline-variant/50">
                        <dt class="font-label text-label-md text-on-surface-variant">Jenjang</dt>
                        <dd class="font-label text-label-lg text-primary">{{ $program['degree'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-outline-variant/50">
                        <dt class="font-label text-label-md text-on-surface-variant">Jurusan</dt>
                        <dd class="font-label text-label-md text-primary text-right">{{ $program['department'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-outline-variant/50">
                        <dt class="font-label text-label-md text-on-surface-variant">Akreditasi</dt>
                        <dd class="font-label text-label-md text-success text-right">{{ $program['accreditation'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-gutter-sm pb-gutter-sm border-b border-outline-variant/50">
                        <dt class="font-label text-label-md text-on-surface-variant">Masa Studi</dt>
                        <dd class="font-label text-label-md text-primary text-right">{{ $program['duration'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-gutter-sm">
                        <dt class="font-label text-label-md text-on-surface-variant">Beban Studi</dt>
                        <dd class="font-label text-label-md text-primary text-right">{{ $program['credits'] }}</dd>
                    </div>
                </dl>
            </div>

            <div class="p-gutter-lg rounded-lg bg-primary text-on-primary shadow-lg flex flex-col gap-gutter-sm">
                <h3 class="font-headline text-title-lg">Siap magang?</h3>
                <p class="font-body text-body-md text-primary-container">Jelajahi lowongan magang aktif dari mitra industri Poliban sesuai program studi Anda.</p>
                <a href="{{ route('internships.index') }}" class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-full bg-secondary text-on-secondary font-label text-label-md shadow-sm hover:bg-secondary-hover transition-colors duration-150">
                    Lihat Lowongan Magang
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
        </aside>
    </section>

    @if ($related->isNotEmpty())
        <section class="flex flex-col gap-gutter-lg">
            <x-public.section-heading
                eyebrow="Program Lainnya"
                title="Jelajahi Program Studi Serupa"
            />
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch" data-scroll-group>
                @foreach ($related as $item)
                    <x-public.program-card :program="$item" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
