<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\SiteLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedPortal();
    }

    public function test_all_public_index_pages_return_successful_response(): void
    {
        $paths = [
            '/',
            '/profil',
            '/program-studi',
            '/fasilitas',
            '/berita',
            '/mitra',
            '/magang',
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertStatus(200);
        }
    }

    public function test_home_page_displays_main_sections_and_database_content(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Pendidikan Vokasi Unggul')
            ->assertSee('Program Studi')
            ->assertSee('Berita &amp; Agenda Kampus', false)
            ->assertSee('Pengumuman Kampus')
            ->assertSee('Fasilitas Kampus')
            ->assertSee('Mitra Industri')
            ->assertSee('Lowongan Magang')
            ->assertSee('Tautan Sistem Informasi');
    }

    public function test_profile_greeting_and_footer_content_come_from_database(): void
    {
        Page::where('slug', 'sambutan-pimpinan')->update(['title' => 'Judul Sambutan Uji']);
        Page::where('slug', 'visi')->update(['content' => 'Visi Uji Database']);
        SiteLink::where('label', 'SIAKAD Poliban')->update(['label' => 'SIAKAD Uji Database']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Judul Sambutan Uji')
            ->assertSee('SIAKAD Uji Database');

        $this->get('/profil')
            ->assertOk()
            ->assertSee('Visi Uji Database');
    }

    public function test_study_program_detail_page_is_accessible_and_missing_slug_returns_404(): void
    {
        $this->get('/program-studi/d4-teknik-informatika')
            ->assertOk()
            ->assertSee('D4 Teknik Informatika')
            ->assertSee('Mata Kuliah Inti')
            ->assertSee('Prospek Karier');

        $this->get('/program-studi/program-tidak-ada')->assertNotFound();
    }

    public function test_news_search_filters_results_and_detail_page_is_accessible(): void
    {
        $this->get('/berita?q=robotik')
            ->assertOk()
            ->assertSee('Tim Robotik Poliban Raih Juara Harapan Kontes Vokasi Nasional')
            ->assertDontSee('Poliban Resmikan Laboratorium Otomasi Industri Berbasis IoT');

        $this->get('/berita?q=tidak-ada-kata-kunci')
            ->assertOk()
            ->assertSee('Berita tidak ditemukan');

        $this->get('/berita/poliban-resmikan-laboratorium-otomasi-industri-berbasis-iot')
            ->assertOk()
            ->assertSee('Poliban Resmikan Laboratorium Otomasi Industri Berbasis IoT')
            ->assertSee('Administrator Poliban');

        $this->get('/berita/berita-tidak-ada')->assertNotFound();
    }

    public function test_news_list_is_paginated(): void
    {
        $this->get('/berita')
            ->assertOk()
            ->assertSee('Menampilkan 1')
            ->assertSee('dari 9 berita');

        $this->get('/berita?page=2')
            ->assertOk()
            ->assertSee('Workshop Kurikulum Berbasis Proyek Digelar di Kampus')
            ->assertSee('Layanan Konsultasi Karier &amp; Penyusunan CV', false);
    }

    public function test_internship_filters_by_partner_and_status_and_detail_page_is_accessible(): void
    {
        $this->get('/magang')
            ->assertOk()
            ->assertSee('Lowongan Magang')
            ->assertSee('Magang Pengembang Aplikasi Web')
            ->assertDontSee('Magang Estimator Biaya Konstruksi');

        $this->get('/magang?partner=pt-digital-solusi-kalimantan&status=aktif')
            ->assertOk()
            ->assertSee('Magang Pengembang Aplikasi Web')
            ->assertDontSee('Magang Teknisi Pemeliharaan Listrik');

        $this->get('/magang?status=ditutup')
            ->assertOk()
            ->assertSee('Magang Estimator Biaya Konstruksi')
            ->assertDontSee('Magang Pengembang Aplikasi Web');

        $this->get('/magang/magang-pengembang-aplikasi-web')
            ->assertOk()
            ->assertSee('Magang Pengembang Aplikasi Web')
            ->assertSee('Persyaratan')
            ->assertSee('Cara Melamar');

        $this->get('/magang/lowongan-tidak-ada')->assertNotFound();
    }

    public function test_partners_page_displays_database_partners(): void
    {
        $this->get('/mitra')
            ->assertOk()
            ->assertSee('PT Digital Solusi Kalimantan')
            ->assertSee('Teknologi Informasi');
    }
}
