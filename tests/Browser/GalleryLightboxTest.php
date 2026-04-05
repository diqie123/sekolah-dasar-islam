<?php

namespace Tests\Browser;

use App\Models\Gallery;
use App\Models\GalleryImage;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class GalleryLightboxTest extends DuskTestCase
{
    use DatabaseTruncation;

    public function test_gallery_lightbox_opens_on_image_click(): void
    {
        $gallery = Gallery::factory()->create(['title' => 'Galeri Dusk']);
        GalleryImage::factory()->create([
            'gallery_id' => $gallery->id,
            'image_path' => 'seed/galleries/dusk.jpg',
            'thumbnail_path' => null,
            'alt' => 'Foto Kegiatan',
            'sort_order' => 1,
        ]);

        $this->browse(function (Browser $browser) use ($gallery) {
            $browser->visitRoute('galeri.show', $gallery)
                ->assertSee('Galeri Dusk')
                ->click('button[data-lightbox-src]')
                ->assertVisible('#sdiLightbox')
                ->assertSee('Foto Kegiatan');
        });
    }
}
