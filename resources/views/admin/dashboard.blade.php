@extends('layouts.admin')

@section('title', 'Dashboard Admin — Politeknik Negeri Banjarmasin')

@section('content')
    @php
        $isAdmin = auth()->user()->isAdmin();
        $visibleStats = $isAdmin ? $stats : array_slice($stats, 0, 3);
        $moduleLinks = [
            ['label' => 'Berita & Pengumuman', 'route' => 'admin.posts.index', 'icon' => 'newspaper', 'description' => 'Kelola berita kampus dan pengumuman akademik.'],
            ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'icon' => 'campaign', 'description' => 'Kelola pengumuman yang tampil di portal publik.'],
            ['label' => 'Mitra Industri', 'route' => 'admin.partners.index', 'icon' => 'factory', 'description' => 'Kelola data mitra industri dan tautan resminya.'],
            ['label' => 'Lowongan Magang', 'route' => 'admin.internships.index', 'icon' => 'work', 'description' => 'Kelola lowongan magang dan persyaratannya.'],
        ];
        $adminModuleLinks = [
            ['label' => 'Pengguna', 'route' => 'admin.users.index', 'icon' => 'group', 'description' => 'Kelola akun admin dan editor.'],
            ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'icon' => 'school', 'description' => 'Kelola informasi program studi.'],
            ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'apartment', 'description' => 'Kelola fasilitas kampus.'],
            ['label' => 'Hero Slider', 'route' => 'admin.hero-slides.index', 'icon' => 'view_carousel', 'description' => 'Kelola slide beranda.'],
            ['label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'icon' => 'format_quote', 'description' => 'Kelola testimoni alumni.'],
            ['label' => 'Tautan Sistem', 'route' => 'admin.site-links.index', 'icon' => 'link', 'description' => 'Kelola tautan sistem informasi.'],
            ['label' => 'Visi & Misi', 'route' => 'admin.vision-mission.edit', 'icon' => 'flag', 'description' => 'Kelola visi, misi, dan gambaran umum institusi.'],
        ];
    @endphp

    <header class="flex flex-col gap-gutter-sm">
        <span class="self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container border border-secondary/30 font-label text-label-sm">
            <span class="material-symbols-outlined text-label-md" aria-hidden="true">dashboard</span>
            {{ $isAdmin ? 'Admin' : 'Editor' }}
        </span>
        <h1 class="font-headline text-display-md-mobile md:text-display-md text-primary">Dashboard</h1>
        <p class="font-body text-body-lg text-on-surface-variant">
            Selamat datang, <span class="font-title text-title-md text-primary">{{ auth()->user()->name }}</span>.
            @if ($isAdmin)
                Anda memiliki akses penuh untuk mengelola seluruh konten dan pengguna portal.
            @else
                Anda dapat mengelola berita, pengumuman, mitra industri, dan lowongan magang.
            @endif
        </p>
    </header>

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
        @foreach ($visibleStats as $stat)
            <article class="p-gutter-lg rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-md flex items-center justify-between gap-gutter-md">
                <div class="flex flex-col gap-1">
                    <span class="font-label text-label-md text-on-surface-variant">{{ $stat['label'] }}</span>
                    <span class="font-headline text-headline-lg text-primary tabular-nums">{{ $stat['value'] }}</span>
                </div>
                <span class="w-11 h-11 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $stat['icon'] }}</span>
                </span>
            </article>
        @endforeach
    </section>

    <section class="flex flex-col gap-gutter-md">
        <h2 class="font-headline text-headline-md text-primary">Modul Pengelolaan</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-md">
            @foreach ($moduleLinks as $module)
                <a href="{{ route($module['route']) }}" class="p-gutter-lg rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-md hover:shadow-xl hover:-translate-y-0.5 transition-transform duration-150 flex flex-col gap-gutter-sm">
                    <span class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $module['icon'] }}</span>
                    </span>
                    <span class="font-headline text-title-lg text-primary">{{ $module['label'] }}</span>
                    <span class="font-body text-body-md text-on-surface-variant">{{ $module['description'] }}</span>
                </a>
            @endforeach

            @if ($isAdmin)
                @foreach ($adminModuleLinks as $module)
                    <a href="{{ route($module['route']) }}" class="p-gutter-lg rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-md hover:shadow-xl hover:-translate-y-0.5 transition-transform duration-150 flex flex-col gap-gutter-sm">
                        <span class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $module['icon'] }}</span>
                        </span>
                        <span class="font-headline text-title-lg text-primary">{{ $module['label'] }}</span>
                        <span class="font-body text-body-md text-on-surface-variant">{{ $module['description'] }}</span>
                    </a>
                @endforeach
            @endif
        </div>
    </section>
@endsection
