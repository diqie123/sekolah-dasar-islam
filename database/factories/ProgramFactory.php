<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Program>
 */
class ProgramFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(fake()->numberBetween(2, 4), true),
            'description' => fake()->boolean(85) ? fake()->paragraphs(fake()->numberBetween(2, 5), true) : null,
            'category' => fake()->boolean(80) ? fake()->randomElement(['Akademik', 'Tahfizh', 'Hadroh', 'Pramuka Islami', 'Adab & Karakter']) : null,
            'icon_path' => null,
        ];
    }
}
