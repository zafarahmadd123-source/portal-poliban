<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->jobTitle().' '.fake()->unique()->numerify('##');

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(5)),
            'degree' => fake()->randomElement(['D3', 'D4']),
            'department' => fake()->randomElement([
                'Teknik Elektro & Informatika',
                'Teknik Sipil & Kebumian',
                'Teknik Mesin',
                'Akuntansi',
                'Administrasi Bisnis',
            ]),
            'accreditation' => fake()->randomElement(['Baik', 'Baik Sekali', 'Unggul']),
            'duration' => fake()->randomElement(['6 Semester', '8 Semester']),
            'credits' => fake()->randomElement([114, 144]),
            'description' => fake()->paragraphs(2, true),
            'image' => null,
            'is_active' => true,
        ];
    }
}
