@php
    $systemLinks = [
        ['label' => 'SIAKAD Poliban', 'url' => 'https://example.test/siakad', 'icon' => 'menu_book'],
        ['label' => 'E-Learning LMS', 'url' => 'https://example.test/lms', 'icon' => 'laptop_chromebook'],
        ['label' => 'Portal SSO', 'url' => 'https://example.test/sso', 'icon' => 'login'],
        ['label' => 'Perpustakaan Digital', 'url' => 'https://example.test/perpustakaan', 'icon' => 'local_library'],
        ['label' => 'PMB Poliban', 'url' => 'https://example.test/pmb', 'icon' => 'school'],
        ['label' => 'Email Kampus', 'url' => 'https://example.test/email', 'icon' => 'mail'],
    ];

    $navLinks = [
        ['label' => 'Profil Institusi', 'route' => 'profile'],
        ['label' => 'Program Studi', 'route' => 'study-programs.index'],
        ['label' => 'Fasilitas Kampus', 'route' => 'facilities.index'],
        ['label' => 'Berita & Pengumuman', 'route' => 'news.index'],
        ['label' => 'Mitra Industri', 'route' => 'partners.index'],
        ['label' => 'Lowongan Magang', 'route' => 'internships.index'],
    ];
@endphp

<footer class="mt-gutter-xl border-t border-outline-variant/50">
    <div class="max-w-7xl mx-auto px-page-margin py-gutter-xl grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-gutter-xl">
        <div class="lg:col-span-4 flex flex-col gap-gutter-md">
            <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm self-start">
                <img src="{{ asset('images/poliban-logo.jpg') }}" alt="Logo Politeknik Negeri Banjarmasin" class="w-11 h-11 rounded-full object-contain bg-surface-glass p-0.5 shadow-sm border border-surface-glass">
                <span class="flex flex-col">
                    <span class="font-headline text-title-lg text-primary leading-tight">Politeknik Negeri Banjarmasin</span>
                    <span class="font-label text-label-md text-on-surface-variant">Portal Terpadu Poliban</span>
                </span>
            </a>
            <p class="font-body text-body-md text-on-surface-variant max-w-sm">
                Pusat informasi resmi kampus, program studi vokasi, fasilitas, berita, serta penghubung mahasiswa dan mitra industri.
            </p>
            <p class="flex items-start gap-gutter-xs font-body text-body-md text-on-surface-variant">
                <span class="material-symbols-outlined text-title-md text-primary mt-0.5" aria-hidden="true">location_on</span>
                <span>Jl. Brigjen H. Hasan Basri, Kayu Tangi, Banjarmasin 70123, Kalimantan Selatan</span>
            </p>
        </div>

        <div class="lg:col-span-3 flex flex-col gap-gutter-sm">
            <h2 class="font-headline text-title-lg text-primary">Jelajahi Portal</h2>
            <ul class="flex flex-col gap-gutter-xs">
                @foreach ($navLinks as $link)
                    <li>
                        <a href="{{ route($link['route']) }}" class="inline-flex items-center gap-gutter-xs font-body text-body-md text-on-surface-variant hover:text-primary transition-colors duration-150">
                            <span class="material-symbols-outlined text-label-md text-secondary" aria-hidden="true">chevron_right</span>
                            {{ $link['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="lg:col-span-5 flex flex-col gap-gutter-sm">
            <h2 class="font-headline text-title-lg text-primary">Tautan Sistem Informasi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm">
                @foreach ($systemLinks as $link)
                    <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" class="group flex items-center gap-gutter-sm p-gutter-sm rounded-md bg-surface-glass/70 backdrop-blur-xl border border-surface-glass shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-transform duration-150">
                        <span class="w-9 h-9 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $link['icon'] }}</span>
                        </span>
                        <span class="font-label text-label-md text-on-surface group-hover:text-primary transition-colors duration-150">{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="border-t border-outline-variant/50">
        <div class="max-w-7xl mx-auto px-page-margin py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
            <p class="font-body text-body-md text-on-surface-variant text-center sm:text-left">
                © 2026 Politeknik Negeri Banjarmasin. Seluruh hak cipta dilindungi.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-gutter-md">
                <a href="{{ route('profile') }}" class="font-label text-label-md text-primary hover:underline">Profil</a>
                <a href="{{ route('news.index') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary">Berita</a>
                <a href="{{ route('internships.index') }}" class="font-label text-label-md text-on-surface-variant hover:text-primary">Magang</a>
            </div>
        </div>
    </div>
</footer>
