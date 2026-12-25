<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Laboratorium '.fake()->unique()->words(2, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'category' => fake()->randomElement(['Laboratorium', 'Sumber Belajar', 'Layanan Mahasiswa']),
            'description' => fake()->paragraphs(2, true),
            'image' => null,
            'capacity' => fake()->numberBetween(20, 60).' mahasiswa per sesi',
            'location' => 'Gedung '.fake()->randomElement(['Teknik Elektro', 'Teknik Mesin', 'Perpustakaan']),
            'icon' => fake()->randomElement(['computer', 'menu_book', 'factory', 'science']),
            'is_active' => true,
        ];
    }
}
