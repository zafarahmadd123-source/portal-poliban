@php
    $sharedLinks = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'active' => 'admin.dashboard'],
        ['label' => 'Berita', 'route' => 'admin.posts.index', 'icon' => 'newspaper', 'active' => 'admin.posts.*'],
        ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'icon' => 'campaign', 'active' => 'admin.announcements.*'],
        ['label' => 'Mitra Industri', 'route' => 'admin.partners.index', 'icon' => 'factory', 'active' => 'admin.partners.*'],
        ['label' => 'Lowongan Magang', 'route' => 'admin.internships.index', 'icon' => 'work', 'active' => 'admin.internships.*'],
    ];

    $adminLinks = [
        ['label' => 'Hero Slider', 'route' => 'admin.hero-slides.index', 'icon' => 'view_carousel', 'active' => 'admin.hero-slides.*'],
        ['label' => 'Sambutan Pimpinan', 'route' => 'admin.greeting.edit', 'icon' => 'record_voice_over', 'active' => 'admin.greeting.*'],
        ['label' => 'Visi & Misi', 'route' => 'admin.vision-mission.edit', 'icon' => 'flag', 'active' => 'admin.vision-mission.*'],
        ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'icon' => 'school', 'active' => 'admin.study-programs.*'],
        ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'icon' => 'apartment', 'active' => 'admin.facilities.*'],
        ['label' => 'Testimoni', 'route' => 'admin.testimonials.index', 'icon' => 'format_quote', 'active' => 'admin.testimonials.*'],
        ['label' => 'Tautan Sistem', 'route' => 'admin.site-links.index', 'icon' => 'link', 'active' => 'admin.site-links.*'],
        ['label' => 'Pengguna', 'route' => 'admin.users.index', 'icon' => 'group', 'active' => 'admin.users.*'],
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Admin — Politeknik Negeri Banjarmasin')</title>
    <meta name="description" content="Portal admin Politeknik Negeri Banjarmasin.">
    <link rel="icon" href="{{ asset('images/poliban-logo.jpg') }}" type="image/jpeg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-linear-to-br from-canvas-start via-surface-container-low to-canvas-end text-on-surface font-body antialiased relative overflow-x-hidden">
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 overflow-hidden">
        <div class="absolute -top-24 right-1/4 w-96 h-96 rounded-full bg-primary/10 blur-3xl"></div>
        <div class="absolute bottom-1/4 -left-24 w-80 h-80 rounded-full bg-secondary/15 blur-3xl"></div>
    </div>

    <div x-data="{ sidebarOpen: false }" class="relative z-10 min-h-screen flex">
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-on-surface/30 backdrop-blur-sm lg:hidden"></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-40 w-64 flex flex-col bg-surface-glass/85 backdrop-blur-xl border-r border-surface-glass shadow-xl transition-transform duration-150 lg:translate-x-0 lg:static lg:shrink-0">
            <div class="p-gutter-lg border-b border-outline-variant/50">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-sm">
                    <img src="{{ asset('images/poliban-logo.jpg') }}" alt="Logo Politeknik Negeri Banjarmasin" class="w-10 h-10 rounded-full object-contain bg-surface-glass p-0.5 shadow-sm border border-surface-glass">
                    <span class="flex flex-col">
                        <span class="font-headline text-title-md text-primary leading-tight">Poli Teknik Negeri Banjarmasin Admin</span>
                        <span class="font-label text-label-sm text-on-surface-variant">Portal Terpadu</span>
                    </span>
                </a>
            </div>

            <nav aria-label="Navigasi admin" class="flex-1 overflow-y-auto p-gutter-md flex flex-col gap-gutter-xs">
                <p class="px-gutter-md pt-gutter-xs pb-gutter-xs font-label text-label-sm text-outline uppercase tracking-wide">Konten & Karier</p>
                @foreach ($sharedLinks as $link)
                    @php $isActive = request()->routeIs($link['active']); @endphp
                    <a href="{{ route($link['route']) }}"
                       @if ($isActive) aria-current="page" @endif
                       class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded-full font-label text-label-lg transition-colors duration-150 {{ $isActive ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low' }}">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $link['icon'] }}</span>
                        {{ $link['label'] }}
                    </a>
                @endforeach

                @if (auth()->user()->isAdmin())
                    <p class="px-gutter-md pt-gutter-md pb-gutter-xs font-label text-label-sm text-outline uppercase tracking-wide">Konten Institusi</p>
                    @foreach (array_slice($adminLinks, 0, 7) as $link)
                        @php $isActive = request()->routeIs($link['active']); @endphp
                        <a href="{{ route($link['route']) }}"
                           @if ($isActive) aria-current="page" @endif
                           class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded-full font-label text-label-lg transition-colors duration-150 {{ $isActive ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low' }}">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $link['icon'] }}</span>
                            {{ $link['label'] }}
                        </a>
                    @endforeach

                    <p class="px-gutter-md pt-gutter-md pb-gutter-xs font-label text-label-sm text-outline uppercase tracking-wide">Administrasi</p>
                    @foreach (array_slice($adminLinks, 7) as $link)
                        @php $isActive = request()->routeIs($link['active']); @endphp
                        <a href="{{ route($link['route']) }}"
                           @if ($isActive) aria-current="page" @endif
                           class="flex items-center gap-gutter-sm px-gutter-md py-2.5 rounded-full font-label text-label-lg transition-colors duration-150 {{ $isActive ? 'bg-primary text-on-primary shadow-sm' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-low' }}">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $link['icon'] }}</span>
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                @endif
            </nav>

            <div class="p-gutter-md border-t border-outline-variant/50">
                <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm px-gutter-md py-2 rounded-full font-label text-label-md text-on-surface-variant hover:text-primary hover:bg-surface-container-low transition-colors duration-150">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                    Lihat situs publik
                </a>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-20 bg-surface-glass/75 backdrop-blur-xl border-b border-surface-glass shadow-sm">
                <div class="px-page-margin py-gutter-md flex items-center justify-between gap-gutter-md">
                    <div class="flex items-center gap-gutter-sm min-w-0">
                        <button type="button" @click="sidebarOpen = true" aria-label="Buka menu admin" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-full bg-surface-glass/80 border border-surface-glass text-primary shadow-sm">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                        </button>
                        <div class="min-w-0">
                            <p class="font-label text-label-sm text-on-surface-variant">Masuk sebagai</p>
                            <p class="font-title text-title-md text-primary truncate">{{ auth()->user()->name }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-gutter-sm shrink-0">
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label text-label-sm {{ auth()->user()->isAdmin() ? 'bg-secondary-container text-on-secondary-container border border-secondary/30' : 'bg-primary-container text-on-primary-container' }}">
                            <span class="material-symbols-outlined text-label-md" aria-hidden="true">{{ auth()->user()->isAdmin() ? 'admin_panel_settings' : 'edit_note' }}</span>
                            {{ auth()->user()->isAdmin() ? 'Admin' : 'Editor' }}
                        </span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-gutter-xs px-gutter-md py-2 rounded-full bg-surface-glass/85 border border-surface-glass text-primary font-label text-label-md shadow-sm hover:bg-surface-glass transition-colors duration-150">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                                <span class="hidden sm:inline">Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            <main class="flex-1 max-w-7xl w-full mx-auto px-page-margin py-gutter-xl flex flex-col gap-gutter-lg">
                @if (session('status'))
                    <div role="status" class="p-gutter-md rounded-lg bg-success/10 border border-success/20 text-success font-body text-body-md flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="p-gutter-md rounded-lg bg-error/10 border border-error/30 text-error font-body text-body-md flex items-center gap-gutter-sm">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">error</span>
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
