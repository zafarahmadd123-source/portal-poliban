<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Internship;
use App\Models\Partner;
use App\Models\Post;
use App\Models\StudyProgram;
use App\Models\Testimonial;
use App\Support\PortalPresenter;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $programs = StudyProgram::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $partnersQuery = Partner::query()->where('is_active', true);
        $activePartnerCount = (clone $partnersQuery)->count();
        $partners = $partnersQuery->orderBy('name')->take(4)->get();

        $activeInternships = Internship::query()
            ->with('partner')
            ->where('status', 'aktif')
            ->whereHas('partner', fn ($query) => $query->where('is_active', true))
            ->orderBy('deadline')
            ->get();

        $news = Post::query()
            ->published()
            ->where('type', 'berita')
            ->with('author')
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        $announcements = Post::query()
            ->published()
            ->where('type', 'pengumuman')
            ->with('author')
            ->latest('published_at')
            ->latest('id')
            ->take(3)
            ->get();

        $facilities = Facility::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->take(3)
            ->get();

        $testimonials = Testimonial::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $heroSlides = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (HeroSlide $slide) => PortalPresenter::heroSlide($slide))
            ->all();

        return view('public.home', [
            'heroSlides' => $heroSlides,
            'stats' => PortalPresenter::stats(),
            'greeting' => PortalPresenter::greeting(),
            'news' => $news->map(fn (Post $post) => PortalPresenter::post($post)),
            'announcements' => $announcements->map(fn (Post $post) => PortalPresenter::announcement($post)),
            'studyPrograms' => $programs->take(6)->map(fn (StudyProgram $program) => PortalPresenter::studyProgram($program)),
            'facilities' => $facilities->map(fn (Facility $facility) => PortalPresenter::facility($facility)),
            'partners' => $partners->map(fn (Partner $partner) => PortalPresenter::partner($partner)),
            'activePartnerCount' => $activePartnerCount,
            'internships' => $activeInternships->take(3)->map(fn (Internship $internship) => PortalPresenter::internship($internship)),
            'activeInternshipCount' => $activeInternships->count(),
            'totalProgramCount' => $programs->count(),
            'testimonials' => $testimonials->map(fn (Testimonial $testimonial) => PortalPresenter::testimonial($testimonial)),
        ]);
    }
}
