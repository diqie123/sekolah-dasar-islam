<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(fake()->numberBetween(4, 8));

        return [
            'title' => Str::of($title)->trim('.')->toString(),
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1000, 9999),
            'type' => 'berita',
            'excerpt' => null,
            'content' => fake()->paragraphs(fake()->numberBetween(6, 12), true),
            'featured_image' => null,
            'attachment_path' => null,
            'external_url' => null,
            'event_date' => null,
            'location' => null,
            'sort_order' => 0,
            'published_at' => fake()->boolean(70) ? fake()->dateTimeBetween('-6 months', 'now') : null,
            'status' => fake()->randomElement(['draft', 'published']),
        ];
    }
}
