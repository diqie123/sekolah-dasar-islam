<?php

namespace Tests\Unit\Models;

use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_gallery_fillable_and_relationship(): void
    {
        $gallery = new Gallery;

        $this->assertSame([
            'title',
            'description',
            'category',
        ], $gallery->getFillable());

        $created = Gallery::factory()->create([
            'title' => 'Kegiatan Tahfizh',
        ]);

        $image = GalleryImage::factory()->create([
            'gallery_id' => $created->id,
            'image_path' => 'galleries/images/test.jpg',
            'thumbnail_path' => null,
            'alt' => 'Kegiatan Tahfizh',
            'sort_order' => 1,
        ]);

        $this->assertTrue($created->images()->whereKey($image->id)->exists());
    }

    public function test_gallery_image_casts_and_belongs_to_gallery(): void
    {
        $gallery = Gallery::factory()->create();
        $img = GalleryImage::factory()->create([
            'gallery_id' => $gallery->id,
            'sort_order' => 5,
        ]);

        $this->assertSame('integer', $img->getCasts()['sort_order'] ?? null);
        $this->assertTrue($img->gallery()->whereKey($gallery->id)->exists());
    }

    public function test_gallery_soft_deletes(): void
    {
        $gallery = Gallery::factory()->create();
        $gallery->delete();

        $this->assertSoftDeleted('galleries', ['id' => $gallery->id]);
    }
}
