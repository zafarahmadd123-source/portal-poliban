<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Menyiapkan Tenaga Vokasi yang Adaptif terhadap Perubahan Industri',
                'slug' => 'sambutan-pimpinan',
                'content' => "Assalamu'alaikum warahmatullahi wabarakatuh. Selamat datang di portal resmi Politeknik Negeri Banjarmasin. Portal ini hadir sebagai pintu informasi kampus, layanan akademik, serta jembatan kolaborasi antara sivitas akademika dan mitra industri.\n\nKami berkomitmen menghadirkan pendidikan vokasi yang berorientasi pada kompetensi kerja, penguasaan teknologi terapan, dan karakter profesional. Melalui kemitraan industri, program magang bersertifikat, serta pembelajaran berbasis proyek, mahasiswa dibimbing menjadi lulusan yang siap kerja dan berdaya saing.\n\nTerima kasih atas kepercayaan dan dukungan seluruh pihak. Mari bersama membangun ekosistem pendidikan vokasi yang berdampak nyata bagi masyarakat dan pembangunan daerah.",
                'meta_title' => 'Sambutan Pimpinan — Politeknik Negeri Banjarmasin',
                'meta_description' => 'Sambutan Direktur Politeknik Negeri Banjarmasin.',
            ],
            [
                'title' => 'Visi',
                'slug' => 'visi',
                'content' => 'Menjadi perguruan tinggi vokasi unggul yang menghasilkan lulusan kompeten, berdaya saing global, berjiwa wirausaha, dan berkomitmen pada pembangunan berkelanjutan.',
                'meta_title' => 'Visi — Politeknik Negeri Banjarmasin',
                'meta_description' => 'Visi Politeknik Negeri Banjarmasin.',
            ],
            [
                'title' => 'Misi',
                'slug' => 'misi',
                'content' => "Menyelenggarakan pendidikan vokasi berbasis kompetensi dan proyek industri yang selaras dengan kebutuhan dunia kerja.\nMengembangkan penelitian terapan dan inovasi yang memberikan solusi bagi masyarakat serta mitra industri.\nMelaksanakan pengabdian kepada masyarakat untuk meningkatkan kesejahteraan dan kemandirian daerah.\nMembangun kemitraan strategis dengan industri, pemerintah, dan perguruan tinggi dalam dan luar negeri.\nMenguatkan tata kelola institusi yang transparan, akuntabel, dan berorientasi pada mutu.",
                'meta_title' => 'Misi — Politeknik Negeri Banjarmasin',
                'meta_description' => 'Misi Politeknik Negeri Banjarmasin.',
            ],
            [
                'title' => 'Profil Institusi',
                'slug' => 'profil',
                'content' => "Politeknik Negeri Banjarmasin merupakan perguruan tinggi vokasi negeri di Kalimantan Selatan yang berfokus pada pendidikan terapan di bidang rekayasa dan tata niaga. Pembelajaran dirancang dengan porsi praktik yang besar dan melibatkan mitra industri secara aktif.\n\nMelalui lima jurusan dan program studi jenjang D3 serta D4 terapan, Poliban menyiapkan lulusan yang menguasai kompetensi teknis, berkarakter profesional, serta mampu beradaptasi dengan perkembangan teknologi dan kebutuhan industri.\n\nEkosistem pembelajaran didukung laboratorium terapan, Teaching Factory, sertifikasi kompetensi, dan jaringan mitra industri yang membuka kesempatan magang serta penyerapan lulusan.",
                'meta_title' => 'Profil Institusi — Politeknik Negeri Banjarmasin',
                'meta_description' => 'Gambaran umum Politeknik Negeri Banjarmasin.',
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                [...$page, 'is_published' => true]
            );
        }
    }
}
