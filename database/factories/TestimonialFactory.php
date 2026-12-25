<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'program' => 'Alumni '.fake()->randomElement(['D4 Teknik Informatika', 'D4 Akuntansi', 'D4 Teknik Listrik']),
            'role' => fake()->jobTitle(),
            'quote' => fake()->paragraphs(2, true),
            'photo' => null,
            'sort_order' => fake()->numberBetween(0, 10),
            'is_active' => true,
        ];
    }
}
