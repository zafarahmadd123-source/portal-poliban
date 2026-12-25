<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'badge' => 'Kampus Vokasi Unggulan',
            'title' => fake()->sentence(7),
            'subtitle' => fake()->paragraphs(1, true),
            'image' => 'images/hero_kampus_poliban.jpg',
            'cta_label' => 'Selengkapnya',
            'cta_url' => '/program-studi',
            'secondary_cta_label' => 'Hubungi Kami',
            'secondary_cta_url' => '/profil',
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
