<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ContactMessage>
 */
class ContactMessageFactory extends Factory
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
            'email' => fake()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'subject' => fake()->sentence(fake()->numberBetween(3, 6)),
            'message' => fake()->paragraphs(fake()->numberBetween(2, 5), true),
            'read_at' => fake()->boolean(40) ? fake()->dateTimeBetween('-2 weeks', 'now') : null,
        ];
    }
}
