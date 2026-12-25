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
                'title' => 'Profil Institusi',
                'slug' => 'profil-institusi',
                'content' => 'Politeknik Negeri Banjarmasin merupakan perguruan tinggi vokasi negeri di Kalimantan Selatan yang berfokus pada pendidikan terapan di bidang rekayasa dan tata niaga.',
                'meta_title' => 'Profil Institusi — Politeknik Negeri Banjarmasin',
                'meta_description' => 'Profil, visi, misi, dan gambaran umum Politeknik Negeri Banjarmasin.',
            ],
            [
                'title' => 'Visi & Misi',
                'slug' => 'visi-misi',
                'content' => 'Visi: Menjadi perguruan tinggi vokasi unggul yang menghasilkan lulusan kompeten, berdaya saing global, berjiwa wirausaha, dan berkomitmen pada pembangunan berkelanjutan.',
                'meta_title' => 'Visi & Misi — Politeknik Negeri Banjarmasin',
                'meta_description' => 'Visi dan misi Politeknik Negeri Banjarmasin.',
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
