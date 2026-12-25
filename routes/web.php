<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ModuleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PublicSite\FacilityController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\InternshipController;
use App\Http\Controllers\PublicSite\NewsController;
use App\Http\Controllers\PublicSite\PartnerController;
use App\Http\Controllers\PublicSite\ProfileController;
use App\Http\Controllers\PublicSite\StudyProgramController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [ProfileController::class, 'index'])->name('profile');
Route::get('/program-studi', [StudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [StudyProgramController::class, 'show'])->name('study-programs.show');
Route::get('/fasilitas', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/mitra', [PartnerController::class, 'index'])->name('partners.index');
Route::get('/magang', [InternshipController::class, 'index'])->name('internships.index');
Route::get('/magang/{slug}', [InternshipController::class, 'show'])->name('internships.show');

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

    Route::get('/berita', [ModuleController::class, 'show'])
        ->defaults('module', 'posts')
        ->middleware('can:viewAny,App\Models\Post')
        ->name('posts.index');

    Route::get('/pengumuman', [ModuleController::class, 'show'])
        ->defaults('module', 'announcements')
        ->middleware('can:viewAny,App\Models\Post')
        ->name('announcements.index');

    Route::get('/mitra', [ModuleController::class, 'show'])
        ->defaults('module', 'partners')
        ->middleware('can:viewAny,App\Models\Partner')
        ->name('partners.index');

    Route::get('/magang', [ModuleController::class, 'show'])
        ->defaults('module', 'internships')
        ->middleware('can:viewAny,App\Models\Internship')
        ->name('internships.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pengguna', [UserController::class, 'index'])
        ->middleware('can:viewAny,App\Models\User')
        ->name('users.index');

    Route::get('/program-studi', [ModuleController::class, 'show'])
        ->defaults('module', 'study-programs')
        ->middleware('can:viewAny,App\Models\StudyProgram')
        ->name('study-programs.index');

    Route::get('/fasilitas', [ModuleController::class, 'show'])
        ->defaults('module', 'facilities')
        ->middleware('can:viewAny,App\Models\Facility')
        ->name('facilities.index');

    Route::get('/hero-slider', [ModuleController::class, 'show'])
        ->defaults('module', 'hero-slides')
        ->middleware('can:viewAny,App\Models\HeroSlide')
        ->name('hero-slides.index');

    Route::get('/testimoni', [ModuleController::class, 'show'])
        ->defaults('module', 'testimonials')
        ->middleware('can:viewAny,App\Models\Testimonial')
        ->name('testimonials.index');

    Route::get('/tautan-sistem', [ModuleController::class, 'show'])
        ->defaults('module', 'site-links')
        ->middleware('can:viewAny,App\Models\SiteLink')
        ->name('site-links.index');

    Route::get('/halaman', [ModuleController::class, 'show'])
        ->defaults('module', 'pages')
        ->middleware('can:viewAny,App\Models\Page')
        ->name('pages.index');
});
