@extends('layouts.public')

@section('title', $internship['title'] . ' — Lowongan Magang Politeknik Negeri Banjarmasin')
@section('meta_description', $internship['description'])

@section('content')
    <x-public.breadcrumbs :items="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Lowongan Magang', 'url' => route('internships.index')],
        ['label' => $internship['title']],
    ]" />

    <article class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-8 flex flex-col gap-gutter-lg">
            <header class="flex flex-col gap-gutter-md">
                <div class="flex flex-wrap items-center gap-gutter-sm">
                    @if ($internship['status'] === 'aktif')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success text-on-success font-label text-label-sm">
                            <span class="material-symbols-outlined text-label-md" aria-hidden="true">check_circle</span>
                            Lowongan Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant border border-outline-variant font-label text-label-sm">
                            <span class="material-symbols-outlined text-label-md" aria-hidden="true">block</span>
                            Pendaftaran Ditutup
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
                        <span class="material-symbols-outlined text-label-md" aria-hidden="true">factory</span>
                        {{ $internship['partner']['industry'] ?? 'Mitra Industri' }}
                    </span>
                </div>

                <h1 class="font-headline text-display-md-mobile md:text-display-md text-primary text-balance">{{ $internship['title'] }}</h1>
                <p class="font-title text-title-md text-on-surface-variant">{{ $internship['partner']['name'] ?? 'Mitra Industri' }}</p>
                <p class="font-body text-body-lg text-on-surface-variant text-pretty">{{ $internship['description'] }}</p>
            </header>

            <section class="flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md text-primary">Persyaratan</h2>
                <ul class="flex flex-col gap-gutter-sm">
                    @foreach ($internship['requirements'] as $requirement)
                        <li class="flex items-start gap-gutter-sm">
                            <span class="material-symbols-outlined text-success text-title-lg mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-md text-on-surface-variant">{{ $requirement }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="flex flex-col gap-gutter-md">
                <h2 class="font-headline text-headline-md text-primary">Cara Melamar</h2>
                <p class="font-body text-body-md text-on-surface-variant">
                    Ajukan lamaran melalui kanal resmi mitra industri sebelum batas pendaftaran berakhir. Pastikan CV, portofolio, dan dokumen pendukung telah disiapkan dengan lengkap.
                </p>
                @if ($internship['status'] === 'aktif')
                    <div class="flex flex-wrap items-center gap-gutter-sm">
                        <a href="{{ $internship['apply_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary shadow-md hover:bg-primary-hover transition-colors duration-150">
                            <span class="font-label text-label-lg">Lamar melalui mitra</span>
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
                        </a>
                        <a href="{{ route('internships.index') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-3 rounded-full bg-surface-glass/85 backdrop-blur-xl border border-surface-glass text-primary shadow-sm hover:bg-surface-glass transition-colors duration-150">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                            <span class="font-label text-label-lg">Lowongan lain</span>
                        </a>
                    </div>
                @else
                    <div class="p-gutter-md rounded-md bg-surface-container/70 border border-outline-variant flex items-start gap-gutter-sm">
                        <span class="material-symbols-outlined text-warning text-title-lg mt-0.5" aria-hidden="true">info</span>
                        <p class="font-body text-body-md text-on-surface-variant">
                            Pendaftaran untuk lowongan ini telah ditutup. Silakan lihat lowongan magang aktif lainnya yang masih tersedia.
                        </p>
                    </div>
                    <a href="{{ route('internships.index') }}" class="self-start inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary shadow-md hover:bg-primary-hover transition-colors duration-150">
                        <span class="font-label text-label-lg">Lihat lowongan aktif</span>
                    </a>
                @endif
            </section>
        </div>

        <aside class="lg:col-span-4 flex flex-col gap-gutter-md">
            <div class="p-gutter-lg rounded-lg bg-surface-glass/85 backdrop-blur-xl border border-surface-glass shadow-md flex flex-col gap-gutter-md">
                <h2 class="font-headline text-title-lg text-primary">Ringkasan Lowongan</h2>
                <dl class="flex flex-col gap-gutter-sm">
                    <div class="flex items-start justify-between gap-gutter-sm pb-gutter-sm border-b border-outline-variant/50">
                        <dt class="font-label text-label-md text-on-surface-variant">Mitra</dt>
                        <dd class="font-label text-label-md text-primary text-right">{{ $internship['partner']['name'] ?? '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-gutter-sm pb-gutter-sm border-b border-outline-variant/50">
                        <dt class="font-label text-label-md text-on-surface-variant">Bidang Usaha</dt>
                        <dd class="font-label text-label-md text-primary text-right">{{ $internship['partner']['industry'] ?? '-' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-gutter-sm pb-gutter-sm border-b border-outline-variant/50">
                        <dt class="font-label text-label-md text-on-surface-variant">Lokasi</dt>
                        <dd class="font-label text-label-md text-primary text-right">{{ $internship['location'] }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-gutter-sm pb-gutter-sm border-b border-outline-variant/50">
                        <dt class="font-label text-label-md text-on-surface-variant">Durasi</dt>
                        <dd class="font-label text-label-md text-primary text-right">{{ $internship['duration'] }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-gutter-sm pb-gutter-sm border-b border-outline-variant/50">
                        <dt class="font-label text-label-md text-on-surface-variant">Batas Pendaftaran</dt>
                        <dd class="font-label text-label-md text-primary text-right">{{ $internship['deadline'] }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-gutter-sm">
                        <dt class="font-label text-label-md text-on-surface-variant">Kuota</dt>
                        <dd class="font-label text-label-md text-primary text-right">{{ $internship['quota'] }} mahasiswa</dd>
                    </div>
                </dl>
            </div>

            <div class="p-gutter-lg rounded-lg bg-primary text-on-primary shadow-lg flex flex-col gap-gutter-sm">
                <h3 class="font-headline text-title-lg">Tertarik bergabung?</h3>
                <p class="font-body text-body-md text-primary-container">Siapkan CV dan portofolio terbaik Anda, lalu ajukan lamaran sebelum batas pendaftaran.</p>
                @if ($internship['status'] === 'aktif')
                    <a href="{{ $internship['apply_url'] }}" target="_blank" rel="noopener noreferrer" class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-full bg-secondary text-on-secondary font-label text-label-md shadow-sm hover:bg-secondary-hover transition-colors duration-150">
                        Lamar sekarang
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                @else
                    <span class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-full bg-white/10 text-primary-container font-label text-label-md border border-white/20">
                        Pendaftaran ditutup
                    </span>
                @endif
            </div>
        </aside>
    </article>

    @if ($related->isNotEmpty())
        <section class="flex flex-col gap-gutter-lg">
            <x-public.section-heading
                eyebrow="Lowongan Lainnya"
                title="Peluang Magang Aktif Lainnya"
            />
            <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($related as $item)
                    <x-public.internship-card :internship="$item" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
