@extends('layouts.public')

@section('title', 'Program Studi — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Daftar program studi jenjang D3 dan D4 terapan di Politeknik Negeri Banjarmasin.')

@section('content')
    <x-public.page-header
        eyebrow="Akademik"
        title="Program Studi Vokasi"
        description="Pilih program studi jenjang D3 dan D4 terapan yang dirancang bersama industri untuk membangun kompetensi kerja yang relevan."
    />

    <section class="flex flex-col gap-gutter-lg">
        <x-public.section-heading
            :title="'Tersedia ' . $programs->count() . ' Program Studi'"
            description="Seluruh program studi menekankan praktik laboratorium, proyek industri, dan sertifikasi kompetensi."
        />

        <div class="flex flex-wrap gap-gutter-sm">
            @foreach ($departments as $department)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-sm font-label text-label-md text-on-surface-variant">
                    <span class="material-symbols-outlined text-label-md text-primary" aria-hidden="true">account_tree</span>
                    {{ $department }}
                </span>
            @endforeach
        </div>

        @php
            $programGroups = $programs->groupBy('department');
        @endphp

        <div class="flex flex-col gap-gutter-lg">
            @foreach ($programGroups as $department => $programsInDepartment)
                <div class="liquid-glass p-4 sm:p-gutter-lg flex flex-col gap-4" data-scroll-group>
                    <header class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="font-label text-label-sm uppercase tracking-wide text-secondary">{{ $programsInDepartment->count() }} Program Studi</p>
                            <h2 class="font-headline text-title-lg text-primary">{{ $department }}</h2>
                        </div>
                        <span class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">account_tree</span>
                        </span>
                    </header>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 items-stretch">
                        @foreach ($programsInDepartment as $program)
                            <x-public.program-card :program="$program" />
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
