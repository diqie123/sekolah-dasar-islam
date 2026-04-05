<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Gallery>
 */
class GalleryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(fake()->numberBetween(3, 6)),
            'description' => fake()->boolean(75) ? fake()->paragraphs(fake()->numberBetween(2, 4), true) : null,
            'category' => fake()->boolean(70) ? fake()->randomElement(['Kegiatan', 'Prestasi', 'Fasilitas', 'Ekstrakurikuler', 'Pembelajaran']) : null,
        ];
    }
}
