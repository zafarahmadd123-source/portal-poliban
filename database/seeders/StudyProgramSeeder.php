<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            ['D4 Teknik Informatika', 'd4-teknik-informatika', 'D4', 'Teknik Elektro & Informatika', 'Baik Sekali', '8 Semester', 144],
            ['D4 Sistem Informasi Kota Cerdas', 'd4-sistem-informasi-kota-cerdas', 'D4', 'Teknik Elektro & Informatika', 'Baik Sekali', '8 Semester', 144],
            ['D4 Teknik Listrik', 'd4-teknik-listrik', 'D4', 'Teknik Elektro & Informatika', 'Baik Sekali', '8 Semester', 144],
            ['D4 Teknik Sipil', 'd4-teknik-sipil', 'D4', 'Teknik Sipil & Kebumian', 'Unggul', '8 Semester', 144],
            ['D4 Teknik Mesin', 'd4-teknik-mesin', 'D4', 'Teknik Mesin', 'Baik Sekali', '8 Semester', 144],
            ['D4 Akuntansi', 'd4-akuntansi', 'D4', 'Akuntansi', 'Baik Sekali', '8 Semester', 144],
            ['D4 Administrasi Bisnis', 'd4-administrasi-bisnis', 'D4', 'Administrasi Bisnis', 'Baik Sekali', '8 Semester', 144],
            ['D3 Teknik Elektronika', 'd3-teknik-elektronika', 'D3', 'Teknik Elektro & Informatika', 'Baik Sekali', '6 Semester', 114],
        ];

        foreach ($programs as [$name, $slug, $degree, $department, $accreditation, $duration, $credits]) {
            StudyProgram::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'degree' => $degree,
                    'department' => $department,
                    'accreditation' => $accreditation,
                    'duration' => $duration,
                    'credits' => $credits,
                    'description' => 'Program studi vokasi yang memadukan pembelajaran teori terapan, praktik laboratorium, dan proyek industri.',
                    'image' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
