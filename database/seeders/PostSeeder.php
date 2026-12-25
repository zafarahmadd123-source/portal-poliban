<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::where('role', User::ROLE_ADMIN)->value('id')
            ?? User::where('role', User::ROLE_EDITOR)->value('id');

        $posts = [
            [
                'title' => 'Poliban Resmikan Laboratorium Otomasi Industri Berbasis IoT',
                'slug' => 'poliban-resmikan-laboratorium-otomasi-industri-berbasis-iot',
                'type' => 'berita',
                'category' => 'Akademik',
                'excerpt' => 'Fasilitas baru untuk mendukung riset terapan mahasiswa Teknik Elektro dan Informatika.',
                'content' => "Politeknik Negeri Banjarmasin meresmikan Laboratorium Otomasi Industri berbasis Internet of Things (IoT).\n\nLaboratorium ini dilengkapi modul PLC, lini produksi mini, serta perangkat pemantauan jarak jauh untuk proyek kolaboratif bersama mitra industri.",
                'image' => 'images/lab_vokasi_industri.jpg',
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Tim Robotik Poliban Raih Juara Harapan Kontes Vokasi Nasional',
                'slug' => 'tim-robotik-poliban-raih-juara-harapan-kontes-vokasi-nasional',
                'type' => 'berita',
                'category' => 'Kemahasiswaan',
                'excerpt' => 'Inovasi robot inspeksi pipa industri berhasil menyisihkan 42 politeknik se-Indonesia.',
                'content' => "Tim robotik mahasiswa Politeknik Negeri Banjarmasin meraih juara harapan pada Kontes Vokasi Nasional 2026.\n\nKarya robot inspeksi pipa industri berbasis sensor visual ini meningkatkan keselamatan kerja dan efisiensi pemeliharaan.",
                'image' => null,
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Jadwal Registrasi Ulang & Pengisian KRS Semester Genap',
                'slug' => 'jadwal-registrasi-ulang-dan-pengisian-krs-semester-genap',
                'type' => 'pengumuman',
                'category' => 'Akademik',
                'excerpt' => 'Mahasiswa aktif diimbau memeriksa status UKT melalui Dashboard Akademik sebelum 10 Januari 2027.',
                'content' => "Direktorat Akademik mengumumkan jadwal registrasi ulang dan pengisian KRS semester genap tahun akademik 2026/2027.\n\nMahasiswa diimbau menyelesaikan pengisian KRS sesuai batas waktu program studi masing-masing.",
                'image' => null,
                'published_at' => now()->subDays(11),
            ],
            [
                'title' => 'Poliban Perluas Kemitraan Magang dengan Lima Mitra Industri Energi',
                'slug' => 'poliban-perluas-kemitraan-magang-dengan-lima-mitra-industri-energi',
                'type' => 'berita',
                'category' => 'Kerja Sama',
                'excerpt' => 'Penandatanganan kerja sama membuka lebih banyak kesempatan magang bersertifikat bagi mahasiswa vokasi.',
                'content' => "Politeknik Negeri Banjarmasin menandatangani perjanjian kerja sama dengan lima mitra industri di sektor energi.\n\nKerja sama mencakup kuota magang, pembimbing lapangan, dan penyelarasan kompetensi lulusan.",
                'image' => null,
                'published_at' => now()->subDays(15),
            ],
            [
                'title' => 'Mahasiswa Akuntansi Raih Juara Lomba Analisis Laporan Keuangan',
                'slug' => 'mahasiswa-akuntansi-raih-juara-lomba-analisis-laporan-keuangan',
                'type' => 'berita',
                'category' => 'Prestasi',
                'excerpt' => 'Tim mahasiswa D4 Akuntansi unggul dalam analisis rasio dan rekomendasi strategi keuangan perusahaan.',
                'content' => "Tim mahasiswa Program Studi D4 Akuntansi meraih juara pada kompetisi analisis laporan keuangan tingkat regional.\n\nMereka mempresentasikan analisis rasio keuangan dan rekomendasi strategi pengelolaan modal kerja.",
                'image' => null,
                'published_at' => now()->subDays(20),
            ],
            [
                'title' => 'Pembukaan Pendaftaran Program Magang Bersertifikat 2027',
                'slug' => 'pembukaan-pendaftaran-program-magang-bersertifikat-2027',
                'type' => 'pengumuman',
                'category' => 'Karier',
                'excerpt' => 'Mahasiswa aktif D3 dan D4 dapat mendaftar melalui katalog lowongan magang sesuai ketentuan.',
                'content' => "Program Magang Bersertifikat Politeknik Negeri Banjarmasin tahun 2027 resmi dibuka.\n\nSetiap lowongan mencantumkan posisi, persyaratan, kuota, lokasi, durasi, dan batas pendaftaran.",
                'image' => null,
                'published_at' => now()->subDays(25),
            ],
            [
                'title' => 'Workshop Kurikulum Berbasis Proyek Digelar di Kampus',
                'slug' => 'workshop-kurikulum-berbasis-proyek-digelar-di-kampus',
                'type' => 'berita',
                'category' => 'Akademik',
                'excerpt' => 'Dosen dan perwakilan industri menyelaraskan capaian pembelajaran berbasis kebutuhan dunia kerja.',
                'content' => "Politeknik Negeri Banjarmasin menyelenggarakan workshop penyelarasan kurikulum berbasis proyek bersama dosen dan perwakilan mitra industri.\n\nHasil workshop menjadi dasar pembaruan rencana pembelajaran semester.",
                'image' => null,
                'published_at' => now()->subDays(30),
            ],
            [
                'title' => 'Penandatanganan MoU Teaching Factory Teknik Mesin',
                'slug' => 'penandatanganan-mou-teaching-factory-teknik-mesin',
                'type' => 'berita',
                'category' => 'Kerja Sama',
                'excerpt' => 'Kolaborasi produksi dan pelatihan manufaktur presisi bersama mitra industri di Banjarmasin.',
                'content' => "Politeknik Negeri Banjarmasin menandatangani nota kesepahaman pengembangan Teaching Factory bidang manufaktur presisi.\n\nKerja sama mencakup penggunaan fasilitas bengkel dan penugasan proyek produksi mahasiswa.",
                'image' => 'images/lab_vokasi_industri.jpg',
                'published_at' => now()->subDays(35),
            ],
            [
                'title' => 'Layanan Konsultasi Karier & Penyusunan CV',
                'slug' => 'layanan-konsultasi-karier-penyusunan-cv',
                'type' => 'pengumuman',
                'category' => 'Kemahasiswaan',
                'excerpt' => 'Sesi konsultasi tersedia setiap Selasa dan Kamis di Pusat Karier Poliban.',
                'content' => "Pusat Karier Politeknik Negeri Banjarmasin membuka layanan konsultasi karier dan penyusunan CV bagi mahasiswa tingkat akhir dan alumni.\n\nLayanan tersedia setiap Selasa dan Kamis di Pusat Karier Poliban.",
                'image' => null,
                'published_at' => now()->subDays(40),
            ],
        ];

        foreach ($posts as $post) {
            Post::updateOrCreate(
                ['slug' => $post['slug']],
                [...$post, 'author_id' => $authorId]
            );
        }
    }
}
