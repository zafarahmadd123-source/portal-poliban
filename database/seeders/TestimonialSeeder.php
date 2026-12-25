<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            ['Nadia Salsabila', 'Alumni D4 Teknik Informatika 2024', 'Software Engineer, PT Digital Solusi Kalimantan', 'Proyek industri dan pembinaan dosen membuat saya percaya diri memasuki dunia kerja.', 'images/avatar_mahasiswa.jpg', 1],
            ['Muhammad Rizky Pratama', 'Alumni D4 Teknik Listrik 2023', 'Automation Technician, PT Energi Nusantara Kalsel', 'Praktik di laboratorium otomasi dan sertifikasi kompetensi membuka jalan karier di sektor energi.', null, 2],
            ['Dewi Lestari', 'Alumni D4 Akuntansi 2024', 'Tax Consultant, PT Konsultan Keuangan Banua', 'Kasus nyata di kelas dan program magang membuat saya terbiasa menganalisis laporan keuangan.', null, 3],
        ];

        foreach ($testimonials as [$name, $program, $role, $quote, $photo, $sortOrder]) {
            Testimonial::updateOrCreate(
                ['name' => $name],
                [
                    'program' => $program,
                    'role' => $role,
                    'quote' => $quote,
                    'photo' => $photo,
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                ]
            );
        }
    }
}
