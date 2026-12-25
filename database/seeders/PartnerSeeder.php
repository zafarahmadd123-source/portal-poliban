<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;

class PartnerSeeder extends Seeder
{
    public function run(): void
    {
        $partners = [
            ['PT Energi Nusantara Kalsel', 'pt-energi-nusantara-kalsel', 'Energi & Ketenagalistrikan', 'Perusahaan penyedia layanan pembangkitan dan distribusi energi listrik di Kalimantan Selatan.'],
            ['PT Tambang Sejahtera Bersama', 'pt-tambang-sejahtera-bersama', 'Pertambangan', 'Mitra industri pertambangan yang berfokus pada operasi berkelanjutan dan keselamatan kerja.'],
            ['PT Digital Solusi Kalimantan', 'pt-digital-solusi-kalimantan', 'Teknologi Informasi', 'Perusahaan pengembangan aplikasi dan transformasi digital.'],
            ['PT Konstruksi Mandiri Banua', 'pt-konstruksi-mandiri-banua', 'Konstruksi & Infrastruktur', 'Kontraktor infrastruktur jalan, jembatan, dan bangunan gedung.'],
            ['PT Agro Industri Barito', 'pt-agro-industri-barito', 'Agroindustri', 'Perusahaan pengolahan hasil pertanian dan pengendalian mutu produksi.'],
            ['CV Manufaktur Presisi Banjarmasin', 'cv-manufaktur-presisi-banjarmasin', 'Manufaktur', 'Usaha manufaktur komponen mesin dengan layanan CNC dan perakitan presisi.'],
            ['PT Konsultan Keuangan Banua', 'pt-konsultan-keuangan-banua', 'Jasa Keuangan & Akuntansi', 'Kantor jasa akuntansi dan perpajakan untuk klien UMKM dan perusahaan.'],
        ];

        foreach ($partners as [$name, $slug, $industry, $description]) {
            Partner::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'industry' => $industry,
                    'website' => 'https://example.test/mitra/'.$slug,
                    'description' => $description,
                    'logo' => null,
                    'is_active' => true,
                ]
            );
        }
    }
}
