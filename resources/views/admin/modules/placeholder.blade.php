@extends('layouts.admin')

@section('title', $module['title'] . ' — Portal Admin Politeknik Negeri Banjarmasin')

@section('content')
    <header class="flex flex-col gap-gutter-sm">
        <span class="self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container border border-secondary/30 font-label text-label-sm">
            <span class="material-symbols-outlined text-label-md" aria-hidden="true">{{ $module['icon'] }}</span>
            Akses: {{ $module['access'] }}
        </span>
        <h1 class="font-headline text-display-md-mobile md:text-display-md text-primary">{{ $module['title'] }}</h1>
        <p class="font-body text-body-lg text-on-surface-variant">{{ $module['description'] }}</p>
    </header>

    <section class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col items-center text-center gap-gutter-md">
        <span class="w-16 h-16 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center">
            <span class="material-symbols-outlined text-display-md" aria-hidden="true">{{ $module['icon'] }}</span>
        </span>
        <div class="max-w-xl">
            <h2 class="font-headline text-headline-md text-primary">Halaman modul siap dikembangkan</h2>
            <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">
                Modul ini telah dilindungi middleware role dan Policy. Fitur CRUD lengkap akan ditambahkan pada tahap pengembangan berikutnya.
            </p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
            Kembali ke dashboard
        </a>
    </section>
@endsection
