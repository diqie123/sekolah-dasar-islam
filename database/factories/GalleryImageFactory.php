<?php

namespace Database\Factories;

use App\Models\Gallery;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GalleryImage>
 */
class GalleryImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'gallery_id' => Gallery::factory(),
            'image_path' => 'seed/galleries/'.Str::uuid().'.jpg',
            'thumbnail_path' => fake()->boolean(80) ? 'seed/galleries/thumbs/'.Str::uuid().'.jpg' : null,
            'alt' => fake()->boolean(70) ? fake()->sentence(4) : null,
            'sort_order' => fake()->numberBetween(1, 30),
        ];
    }
}
