@extends('layouts.public')

@section('title', 'Berita & Pengumuman — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Berita, prestasi, pengumuman akademik, dan informasi kegiatan Politeknik Negeri Banjarmasin.')

@section('content')
    <x-public.page-header
        eyebrow="Informasi Kampus"
        title="Berita & Pengumuman"
        description="Ikuti kabar terbaru seputar akademik, kemahasiswaan, prestasi, kerja sama industri, dan layanan kampus Politeknik Negeri Banjarmasin."
    />

    <section class="flex flex-col gap-gutter-lg">
        <form method="GET" action="{{ route('news.index') }}" role="search" class="p-gutter-md rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col sm:flex-row gap-gutter-sm">
            <div class="relative flex-1">
                <label for="news-search" class="sr-only">Cari berita</label>
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline text-title-lg" aria-hidden="true">search</span>
                <input
                    id="news-search"
                    name="q"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Cari berita, pengumuman, atau topik..."
                    class="w-full pl-12 pr-gutter-md py-3 rounded-full bg-surface-glass/85 border border-surface-glass focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20 font-body text-body-md text-on-surface placeholder:text-outline"
                >
            </div>
            <button type="submit" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-3 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                Cari
            </button>
            @if ($search !== '')
                <a href="{{ route('news.index') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-3 rounded-full bg-surface-glass/85 backdrop-blur-xl border border-surface-glass text-primary font-label text-label-lg shadow-sm hover:bg-surface-glass transition-colors duration-150">
                    Reset
                </a>
            @endif
        </form>

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-gutter-sm">
            <p class="font-body text-body-md text-on-surface-variant">
                @if ($posts->total() > 0)
                    Menampilkan {{ $posts->firstItem() }}–{{ $posts->lastItem() }} dari {{ $posts->total() }} berita
                @else
                    0 berita ditemukan
                @endif
                @if ($search !== '')
                    untuk pencarian “<span class="font-label text-label-md text-primary">{{ $search }}</span>”
                @endif
            </p>
            @if ($search !== '')
                <span class="inline-flex items-center gap-1.5 self-start px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
                    <span class="material-symbols-outlined text-label-md" aria-hidden="true">filter_alt</span>
                    Pencarian aktif
                </span>
            @endif
        </div>

        @if ($posts->isEmpty())
            <div class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex flex-col items-center text-center gap-gutter-md">
                <span class="w-16 h-16 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-display-md" aria-hidden="true">search_off</span>
                </span>
                <div>
                    <h2 class="font-headline text-headline-md text-primary">Berita tidak ditemukan</h2>
                    <p class="mt-gutter-xs font-body text-body-md text-on-surface-variant">Coba gunakan kata kunci lain atau kembalikan pencarian ke semua berita.</p>
                </div>
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-md hover:bg-primary-hover transition-colors duration-150">
                    Lihat semua berita
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                @foreach ($posts as $post)
                    <x-public.news-card :post="$post" />
                @endforeach
            </div>

            <x-public.pagination :paginator="$posts" />
        @endif
    </section>
@endsection
