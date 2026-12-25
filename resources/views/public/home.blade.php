@extends('layouts.public')

@section('title', 'Beranda — Portal Resmi Politeknik Negeri Banjarmasin')
@section('meta_description', 'Portal resmi Politeknik Negeri Banjarmasin: program studi vokasi, fasilitas, berita kampus, mitra industri, dan lowongan magang aktif.')

@section('content')
    <x-public.hero-slider :slides="$heroSlides" :stats="$stats" />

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

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($studyPrograms as $program)
                <x-public.program-card :program="$program" />
            @endforeach
        </div>
    </section>

    <section class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <div class="lg:col-span-4 flex flex-col items-center text-center gap-gutter-md">
            @if ($greeting['image'])
                <img
                    src="{{ $greeting['image'] }}"
                    alt="{{ $greeting['image_alt'] }}"
                    class="w-44 sm:w-56 aspect-[4/5] object-cover object-top rounded-2xl border-4 border-surface-glass shadow-lg bg-surface-container-low"
                    loading="lazy"
                >
            @else
                <div class="w-24 h-24 rounded-full bg-primary text-on-primary shadow-lg flex items-center justify-center border-4 border-surface-glass">
                    <span class="material-symbols-outlined text-display-md" aria-hidden="true">account_balance</span>
                </div>
            @endif
            <div>
                <p class="font-headline text-title-lg text-primary">{{ $greeting['institution'] }}</p>
                <p class="mt-0.5 font-label text-label-md text-on-surface-variant">{{ $greeting['signature'] }}</p>
            </div>
        </div>
        <div class="lg:col-span-8 flex flex-col gap-gutter-md">
            <x-public.section-heading :eyebrow="$greeting['eyebrow']" :title="$greeting['title']" />
            @foreach ($greeting['paragraphs'] as $paragraph)
                <p class="font-body text-body-md text-on-surface-variant text-pretty">{{ $paragraph }}</p>
            @endforeach
            <p class="font-label text-label-lg text-primary pt-gutter-xs">{{ $greeting['signature'] }}</p>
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

        <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($news as $post)
                <x-public.news-card :post="$post" />
            @endforeach
        </div>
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

        <div class="p-gutter-xl rounded-xl bg-surface-glass/75 backdrop-blur-xl border border-surface-glass shadow-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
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
                    <div class="p-gutter-md rounded-md bg-surface-glass/80 border border-surface-glass">
                        <p class="font-headline text-headline-lg text-primary tabular-nums">{{ $activePartnerCount }}</p>
                        <p class="font-label text-label-md text-on-surface-variant">Mitra industri aktif</p>
                    </div>
                    <div class="p-gutter-md rounded-md bg-surface-glass/80 border border-surface-glass">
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
                <div class="flex flex-col gap-gutter-md">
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
