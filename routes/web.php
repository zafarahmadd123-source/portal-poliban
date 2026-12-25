<?php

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
