<?php

namespace Database\Factories;

use App\Models\SiteLink;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<SiteLink>
 */
class SiteLinkFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $label = fake()->unique()->words(2, true);

        return [
            'label' => Str::title($label),
            'url' => 'https://example.test/'.Str::slug($label),
            'icon' => fake()->randomElement(['menu_book', 'laptop_chromebook', 'login', 'school']),
            'category' => 'Sistem Informasi',
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
