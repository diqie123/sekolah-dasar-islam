<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Database\Seeder;

class GalleryImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $galleries = Gallery::query()->get();

        foreach ($galleries as $gallery) {
            $count = random_int(4, 10);

            for ($i = 1; $i <= $count; $i++) {
                GalleryImage::factory()->create([
                    'gallery_id' => $gallery->id,
                    'alt' => $gallery->title,
                    'sort_order' => $i,
                ]);
            }
        }
    }
}
