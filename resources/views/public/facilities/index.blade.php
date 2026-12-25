@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Politeknik Negeri Banjarmasin')
@section('meta_description', 'Fasilitas pembelajaran vokasi Politeknik Negeri Banjarmasin: laboratorium, Teaching Factory, perpustakaan, dan layanan mahasiswa.')

@section('content')
    <x-public.page-header
        eyebrow="Fasilitas"
        title="Sarana Praktik & Layanan Kampus"
        description="Lingkungan belajar vokasi yang didukung laboratorium terapan, bengkel kerja, ruang belajar digital, dan layanan kemahasiswaan."
    />

    <section class="flex flex-col gap-gutter-lg">
        <x-public.section-heading
            :title="'Fasilitas Kampus (' . $facilities->count() . ')'"
            description="Setiap fasilitas dirancang untuk memperkuat kompetensi teknis, kolaborasi proyek, dan pengalaman kerja nyata mahasiswa."
        />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
            @foreach ($facilities as $facility)
                <x-public.facility-card :facility="$facility" />
            @endforeach
        </div>
    </section>
@endsection
