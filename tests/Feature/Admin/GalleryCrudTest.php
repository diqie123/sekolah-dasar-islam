<?php

namespace Tests\Feature\Admin;

use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GalleryCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_galleries(): void
    {
        $this->get('/admin/galleries')->assertRedirect('/admin/login');
    }

    public function test_non_admin_forbidden_access_admin_galleries(): void
    {
        $user = User::factory()->create(['is_admin' => false, 'role' => 'user']);
        $this->actingAs($user)
            ->get('/admin/galleries')
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_create_update_and_delete_gallery_with_images(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Storage::fake('public');

        $create = $this->post('/admin/galleries', [
            'title' => 'Galeri Kegiatan',
            'description' => 'Dokumentasi kegiatan',
            'category' => 'Kegiatan',
            'images' => [
                UploadedFile::fake()->image('img1.jpg', 1200, 800),
            ],
        ]);

        $create->assertRedirect();

        $gallery = Gallery::query()->firstOrFail();
        $this->assertDatabaseHas('galleries', ['id' => $gallery->id, 'title' => 'Galeri Kegiatan']);

        $image = GalleryImage::query()->where('gallery_id', $gallery->id)->firstOrFail();
        Storage::disk('public')->assertExists($image->image_path);

        $update = $this->put("/admin/galleries/{$gallery->id}", [
            'title' => 'Galeri Kegiatan Update',
            'description' => 'Dokumentasi kegiatan update',
            'category' => 'Kegiatan',
            'images' => [
                UploadedFile::fake()->image('img2.jpg', 1200, 800),
            ],
        ]);

        $update->assertRedirect(route('admin.galleries.edit', $gallery, absolute: false));

        $this->assertDatabaseHas('galleries', ['id' => $gallery->id, 'title' => 'Galeri Kegiatan Update']);

        $imageToDelete = GalleryImage::query()->where('gallery_id', $gallery->id)->oldest('id')->firstOrFail();
        $this->delete(route('admin.gallery-images.destroy', $imageToDelete, absolute: false))
            ->assertRedirect(route('admin.galleries.edit', $gallery, absolute: false));

        $this->assertSoftDeleted('gallery_images', ['id' => $imageToDelete->id]);

        $this->delete("/admin/galleries/{$gallery->id}")
            ->assertRedirect(route('admin.galleries.index', absolute: false));

        $this->assertSoftDeleted('galleries', ['id' => $gallery->id]);
    }
}
