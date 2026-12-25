<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Internship;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Post;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Berita & Pengumuman', 'value' => Post::count(), 'icon' => 'newspaper'],
                ['label' => 'Mitra Industri', 'value' => Partner::count(), 'icon' => 'factory'],
                ['label' => 'Lowongan Magang', 'value' => Internship::count(), 'icon' => 'work'],
                ['label' => 'Program Studi', 'value' => StudyProgram::count(), 'icon' => 'school'],
                ['label' => 'Fasilitas', 'value' => Facility::count(), 'icon' => 'apartment'],
                ['label' => 'Hero Slider', 'value' => HeroSlide::count(), 'icon' => 'view_carousel'],
                ['label' => 'Testimoni', 'value' => Testimonial::count(), 'icon' => 'format_quote'],
                ['label' => 'Tautan Sistem', 'value' => SiteLink::count(), 'icon' => 'link'],
                ['label' => 'Halaman', 'value' => Page::count(), 'icon' => 'description'],
                ['label' => 'Pengguna', 'value' => User::count(), 'icon' => 'group'],
            ],
        ]);
    }
}
