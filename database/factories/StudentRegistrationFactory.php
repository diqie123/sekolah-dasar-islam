<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudentRegistration>
 */
class StudentRegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_full_name' => fake()->name(),
            'student_nick_name' => fake()->boolean(60) ? fake()->firstName() : null,
            'birth_place' => fake()->city(),
            'birth_date' => fake()->dateTimeBetween('-12 years', '-6 years')->format('Y-m-d'),
            'gender' => fake()->randomElement(['laki-laki', 'perempuan']),
            'address' => fake()->address(),
            'parent_name' => fake()->name(),
            'parent_email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'target_grade' => (string) fake()->numberBetween(1, 6),
            'message' => fake()->boolean(55) ? fake()->paragraphs(fake()->numberBetween(1, 2), true) : null,
            'status' => fake()->randomElement(['new', 'processed', 'closed']),
        ];
    }
}
