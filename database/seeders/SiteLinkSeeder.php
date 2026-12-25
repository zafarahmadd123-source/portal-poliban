<?php

namespace Database\Seeders;

use App\Models\SiteLink;
use Illuminate\Database\Seeder;

class SiteLinkSeeder extends Seeder
{
    public function run(): void
    {
        $links = [
            ['SIAKAD Poliban', 'https://example.test/siakad', 'menu_book', 'Sistem Informasi Akademik', 1],
            ['E-Learning LMS', 'https://example.test/lms', 'laptop_chromebook', 'Pembelajaran Daring', 2],
            ['Portal SSO', 'https://example.test/sso', 'login', 'Gerbang Layanan', 3],
            ['Perpustakaan Digital', 'https://example.test/perpustakaan', 'local_library', 'Sumber Belajar', 4],
            ['PMB Poliban', 'https://example.test/pmb', 'school', 'Penerimaan Mahasiswa Baru', 5],
            ['Email Kampus', 'https://example.test/email', 'mail', 'Layanan Komunikasi', 6],
        ];

        foreach ($links as [$label, $url, $icon, $category, $sortOrder]) {
            SiteLink::updateOrCreate(
                ['label' => $label],
                [
                    'url' => $url,
                    'icon' => $icon,
                    'category' => $category,
                    'sort_order' => $sortOrder,
                    'is_active' => true,
                ]
            );
        }
    }
}
