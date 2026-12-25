<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'badge' => 'Kampus Vokasi Unggulan Kalimantan Selatan',
                'title' => 'Pendidikan Vokasi Unggul, Siap Kerja & Berdaya Saing Industri',
                'subtitle' => 'Politeknik Negeri Banjarmasin mencetak tenaga profesional terapan melalui kurikulum berbasis proyek industri dan sertifikasi kompetensi nasional.',
                'image' => 'images/hero_kampus_poliban.jpg',
                'cta_label' => 'Jelajahi Program Studi',
                'cta_url' => '/program-studi',
                'secondary_cta_label' => 'Lihat Lowongan Magang',
                'secondary_cta_url' => '/magang',
                'sort_order' => 1,
            ],
            [
                'badge' => 'Teaching Factory & Laboratorium Terapan',
                'title' => 'Belajar Langsung di Lingkungan Industri',
                'subtitle' => 'Lebih dari 65% kurikulum vokasi ditempuh melalui praktik laboratorium, bengkel kerja, dan proyek nyata bersama mitra industri.',
                'image' => 'images/lab_vokasi_industri.jpg',
                'cta_label' => 'Lihat Fasilitas Kampus',
                'cta_url' => '/fasilitas',
                'secondary_cta_label' => 'Tentang Poliban',
                'secondary_cta_url' => '/profil',
                'sort_order' => 2,
            ],
            [
                'badge' => 'Sinergi Industri & Sertifikasi Kompetensi',
                'title' => 'Kolaborasi Riset Terapan dan Magang Bersertifikat',
                'subtitle' => 'Melalui LSP P1 Poliban dan kemitraan industri, mahasiswa memperoleh pengalaman kerja sekaligus pengakuan kompetensi.',
                'image' => 'images/hero_kampus_poliban.jpg',
                'cta_label' => 'Lihat Mitra Industri',
                'cta_url' => '/mitra',
                'secondary_cta_label' => 'Cari Lowongan Magang',
                'secondary_cta_url' => '/magang',
                'sort_order' => 3,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::updateOrCreate(
                ['title' => $slide['title']],
                [...$slide, 'is_active' => true]
            );
        }
    }
}
