@extends('layouts.public')

@section('title', 'Lowongan Magang — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Katalog lowongan magang aktif dari mitra industri Politeknik Negeri Banjarmasin dengan filter mitra dan status.')

@section('content')
    <x-public.page-header
        eyebrow="Karier & Magang"
        title="Lowongan Magang"
        description="Temukan kesempatan magang bersertifikat dari mitra industri Poliban. Gunakan filter mitra dan status untuk mempersempit pilihan sesuai minat dan program studi Anda."
    />

    <section class="flex flex-col gap-gutter-lg">
        <form method="GET" action="{{ route('internships.index') }}" class="p-gutter-lg rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
            <div class="md:col-span-5">
                <label for="filter-partner" class="block font-label text-label-md text-on-surface-variant mb-gutter-xs">Mitra Industri</label>
                <select id="filter-partner" name="partner" class="w-full px-gutter-md py-2.5 rounded-md bg-surface-glass/85 border border-surface-glass focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 font-body text-body-md text-on-surface">
                    <option value="">Semua mitra</option>
                    @foreach ($partners as $partner)
                        <option value="{{ $partner['slug'] }}" @selected($filters['partner'] === $partner['slug'])>{{ $partner['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-4">
                <label for="filter-status" class="block font-label text-label-md text-on-surface-variant mb-gutter-xs">Status Lowongan</label>
                <select id="filter-status" name="status" class="w-full px-gutter-md py-2.5 rounded-md bg-surface-glass/85 border border-surface-glass focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 font-body text-body-md text-on-surface">
                    @foreach ($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3 flex flex-wrap gap-gutter-sm">
                <button type="submit" class="inline-flex flex-1 items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">filter_alt</span>
                    Terapkan
                </button>
                @if ($filters['partner'] !== '' || $filters['status'] !== 'aktif')
                    <a href="{{ route('internships.index') }}" class="inline-flex items-center justify-center px-gutter-md py-2.5 rounded-full bg-surface-glass/85 backdrop-blur-xl border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
            <p class="font-body text-body-md text-on-surface-variant">
                Menampilkan <span class="font-label text-label-md text-primary">{{ $internships->count() }}</span> lowongan
                @if ($filters['status'] !== 'semua')
                    berstatus <span class="font-label text-label-md text-primary">{{ strtolower($statusOptions[$filters['status']]) }}</span>
                @endif
                @if ($filters['partner'] !== '')
                    dari mitra terpilih
                @endif
            </p>
            <div class="flex flex-wrap items-center gap-gutter-sm">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success/10 text-success border border-success/20 font-label text-label-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-success" aria-hidden="true"></span>
                    {{ $activeCount }} aktif
                </span>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-on-surface-variant border border-outline-variant font-label text-label-sm">
                    {{ $closedCount }} ditutup
                </span>
            </div>
        </div>

        @if ($internships->isEmpty())
            <div class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col items-center text-center gap-gutter-md">
                <span class="w-16 h-16 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-display-md" aria-hidden="true">work_off</span>
                </span>
                <div>
                    <h2 class="font-headline text-headline-md text-primary">Belum ada lowongan sesuai filter</h2>
                    <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Coba pilih mitra lain atau tampilkan semua status lowongan yang tersedia.</p>
                </div>
                <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                    Tampilkan lowongan aktif
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch" data-scroll-group>
                @foreach ($internships as $internship)
                    <x-public.internship-card :internship="$internship" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
