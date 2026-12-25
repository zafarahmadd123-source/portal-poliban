<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $facilities = [
            ['Laboratorium Otomasi Industri & IoT', 'laboratorium-otomasi-industri-iot', 'Laboratorium', 'Ruang praktik PLC, robotika, sensor, dan sistem kendali terhubung IoT.', '30 mahasiswa per sesi', 'Gedung Teknik Elektro', 'precision_manufacturing', 'images/lab_vokasi_industri.jpg'],
            ['Perpustakaan Terpadu', 'perpustakaan-terpadu', 'Sumber Belajar', 'Koleksi buku teknik, bisnis, jurnal nasional, dan ruang baca digital.', '120 kursi baca', 'Gedung Perpustakaan', 'menu_book', null],
            ['Teaching Factory & Workshop', 'teaching-factory-workshop', 'Praktik Kerja', 'Bengkel kerja dan lini produksi mini untuk simulasi proyek industri nyata.', '40 mahasiswa per sesi', 'Gedung Workshop Terpadu', 'factory', null],
            ['Laboratorium Komputer & Cloud', 'laboratorium-komputer-cloud', 'Laboratorium', 'Fasilitas komputer berjaringan dengan perangkat lunak pengembangan dan simulasi jaringan.', '36 mahasiswa per sesi', 'Gedung Teknik Informatika', 'computer', null],
            ['Gedung Serbaguna & Auditorium', 'gedung-serbaguna-auditorium', 'Kegiatan Kampus', 'Ruang utama untuk seminar nasional, wisuda, dan kuliah umum industri.', '500 tamu', 'Gedung Serbaguna', 'account_balance', null],
            ['Klinik Kampus & Konseling', 'klinik-kampus-konseling', 'Layanan Mahasiswa', 'Layanan kesehatan dasar dan pendampingan konseling bagi sivitas akademika.', 'Layanan harian', 'Gedung Layanan Mahasiswa', 'health_and_safety', null],
        ];

        foreach ($facilities as [$name, $slug, $category, $description, $capacity, $location, $icon, $image]) {
            Facility::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'category' => $category,
                    'description' => $description,
                    'capacity' => $capacity,
                    'location' => $location,
                    'icon' => $icon,
                    'image' => $image,
                    'is_active' => true,
                ]
            );
        }
    }
}
