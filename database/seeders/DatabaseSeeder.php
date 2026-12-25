<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            HeroSlideSeeder::class,
            PageSeeder::class,
            PostSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            TestimonialSeeder::class,
            SiteLinkSeeder::class,
            PartnerSeeder::class,
            InternshipSeeder::class,
        ]);
    }
}
