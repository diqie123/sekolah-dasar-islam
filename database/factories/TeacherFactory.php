<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Teacher>
 */
class TeacherFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'position' => fake()->boolean(80) ? fake()->randomElement(['Kepala Sekolah', 'Wali Kelas', 'Guru Mapel', 'Pembina']) : null,
            'subject' => fake()->boolean(70) ? fake()->randomElement(['Tahfizh', 'Tahsin', 'Matematika', 'Bahasa Indonesia', 'IPA', 'Bahasa Arab', 'PJOK']) : null,
            'photo' => null,
            'short_bio' => fake()->boolean(80) ? fake()->paragraphs(fake()->numberBetween(1, 3), true) : null,
        ];
    }
}
