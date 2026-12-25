<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicSite\Concerns\ProvidesPortalSampleData;

class HomeController extends Controller
{
    use ProvidesPortalSampleData;

    public function index()
    {
        $internships = collect($this->internships());
        $partners = collect($this->partners());
        $activeInternships = $internships->where('status', 'aktif')->sortBy('deadline_iso')->values();

        return view('public.home', [
            'heroSlides' => $this->heroSlides(),
            'stats' => $this->institutionStats(),
            'greeting' => $this->leadershipGreeting(),
            'news' => collect($this->newsItems())->take(3)->values(),
            'announcements' => collect($this->announcements())->take(3)->values(),
            'studyPrograms' => collect($this->studyPrograms())->take(6)->values(),
            'facilities' => collect($this->facilities())->take(3)->values(),
            'partners' => $partners->where('is_active', true)->take(4)->values(),
            'activePartnerCount' => $partners->where('is_active', true)->count(),
            'internships' => $activeInternships->take(3)->values(),
            'activeInternshipCount' => $activeInternships->count(),
            'totalProgramCount' => collect($this->studyPrograms())->count(),
            'testimonials' => $this->testimonials(),
        ]);
    }
}
