<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\GreetingController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\InternshipController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VisionMissionController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicSite\FacilityController as PublicFacilityController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\InternshipController as PublicInternshipController;
use App\Http\Controllers\PublicSite\NewsController;
use App\Http\Controllers\PublicSite\PartnerController as PublicPartnerController;
use App\Http\Controllers\PublicSite\ProfileController;
use App\Http\Controllers\PublicSite\StudyProgramController as PublicStudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
Route::get('/program-studi', [PublicStudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [PublicStudyProgramController::class, 'show'])->name('study-programs.show');
Route::get('/fasilitas', [PublicFacilityController::class, 'index'])->name('facilities.index');
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/mitra', [PublicPartnerController::class, 'index'])->name('partners.index');
Route::get('/magang', [PublicInternshipController::class, 'index'])->name('internships.index');
Route::get('/magang/{slug}', [PublicInternshipController::class, 'show'])->name('internships.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin,editor'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
    Route::get('/berita/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/berita', [PostController::class, 'store'])->name('posts.store');
    Route::get('/berita/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/berita/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/berita/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

    Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/pengumuman/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/pengumuman', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/pengumuman/{post}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/pengumuman/{post}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/pengumuman/{post}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/mitra', [PartnerController::class, 'index'])->name('partners.index');
    Route::get('/mitra/create', [PartnerController::class, 'create'])->name('partners.create');
    Route::post('/mitra', [PartnerController::class, 'store'])->name('partners.store');
    Route::get('/mitra/{partner}/edit', [PartnerController::class, 'edit'])->name('partners.edit');
    Route::put('/mitra/{partner}', [PartnerController::class, 'update'])->name('partners.update');
    Route::delete('/mitra/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');

    Route::get('/magang', [InternshipController::class, 'index'])->name('internships.index');
    Route::get('/magang/create', [InternshipController::class, 'create'])->name('internships.create');
    Route::post('/magang', [InternshipController::class, 'store'])->name('internships.store');
    Route::get('/magang/{internship}/edit', [InternshipController::class, 'edit'])->name('internships.edit');
    Route::put('/magang/{internship}', [InternshipController::class, 'update'])->name('internships.update');
    Route::delete('/magang/{internship}', [InternshipController::class, 'destroy'])->name('internships.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/hero-slider', [HeroSlideController::class, 'index'])->name('hero-slides.index');
    Route::get('/hero-slider/create', [HeroSlideController::class, 'create'])->name('hero-slides.create');
    Route::post('/hero-slider', [HeroSlideController::class, 'store'])->name('hero-slides.store');
    Route::get('/hero-slider/{heroSlide}/edit', [HeroSlideController::class, 'edit'])->name('hero-slides.edit');
    Route::put('/hero-slider/{heroSlide}', [HeroSlideController::class, 'update'])->name('hero-slides.update');
    Route::delete('/hero-slider/{heroSlide}', [HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');

    Route::get('/sambutan-pimpinan', [GreetingController::class, 'edit'])->name('greeting.edit');
    Route::put('/sambutan-pimpinan', [GreetingController::class, 'update'])->name('greeting.update');

    Route::get('/visi-misi', [VisionMissionController::class, 'edit'])->name('vision-mission.edit');
    Route::put('/visi-misi', [VisionMissionController::class, 'update'])->name('vision-mission.update');

    Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
    Route::get('/program-studi/create', [StudyProgramController::class, 'create'])->name('study-programs.create');
    Route::post('/program-studi', [StudyProgramController::class, 'store'])->name('study-programs.store');
    Route::get('/program-studi/{studyProgram}/edit', [StudyProgramController::class, 'edit'])->name('study-programs.edit');
    Route::put('/program-studi/{studyProgram}', [StudyProgramController::class, 'update'])->name('study-programs.update');
    Route::delete('/program-studi/{studyProgram}', [StudyProgramController::class, 'destroy'])->name('study-programs.destroy');

    Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
    Route::get('/fasilitas/create', [FacilityController::class, 'create'])->name('facilities.create');
    Route::post('/fasilitas', [FacilityController::class, 'store'])->name('facilities.store');
    Route::get('/fasilitas/{facility}/edit', [FacilityController::class, 'edit'])->name('facilities.edit');
    Route::put('/fasilitas/{facility}', [FacilityController::class, 'update'])->name('facilities.update');
    Route::delete('/fasilitas/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

    Route::get('/testimoni', [TestimonialController::class, 'index'])->name('testimonials.index');
    Route::get('/testimoni/create', [TestimonialController::class, 'create'])->name('testimonials.create');
    Route::post('/testimoni', [TestimonialController::class, 'store'])->name('testimonials.store');
    Route::get('/testimoni/{testimonial}/edit', [TestimonialController::class, 'edit'])->name('testimonials.edit');
    Route::put('/testimoni/{testimonial}', [TestimonialController::class, 'update'])->name('testimonials.update');
    Route::delete('/testimoni/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonials.destroy');

    Route::get('/tautan-sistem', [SiteLinkController::class, 'index'])->name('site-links.index');
    Route::get('/tautan-sistem/create', [SiteLinkController::class, 'create'])->name('site-links.create');
    Route::post('/tautan-sistem', [SiteLinkController::class, 'store'])->name('site-links.store');
    Route::get('/tautan-sistem/{siteLink}/edit', [SiteLinkController::class, 'edit'])->name('site-links.edit');
    Route::put('/tautan-sistem/{siteLink}', [SiteLinkController::class, 'update'])->name('site-links.update');
    Route::delete('/tautan-sistem/{siteLink}', [SiteLinkController::class, 'destroy'])->name('site-links.destroy');

    Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
    Route::get('/pengguna/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
    Route::get('/pengguna/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');
});
