<?php

namespace Database\Seeders;

use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Database\Seeder;

class InternshipSeeder extends Seeder
{
    public function run(): void
    {
        $partners = Partner::pluck('id', 'slug');

        $internships = [
            ['pt-energi-nusantara-kalsel', 'Magang Teknisi Pemeliharaan Listrik', 'magang-teknisi-pemeliharaan-listrik', 'Banjarmasin, Kalimantan Selatan', '6 Bulan', '2027-01-20', 10, 'aktif', 'Program magang bersertifikat untuk mahasiswa Teknik Listrik dan Teknik Elektro.', "Mahasiswa aktif D3/D4 Teknik Listrik atau Teknik Elektro\nMemahami dasar K3 kelistrikan\nBersedia mengikuti jadwal kerja lapangan"],
            ['pt-digital-solusi-kalimantan', 'Magang Pengembang Aplikasi Web', 'magang-pengembang-aplikasi-web', 'Banjarmasin (Hybrid)', '4 Bulan', '2027-01-25', 6, 'aktif', 'Terlibat dalam pengembangan aplikasi web internal dan klien bersama tim engineering.', "Mahasiswa aktif D3/D4 Teknik Informatika atau Sistem Informasi\nMenguasai HTML, CSS, JavaScript, dan framework web modern\nFamiliar dengan Git dan basis data relasional"],
            ['pt-konsultan-keuangan-banua', 'Magang Analis Akuntansi & Perpajakan', 'magang-analis-akuntansi-perpajakan', 'Banjarmasin, Kalimantan Selatan', '5 Bulan', '2027-02-05', 4, 'aktif', 'Magang penyusunan laporan keuangan, rekonsiliasi, dan administrasi perpajakan klien.', "Mahasiswa aktif D3/D4 Akuntansi\nMemahami siklus akuntansi dan dasar perpajakan\nTeliti serta terampil menggunakan spreadsheet"],
            ['pt-tambang-sejahtera-bersama', 'Magang Keselamatan & Kesehatan Kerja (K3)', 'magang-keselamatan-kesehatan-kerja', 'Tanah Bumbu, Kalimantan Selatan', '6 Bulan', '2027-02-10', 8, 'aktif', 'Mendukung tim K3 dalam inspeksi area kerja dan pencatatan potensi bahaya.', "Mahasiswa aktif D3/D4 Teknik Sipil, Teknik Mesin, atau Teknik Listrik\nMemiliki pengetahuan dasar K3 pertambangan\nBersedia ditempatkan di lokasi kerja"],
            ['pt-agro-industri-barito', 'Magang Quality Control Agroindustri', 'magang-quality-control-agroindustri', 'Marabahan, Barito Kuala', '4 Bulan', '2027-02-12', 6, 'aktif', 'Pendampingan pengujian mutu bahan baku dan produk olahan di lini produksi.', "Mahasiswa aktif D3/D4 Teknik Kimia atau Agroindustri\nMemahami dasar pengujian mutu pangan/agro\nTeliti dalam pencatatan data pengujian"],
            ['pt-konstruksi-mandiri-banua', 'Magang Estimator Biaya Konstruksi', 'magang-estimator-biaya-konstruksi', 'Banjarbaru, Kalimantan Selatan', '5 Bulan', '2026-12-10', 3, 'ditutup', 'Menyusun estimasi biaya dan mengukur volume pekerjaan proyek infrastruktur.', "Mahasiswa aktif D3/D4 Teknik Sipil\nTerampil membaca gambar kerja dan menghitung volume\nMenguasai spreadsheet"],
            ['cv-manufaktur-presisi-banjarmasin', 'Magang Operator CNC & Desain Manufaktur', 'magang-operator-cnc-desain-manufaktur', 'Banjarmasin, Kalimantan Selatan', '6 Bulan', '2026-12-15', 5, 'ditutup', 'Praktik pengoperasian mesin CNC, penyusunan program G-code, dan desain komponen CAD.', "Mahasiswa aktif D3/D4 Teknik Mesin\nMemahami gambar teknik dan dasar CAD/CAM\nMematuhi prosedur keselamatan bengkel"],
        ];

        foreach ($internships as [$partnerSlug, $title, $slug, $location, $duration, $deadline, $quota, $status, $description, $requirements]) {
            Internship::updateOrCreate(
                ['slug' => $slug],
                [
                    'partner_id' => $partners[$partnerSlug],
                    'title' => $title,
                    'location' => $location,
                    'duration' => $duration,
                    'deadline' => $deadline,
                    'quota' => $quota,
                    'description' => $description,
                    'requirements' => $requirements,
                    'apply_url' => 'https://example.test/karir/'.$slug,
                    'status' => $status,
                ]
            );
        }
    }
}
