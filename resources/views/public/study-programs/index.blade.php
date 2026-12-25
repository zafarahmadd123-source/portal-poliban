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

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($programs as $program)
                <x-public.program-card :program="$program" />
            @endforeach
        </div>
    </section>
@endsection
