<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'name' => 'D4 Teknik Informatika', 'slug' => 'd4-teknik-informatika', 'degree' => 'D4',
                'department' => 'Teknik Elektro & Informatika', 'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester', 'credits' => 144,
                'summary' => 'Kurikulum vokasi berbasis proyek industri, rekayasa perangkat lunak, dan komputasi awan.',
                'description' => 'Program Studi D4 Teknik Informatika menyiapkan tenaga profesional terapan di bidang rekayasa perangkat lunak, pengelolaan infrastruktur jaringan, komputasi awan, serta keamanan sistem informasi.',
                'icon' => 'computer', 'icon_tone' => 'primary',
                'courses' => ['Rekayasa Perangkat Lunak', 'Komputasi Awan dan Infrastruktur', 'Kecerdasan Artifisial Terapan', 'Keamanan Sistem Informasi'],
                'careers' => ['Software Engineer', 'Cloud & DevOps Engineer', 'System Analyst', 'IT Security Officer'],
            ],
            [
                'name' => 'D4 Sistem Informasi Kota Cerdas', 'slug' => 'd4-sistem-informasi-kota-cerdas', 'degree' => 'D4',
                'department' => 'Teknik Elektro & Informatika', 'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester', 'credits' => 144,
                'summary' => 'Integrasi teknologi informasi dan tata kelola layanan publik untuk pembangunan kota cerdas.',
                'description' => 'Program Studi D4 Sistem Informasi Kota Cerdas membekali mahasiswa dengan kompetensi perancangan sistem informasi, analisis data perkotaan, dan pengembangan layanan digital.',
                'icon' => 'location_city', 'icon_tone' => 'secondary',
                'courses' => ['Tata Kelola Data Perkotaan', 'Analitik Bisnis dan Visualisasi Data', 'Internet of Things untuk Layanan Publik', 'Manajemen Proyek Digital'],
                'careers' => ['Business Analyst', 'Data Analyst', 'Smart City Solution Consultant', 'Product Owner'],
            ],
            [
                'name' => 'D4 Teknik Listrik', 'slug' => 'd4-teknik-listrik', 'degree' => 'D4',
                'department' => 'Teknik Elektro & Informatika', 'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester', 'credits' => 144,
                'summary' => 'Penguasaan instalasi tenaga listrik, otomasi industri, dan energi terbarukan.',
                'description' => 'Program Studi D4 Teknik Listrik mendidik mahasiswa menjadi teknisi dan engineer terapan yang mampu merancang, mengoperasikan, serta memelihara sistem kelistrikan industri dan energi terbarukan.',
                'icon' => 'bolt', 'icon_tone' => 'secondary',
                'courses' => ['Instalasi Tenaga Listrik', 'Otomasi Industri dan PLC', 'Pembangkitan Energi Terbarukan', 'Proteksi Sistem Tenaga'],
                'careers' => ['Electrical Engineer', 'Automation Technician', 'Power System Operator', 'Renewable Energy Technician'],
            ],
            [
                'name' => 'D4 Teknik Sipil', 'slug' => 'd4-teknik-sipil', 'degree' => 'D4',
                'department' => 'Teknik Sipil & Kebumian', 'accreditation' => 'Unggul',
                'duration' => '8 Semester', 'credits' => 144,
                'summary' => 'Fokus pada konstruksi jalan, jembatan, bangunan gedung, dan teknologi geomatika.',
                'description' => 'Program Studi D4 Teknik Sipil mempersiapkan lulusan yang kompeten dalam perencanaan, pelaksanaan, dan pengawasan proyek konstruksi dengan dukungan teknologi pemodelan informasi bangunan.',
                'icon' => 'engineering', 'icon_tone' => 'primary',
                'courses' => ['Perencanaan Struktur Bangunan', 'Manajemen Konstruksi', 'Jalan dan Jembatan', 'Survei dan Pemetaan Geomatika'],
                'careers' => ['Site Engineer', 'Quantity Surveyor', 'Construction Supervisor', 'Geomatics Surveyor'],
            ],
            [
                'name' => 'D4 Teknik Mesin', 'slug' => 'd4-teknik-mesin', 'degree' => 'D4',
                'department' => 'Teknik Mesin', 'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester', 'credits' => 144,
                'summary' => 'Menyiapkan tenaga ahli alat berat, manufaktur permesinan, dan teknologi otomotif modern.',
                'description' => 'Program Studi D4 Teknik Mesin berfokus pada desain dan perawatan mesin industri, teknologi manufaktur presisi, alat berat, serta kendaraan modern.',
                'icon' => 'precision_manufacturing', 'icon_tone' => 'primary',
                'courses' => ['CAD/CAM dan Manufaktur Presisi', 'Perawatan Alat Berat', 'Teknologi Otomotif Modern', 'Mekanika Kekuatan Material'],
                'careers' => ['Mechanical Engineer', 'Maintenance Planner', 'CAD/CAM Designer', 'Heavy Equipment Supervisor'],
            ],
            [
                'name' => 'D4 Akuntansi', 'slug' => 'd4-akuntansi', 'degree' => 'D4',
                'department' => 'Akuntansi', 'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester', 'credits' => 144,
                'summary' => 'Keahlian akuntansi keuangan terapan, komputerisasi akuntansi, perpajakan, dan audit sektor publik.',
                'description' => 'Program Studi D4 Akuntansi membekali mahasiswa dengan keterampilan penyusunan laporan keuangan, perpajakan, audit, serta analisis keuangan berbasis aplikasi akuntansi modern.',
                'icon' => 'account_balance', 'icon_tone' => 'secondary',
                'courses' => ['Akuntansi Keuangan Menengah dan Lanjut', 'Perpajakan Terapan', 'Auditing dan Asurans', 'Analisis Laporan Keuangan'],
                'careers' => ['Accountant', 'Tax Consultant', 'Internal Auditor', 'Finance Analyst'],
            ],
            [
                'name' => 'D4 Administrasi Bisnis', 'slug' => 'd4-administrasi-bisnis', 'degree' => 'D4',
                'department' => 'Administrasi Bisnis', 'accreditation' => 'Baik Sekali',
                'duration' => '8 Semester', 'credits' => 144,
                'summary' => 'Pengelolaan manajemen bisnis digital, kesekretariatan eksekutif, dan tata kelola perkantoran modern.',
                'description' => 'Program Studi D4 Administrasi Bisnis menyiapkan tenaga profesional yang mahir mengelola operasi bisnis, komunikasi korporat, serta transformasi proses perkantoran berbasis teknologi digital.',
                'icon' => 'business_center', 'icon_tone' => 'primary',
                'courses' => ['Manajemen Operasi Bisnis', 'Komunikasi Bisnis dan Korporat', 'Bisnis Digital dan E-Commerce', 'Tata Kelola Arsip Elektronik'],
                'careers' => ['Business Development Officer', 'Executive Secretary', 'Operations Administrator', 'Digital Marketing Specialist'],
            ],
            [
                'name' => 'D3 Teknik Elektronika', 'slug' => 'd3-teknik-elektronika', 'degree' => 'D3',
                'department' => 'Teknik Elektro & Informatika', 'accreditation' => 'Baik Sekali',
                'duration' => '6 Semester', 'credits' => 114,
                'summary' => 'Kompetensi perancangan, perakitan, dan perawatan sistem elektronika serta instrumentasi industri.',
                'description' => 'Program Studi D3 Teknik Elektronika menekankan keterampilan praktis dalam perakitan dan pemeliharaan perangkat elektronika, sistem kendali mikro, serta instrumentasi industri.',
                'icon' => 'memory', 'icon_tone' => 'secondary',
                'courses' => ['Elektronika Analog dan Digital', 'Mikrokontroler dan Embedded System', 'Instrumentasi Industri', 'Perawatan Perangkat Elektronika'],
                'careers' => ['Electronics Technician', 'Instrumentation Technician', 'Embedded System Technician'],
            ],
        ];

        foreach ($programs as $program) {
            StudyProgram::updateOrCreate(
                ['slug' => $program['slug']],
                [...$program, 'image' => null, 'is_active' => true]
            );
        }
    }
}
