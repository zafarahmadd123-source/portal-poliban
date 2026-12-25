<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ModuleController extends Controller
{
    /**
     * @var array<string, array{title: string, description: string, icon: string, access: string}>
     */
    private const MODULES = [
        'posts' => [
            'title' => 'Berita & Pengumuman',
            'description' => 'Kelola berita kampus dan pengumuman akademik yang tampil di halaman publik.',
            'icon' => 'newspaper',
            'access' => 'Admin & Editor',
        ],
        'announcements' => [
            'title' => 'Pengumuman',
            'description' => 'Kelola pengumuman kampus yang tampil di beranda dan halaman berita.',
            'icon' => 'campaign',
            'access' => 'Admin & Editor',
        ],
        'partners' => [
            'title' => 'Mitra Industri',
            'description' => 'Kelola data mitra industri, bidang usaha, logo, dan tautan resmi.',
            'icon' => 'factory',
            'access' => 'Admin & Editor',
        ],
        'internships' => [
            'title' => 'Lowongan Magang',
            'description' => 'Kelola lowongan magang, persyaratan, kuota, dan batas pendaftaran.',
            'icon' => 'work',
            'access' => 'Admin & Editor',
        ],
        'study-programs' => [
            'title' => 'Program Studi',
            'description' => 'Kelola informasi program studi jenjang D3 dan D4 terapan.',
            'icon' => 'school',
            'access' => 'Admin',
        ],
        'facilities' => [
            'title' => 'Fasilitas',
            'description' => 'Kelola daftar fasilitas kampus dan layanan mahasiswa.',
            'icon' => 'apartment',
            'access' => 'Admin',
        ],
        'hero-slides' => [
            'title' => 'Hero Slider',
            'description' => 'Kelola slide utama pada halaman beranda portal.',
            'icon' => 'view_carousel',
            'access' => 'Admin',
        ],
        'testimonials' => [
            'title' => 'Testimoni',
            'description' => 'Kelola testimoni alumni yang tampil di halaman beranda.',
            'icon' => 'format_quote',
            'access' => 'Admin',
        ],
        'site-links' => [
            'title' => 'Tautan Sistem',
            'description' => 'Kelola tautan sistem informasi pada footer portal.',
            'icon' => 'link',
            'access' => 'Admin',
        ],
        'pages' => [
            'title' => 'Halaman',
            'description' => 'Kelola halaman statis seperti profil, visi, dan misi institusi.',
            'icon' => 'description',
            'access' => 'Admin',
        ],
    ];

    public function show(string $module): View
    {
        abort_if(! array_key_exists($module, self::MODULES), 404);

        return view('admin.modules.placeholder', [
            'module' => self::MODULES[$module],
        ]);
    }
}
