<?php

namespace Database\Factories;

use App\Models\Internship;
use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Internship>
 */
class InternshipFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = 'Magang '.fake()->unique()->jobTitle();

        return [
            'partner_id' => Partner::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'location' => fake()->city().', Kalimantan Selatan',
            'duration' => fake()->randomElement(['3 Bulan', '4 Bulan', '5 Bulan', '6 Bulan']),
            'deadline' => now()->addDays(fake()->numberBetween(14, 60))->toDateString(),
            'quota' => fake()->numberBetween(2, 10),
            'description' => fake()->paragraphs(2, true),
            'requirements' => implode("\n", fake()->sentences(4)),
            'apply_url' => 'https://example.test/karir/'.Str::slug($title),
            'status' => fake()->randomElement(['aktif', 'aktif', 'ditutup']),
        ];
    }
}
