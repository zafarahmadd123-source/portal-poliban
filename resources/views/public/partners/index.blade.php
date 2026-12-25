@extends('layouts.public')

@section('title', 'Mitra Industri — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Daftar mitra industri Politeknik Negeri Banjarmasin beserta bidang usaha, deskripsi, dan tautan resmi.')

@section('content')
    <x-public.page-header
        eyebrow="Kemitraan Industri"
        title="Mitra Industri Poliban"
        description="Jaringan perusahaan dan institusi yang berkolaborasi dalam pembelajaran vokasi, proyek terapan, sertifikasi kompetensi, dan program magang mahasiswa."
    />

    <section class="flex flex-col gap-gutter-lg">
        <x-public.section-heading
            :title="'Mitra Industri Terdaftar (' . $partners->count() . ')'"
            :description="'Terdapat ' . $activeCount . ' mitra aktif dari berbagai sektor industri yang siap berkolaborasi dengan sivitas akademika Poliban.'"
        />

        <div class="flex flex-wrap gap-gutter-sm">
            @foreach ($industries as $industry)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-sm font-label text-label-md text-on-surface-variant">
                    <span class="material-symbols-outlined text-label-md text-secondary" aria-hidden="true">sell</span>
                    {{ $industry }}
                </span>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($partners as $partner)
                <x-public.partner-card :partner="$partner" />
            @endforeach
        </div>
    </section>
@endsection
