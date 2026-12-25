@php
    $links = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Profil', 'route' => 'profile', 'active' => 'profile'],
        ['label' => 'Program Studi', 'route' => 'study-programs.index', 'active' => 'study-programs.*'],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => 'facilities.*'],
        ['label' => 'Berita', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'Mitra Industri', 'route' => 'partners.index', 'active' => 'partners.*'],
        ['label' => 'Magang', 'route' => 'internships.index', 'active' => 'internships.*'],
    ];
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false" class="sticky top-4 z-30 px-page-margin pt-4">
    <nav aria-label="Navigasi utama" class="max-w-7xl mx-auto px-gutter-md py-2.5 rounded-full bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-lg flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm shrink-0 rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
            <img src="{{ asset('images/poliban-logo.jpg') }}" alt="Logo Politeknik Negeri Banjarmasin" class="w-10 h-10 rounded-full object-contain bg-surface-glass p-0.5 shadow-sm">
            <span class="flex flex-col">
                <span class="font-headline text-title-md text-primary leading-tight">Poli Teknik Negeri Banjarmasin</span>
                <span class="font-label text-label-sm text-on-surface-variant">Portal Terpadu</span>
            </span>
        </a>

        <div class="hidden xl:flex items-center gap-gutter-xs bg-surface-container-low/70 p-1 rounded-full border border-surface-glass/80">
            @foreach ($links as $link)
                @php $isActive = request()->routeIs($link['active']); @endphp
                <a href="{{ route($link['route']) }}"
                   @if ($isActive) aria-current="page" @endif
                   class="px-gutter-sm 2xl:px-gutter-md py-2 rounded-full font-label text-label-lg whitespace-nowrap transition-colors duration-150 {{ $isActive ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-primary hover:bg-surface-glass/80' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>

        <div class="flex items-center gap-gutter-sm shrink-0">
            <a href="{{ route('news.index') }}" aria-label="Cari berita kampus" class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-surface-glass/80 backdrop-blur-xl border border-surface-glass text-primary shadow-sm hover:bg-surface-glass transition-colors duration-150">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">search</span>
            </a>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-full bg-surface-glass/85 backdrop-blur-xl border border-surface-glass text-primary shadow-sm hover:bg-surface-glass transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                    <span class="font-label text-label-lg">Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-full bg-surface-glass/85 backdrop-blur-xl border border-surface-glass text-primary shadow-sm hover:bg-surface-glass transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    <span class="font-label text-label-lg">Masuk</span>
                </a>
            @endauth
            <a href="{{ route('internships.index') }}" class="hidden md:inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-full bg-primary text-on-primary shadow-md hover:bg-primary-hover transition-colors duration-150">
                <span class="font-label text-label-lg">Lowongan Magang</span>
            </a>
            <button type="button" @click="open = !open" :aria-expanded="open.toString()" aria-controls="menu-mobile" aria-label="Buka menu navigasi" class="xl:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-surface-glass/80 backdrop-blur-xl border border-surface-glass text-primary shadow-sm hover:bg-surface-glass transition-colors duration-150">
                <span class="material-symbols-outlined text-title-lg" x-show="!open" aria-hidden="true">menu</span>
                <span class="material-symbols-outlined text-title-lg" x-show="open" x-cloak aria-hidden="true">close</span>
            </button>
        </div>
    </nav>

    <div id="menu-mobile" x-show="open" x-cloak x-transition.opacity.duration.200ms class="xl:hidden max-w-7xl mx-auto mt-gutter-sm p-gutter-md rounded-lg bg-surface-glass/90 backdrop-blur-xl border border-surface-glass shadow-xl flex flex-col gap-gutter-xs">
        @foreach ($links as $link)
            @php $isActive = request()->routeIs($link['active']); @endphp
            <a href="{{ route($link['route']) }}" @click="open = false"
               @if ($isActive) aria-current="page" @endif
               class="flex items-center justify-between px-gutter-md py-2.5 rounded-full font-label text-label-lg transition-colors duration-150 {{ $isActive ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low' }}">
                {{ $link['label'] }}
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
            </a>
        @endforeach
        <a href="{{ route('internships.index') }}" @click="open = false" class="mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-full bg-secondary text-on-secondary font-label text-label-lg shadow-sm hover:bg-secondary-hover transition-colors duration-150">
            Lihat Lowongan Magang
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
        @auth
            <a href="{{ route('admin.dashboard') }}" @click="open = false" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-sm">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">dashboard</span>
                Dashboard Admin
            </a>
        @else
            <a href="{{ route('login') }}" @click="open = false" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded-full bg-primary text-on-primary font-label text-label-lg shadow-sm">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                Masuk ke Portal
            </a>
        @endauth
    </div>
</header>
