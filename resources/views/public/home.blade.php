@extends('layouts.public')

@section('title', 'Beranda — Portal Resmi Politeknik Negeri Banjarmasin')
@section('meta_description', 'Portal resmi Politeknik Negeri Banjarmasin: program studi vokasi, fasilitas, berita kampus, mitra industri, dan lowongan magang aktif.')

@section('content')
    @php
        $heroMetrics = [
            ['icon' => 'school', 'value' => $totalProgramCount, 'label' => 'Jumlah Prodi', 'url' => route('study-programs.index')],
            ['icon' => 'factory', 'value' => $activePartnerCount, 'label' => 'Mitra Industri', 'url' => route('partners.index')],
            ['icon' => 'work', 'value' => $activeInternshipCount, 'label' => 'Lowongan Magang Aktif', 'url' => route('internships.index')],
            ['icon' => 'bolt', 'value' => 'Akses Cepat', 'label' => 'Layanan Cepat', 'url' => route('profile')],
        ];
        $programGroups = collect($studyPrograms)->groupBy('department');
        $featuredNews = collect($news)->first();
        $otherNews = collect($news)->slice(1)->values();
    @endphp

    <x-public.hero-slider :slides="$heroSlides" :metrics="$heroMetrics" />

    <section id="program-studi" class="flex flex-col gap-gutter-lg">
        <x-public.section-heading
            eyebrow="Jurusan & Program Vokasi"
            title="Jurusan & Program Vokasi"
            description="Lima jurusan unggulan dengan porsi praktik laboratorium dan bengkel kerja hingga 65% dari total kurikulum."
        >
            <x-slot:action>
                <a href="{{ route('study-programs.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:underline shrink-0">
                    Lihat semua program studi
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </x-slot:action>
        </x-public.section-heading>

        <div class="flex flex-col gap-gutter-lg">
            @foreach ($programGroups as $department => $programsInDepartment)
                <div class="liquid-glass p-4 sm:p-gutter-lg flex flex-col gap-4" data-scroll-group>
                    <header class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="font-label text-label-sm uppercase tracking-wide text-secondary">{{ $programsInDepartment->count() }} Program Studi</p>
                            <h3 class="font-headline text-title-lg text-primary">{{ $department }}</h3>
                        </div>
                        <span class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">account_tree</span>
                        </span>
                    </header>

                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3 items-stretch">
                        @foreach ($programsInDepartment as $program)
                            <x-public.program-card :program="$program" />
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="liquid-glass p-gutter-lg sm:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center" data-scroll-group>
        <div class="lg:col-span-4 flex flex-col items-center gap-4" data-scroll-item>
            @if ($greeting['image'])
                <img
                    src="{{ $greeting['image'] }}"
                    alt="{{ $greeting['image_alt'] }}"
                    class="w-full max-w-[220px] aspect-[4/5] object-cover object-top rounded-2xl border border-white/60 shadow-lg bg-surface-container-low"
                    loading="lazy"
                >
            @else
                <div class="w-24 h-24 rounded-full bg-primary text-on-primary shadow-lg flex items-center justify-center border-4 border-surface-glass">
                    <span class="material-symbols-outlined text-display-md" aria-hidden="true">account_balance</span>
                </div>
            @endif

            <div class="w-full max-w-xs rounded-2xl border border-white/50 bg-white/45 p-4 shadow-sm">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">badge</span>
                    </span>
                    <div class="min-w-0">
                        <p class="font-label text-label-lg text-primary">{{ $greeting['director_name'] ?? 'Joni Riadi, SST., MT' }}</p>
                        <p class="mt-0.5 font-label text-label-sm text-on-surface-variant">{{ $greeting['director_title'] ?? 'Direktur Politeknik Negeri Banjarmasin' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-8 flex flex-col gap-gutter-md" data-scroll-item>
            <p class="font-label text-label-sm uppercase tracking-wide text-secondary">{{ $greeting['institution'] }}</p>
            <x-public.section-heading :eyebrow="$greeting['eyebrow']" :title="$greeting['title']" />
            @foreach ($greeting['paragraphs'] as $paragraph)
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $paragraph }}</p>
            @endforeach
            <p class="font-label text-label-lg text-primary pt-gutter-xs">{{ $greeting['director_title'] ?? 'Direktur Politeknik Negeri Banjarmasin' }}</p>
        </div>
    </section>

    <section class="flex flex-col gap-gutter-lg">
        <x-public.section-heading
            eyebrow="Informasi Terkini"
            title="Berita & Agenda Kampus"
            description="Kabar terbaru seputar akademik, kemahasiswaan, prestasi, dan kerja sama Politeknik Negeri Banjarmasin."
        >
            <x-slot:action>
                <a href="{{ route('news.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:underline shrink-0">
                    Lihat semua berita
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </x-slot:action>
        </x-public.section-heading>

        @if ($featuredNews)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-stretch" data-scroll-group>
                <article data-scroll-item class="lg:col-span-7 liquid-glass overflow-hidden flex flex-col">
                    @if ($featuredNews['image'])
                        <img src="{{ $featuredNews['image'] }}" alt="{{ $featuredNews['image_alt'] }}" class="w-full h-64 object-cover">
                    @endif
                    <div class="p-gutter-lg flex flex-col gap-3 flex-1">
                        <div class="flex flex-wrap items-center gap-gutter-sm font-label text-label-md text-on-surface-variant">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container">{{ $featuredNews['category'] }}</span>
                            <span>{{ $featuredNews['published_at'] }}</span>
                        </div>
                        <h3 class="font-headline text-headline-md text-primary">
                            <a href="{{ route('news.show', $featuredNews['slug']) }}" class="hover:underline decoration-secondary decoration-2 underline-offset-4">
                                {{ $featuredNews['title'] }}
                            </a>
                        </h3>
                        <p class="font-body text-body-md text-on-surface-variant">{{ $featuredNews['excerpt'] }}</p>
                        <footer class="mt-auto pt-3 border-t border-white/50 flex items-center justify-between gap-3">
                            <span class="font-label text-label-md text-on-surface-variant">{{ $featuredNews['author'] }}</span>
                            <a href="{{ route('news.show', $featuredNews['slug']) }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:gap-2 transition-all duration-150">
                                Baca selengkapnya
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </footer>
                    </div>
                </article>

                <div class="lg:col-span-5 flex flex-col gap-3">
                    @foreach ($otherNews as $post)
                        <a data-scroll-item href="{{ route('news.show', $post['slug']) }}" class="rounded-2xl border border-white/50 bg-white/45 p-4 shadow-sm hover:bg-white/70 transition-colors duration-150 flex flex-col gap-2">
                            <span class="font-label text-label-sm text-secondary">{{ $post['category'] }} • {{ $post['published_at'] }}</span>
                            <span class="font-headline text-title-md text-primary">{{ $post['title'] }}</span>
                            <span class="font-body text-body-md text-on-surface-variant line-clamp-2">{{ $post['excerpt'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    <section class="flex flex-col gap-gutter-lg">
        <x-public.section-heading
            eyebrow="Pengumuman"
            title="Pengumuman Kampus"
            description="Informasi layanan akademik, karier, dan kegiatan mahasiswa yang perlu diperhatikan."
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($announcements as $announcement)
                <article class="h-full p-gutter-lg rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-md flex flex-col gap-gutter-sm">
                    <header class="flex items-center justify-between gap-gutter-sm">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-md">{{ $announcement['category'] }}</span>
                        <span class="material-symbols-outlined text-secondary text-headline-md" aria-hidden="true">{{ $announcement['icon'] }}</span>
                    </header>
                    <p class="font-label text-label-md text-on-surface-variant">{{ $announcement['date'] }}</p>
                    <h3 class="font-headline text-title-lg text-primary">{{ $announcement['title'] }}</h3>
                    <p class="font-body text-body-md text-on-surface-variant">{{ $announcement['excerpt'] }}</p>
                </article>
            @endforeach
        </div>
    </section>

    <section class="flex flex-col gap-gutter-lg">
        <x-public.section-heading
            eyebrow="Fasilitas Kampus"
            title="Sarana Praktik & Layanan Mahasiswa"
            description="Fasilitas vokasi yang mendukung pembelajaran berbasis proyek, riset terapan, dan kegiatan kemahasiswaan."
        >
            <x-slot:action>
                <a href="{{ route('facilities.index') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-primary hover:underline shrink-0">
                    Lihat semua fasilitas
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </x-slot:action>
        </x-public.section-heading>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($facilities as $facility)
                <x-public.facility-card :facility="$facility" />
            @endforeach
        </div>
    </section>

    <section id="industri" class="flex flex-col gap-gutter-lg">
        <x-public.section-heading
            eyebrow="Kemitraan Industri"
            title="Mitra Industri & Lowongan Magang Aktif"
            description="Koneksi nyata antara mahasiswa dan dunia kerja melalui jaringan mitra industri serta katalog lowongan magang bersertifikat."
        />

        <div class="liquid-glass p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
            <div class="lg:col-span-6 overflow-hidden rounded-lg">
                <img src="{{ asset('images/lab_vokasi_industri.jpg') }}" alt="Mahasiswa Poliban praktik di laboratorium industri" class="w-full h-72 object-cover rounded-lg">
            </div>
            <div class="lg:col-span-6 flex flex-col gap-gutter-md">
                <span class="self-start inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container text-on-primary-container">
                    <span class="font-label text-label-sm">Link &amp; Match Industri</span>
                </span>
                <h3 class="font-headline text-headline-lg text-primary">Sinergi Teaching Factory &amp; Sertifikasi Kompetensi</h3>
                <p class="font-body text-body-md text-on-surface-variant text-pretty">
                    Melalui LSP P1 Poliban dan program magang industri bersertifikat, mahasiswa dibekali pengalaman langsung di perusahaan energi, pertambangan, perbankan, dan teknologi informasi di Kalimantan maupun nasional.
                </p>
                <div class="grid grid-cols-2 gap-gutter-md">
                    <div class="rounded-2xl border border-white/50 bg-white/45 p-4 shadow-sm">
                        <p class="font-headline text-headline-lg text-primary tabular-nums">{{ $activePartnerCount }}</p>
                        <p class="font-label text-label-md text-on-surface-variant">Mitra industri aktif</p>
                    </div>
                    <div class="rounded-2xl border border-white/50 bg-white/45 p-4 shadow-sm">
                        <p class="font-headline text-headline-lg text-primary tabular-nums">{{ $activeInternshipCount }}</p>
                        <p class="font-label text-label-md text-on-surface-variant">Lowongan magang aktif</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-gutter-sm pt-gutter-xs">
                    <a href="{{ route('partners.index') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-primary text-on-primary shadow-md hover:bg-primary-hover transition-colors duration-150">
                        <span class="font-label text-label-lg">Portal Mitra Industri</span>
                    </a>
                    <a href="{{ route('internships.index') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-lg py-2.5 rounded-full bg-surface-glass/85 backdrop-blur-xl border border-surface-glass text-primary shadow-sm hover:bg-surface-glass transition-colors duration-150">
                        <span class="font-label text-label-lg">Lihat Lowongan Magang</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg items-start">
            <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <h3 class="font-headline text-headline-md text-primary">Mitra Industri</h3>
                    <a href="{{ route('partners.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
                        Semua mitra
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                    @foreach ($partners as $partner)
                        <x-public.partner-card :partner="$partner" />
                    @endforeach
                </div>
            </div>

            <div class="flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-sm">
                    <h3 class="font-headline text-headline-md text-primary">Lowongan Magang Aktif</h3>
                    <a href="{{ route('internships.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary hover:underline">
                        Semua lowongan
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
                <div class="flex flex-col gap-gutter-md" data-scroll-group>
                    @foreach ($internships as $internship)
                        <x-public.internship-card :internship="$internship" />
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="flex flex-col gap-gutter-lg">
        <x-public.section-heading
            eyebrow="Testimoni Alumni"
            title="Cerita Lulusan Vokasi Poliban"
            description="Pengalaman alumni yang telah berkarier di dunia industri dan profesional."
            align="center"
        />

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($testimonials as $testimonial)
                <figure class="h-full p-gutter-lg rounded-lg bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-md flex flex-col gap-gutter-md">
                    <span class="material-symbols-outlined text-secondary text-display-md" aria-hidden="true">format_quote</span>
                    <blockquote class="font-body text-body-md text-on-surface-variant flex-1">“{{ $testimonial['quote'] }}”</blockquote>
                    <figcaption class="flex items-center gap-gutter-sm pt-gutter-sm border-t border-outline-variant/50">
                        @if ($testimonial['photo'])
                            <img src="{{ $testimonial['photo'] }}" alt="Foto {{ $testimonial['name'] }}" class="w-11 h-11 rounded-full object-cover border-2 border-surface-glass shadow-sm shrink-0">
                        @else
                            <span class="w-11 h-11 rounded-full bg-primary-container text-on-primary-container font-headline text-title-md flex items-center justify-center shrink-0" aria-hidden="true">{{ $testimonial['initials'] }}</span>
                        @endif
                        <div>
                            <p class="font-label text-label-lg text-primary">{{ $testimonial['name'] }}</p>
                            <p class="font-body text-body-md text-on-surface-variant">{{ $testimonial['program'] }}</p>
                            <p class="font-label text-label-sm text-outline">{{ $testimonial['role'] }}</p>
                        </div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </section>
@endsection
