<?php

namespace Database\Factories;

use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Partner>
 */
class PartnerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();
        $slug = Str::slug($name).'-'.Str::lower(Str::random(4));

        return [
            'name' => $name,
            'slug' => $slug,
            'logo' => null,
            'industry' => fake()->randomElement([
                'Energi & Ketenagalistrikan',
                'Pertambangan',
                'Teknologi Informasi',
                'Konstruksi & Infrastruktur',
                'Agroindustri',
                'Manufaktur',
            ]),
            'website' => 'https://example.test/mitra/'.$slug,
            'description' => fake()->paragraphs(2, true),
            'is_active' => true,
        ];
    }
}
