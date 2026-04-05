<?php

namespace Tests\Feature\Admin;

use App\Models\Gallery;
use App\Models\GalleryImage;
use App\Models\Post;
use App\Models\Program;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadsTest extends TestCase
{
    use RefreshDatabase;

    private function skipIfNoImageDriver(): void
    {
        if (! extension_loaded('gd') && ! extension_loaded('imagick')) {
            $this->markTestSkipped('GD/Imagick tidak aktif, skip test upload image.');
        }
    }

    private function assertStoredImageHasDimensions(string $path, int $expectedWidth, int $expectedHeight): void
    {
        $absolutePath = Storage::disk('public')->path($path);

        $size = @getimagesize($absolutePath);

        $this->assertIsArray($size, 'Gagal membaca ukuran gambar: '.$absolutePath);
        $this->assertSame($expectedWidth, $size[0] ?? null);
        $this->assertSame($expectedHeight, $size[1] ?? null);
    }

    public function test_admin_post_featured_image_is_saved_and_old_file_deleted_on_update(): void
    {
        $this->skipIfNoImageDriver();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Storage::fake('public');

        $this->post('/admin/posts', [
            'type' => 'berita',
            'title' => 'Berita SD Islam',
            'slug' => 'berita-sd-islam',
            'content' => 'Konten berita',
            'published_at' => now()->toDateTimeString(),
            'status' => 'published',
            'featured_image' => UploadedFile::fake()->image('cover.jpg', 1400, 800),
        ])->assertRedirect();

        $post = Post::query()->firstOrFail();
        $this->assertNotNull($post->featured_image);
        $this->assertTrue(Storage::disk('public')->exists($post->featured_image));
        $this->assertStoredImageHasDimensions($post->featured_image, 1200, 630);

        $oldPath = $post->featured_image;

        $this->put("/admin/posts/{$post->id}", [
            'type' => 'berita',
            'title' => 'Berita SD Islam Update',
            'slug' => 'berita-sd-islam-update',
            'content' => 'Konten berita update',
            'published_at' => now()->toDateTimeString(),
            'status' => 'draft',
            'featured_image' => UploadedFile::fake()->image('cover2.jpg', 1400, 800),
        ])->assertRedirect(route('admin.posts.edit', $post, absolute: false));

        $post = $post->fresh();
        $this->assertNotNull($post->featured_image);
        $this->assertNotSame($oldPath, $post->featured_image);
        $this->assertTrue(Storage::disk('public')->exists($post->featured_image));
        $this->assertStoredImageHasDimensions($post->featured_image, 1200, 630);
        $this->assertFalse(Storage::disk('public')->exists($oldPath));
    }

    public function test_admin_teacher_photo_is_saved_and_old_file_deleted_on_update(): void
    {
        $this->skipIfNoImageDriver();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Storage::fake('public');

        $this->post('/admin/teachers', [
            'name' => 'Ust. Ahmad',
            'position' => 'Wali Kelas',
            'subject' => 'Tahfizh',
            'short_bio' => 'Bio',
            'photo' => UploadedFile::fake()->image('photo.jpg', 900, 900),
        ])->assertRedirect();

        $teacher = Teacher::query()->firstOrFail();
        $this->assertNotNull($teacher->photo);
        $this->assertTrue(Storage::disk('public')->exists($teacher->photo));
        $this->assertStoredImageHasDimensions($teacher->photo, 800, 800);

        $oldPath = $teacher->photo;

        $this->put("/admin/teachers/{$teacher->id}", [
            'name' => 'Ust. Ahmad Update',
            'position' => 'Koordinator',
            'subject' => 'Tahfizh',
            'short_bio' => 'Bio update',
            'photo' => UploadedFile::fake()->image('photo2.jpg', 900, 900),
        ])->assertRedirect(route('admin.teachers.edit', $teacher, absolute: false));

        $teacher = $teacher->fresh();
        $this->assertNotNull($teacher->photo);
        $this->assertNotSame($oldPath, $teacher->photo);
        $this->assertTrue(Storage::disk('public')->exists($teacher->photo));
        $this->assertStoredImageHasDimensions($teacher->photo, 800, 800);
        $this->assertFalse(Storage::disk('public')->exists($oldPath));
    }

    public function test_admin_program_icon_is_saved_and_old_file_deleted_on_update(): void
    {
        $this->skipIfNoImageDriver();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Storage::fake('public');

        $this->post('/admin/programs', [
            'name' => "Tahfizh Al-Qur'an",
            'description' => 'Deskripsi',
            'category' => 'Akademik',
            'icon_path' => UploadedFile::fake()->image('icon.jpg', 512, 512),
        ])->assertRedirect();

        $program = Program::query()->firstOrFail();
        $this->assertNotNull($program->icon_path);
        $this->assertTrue(Storage::disk('public')->exists($program->icon_path));
        $this->assertStoredImageHasDimensions($program->icon_path, 256, 256);

        $oldPath = $program->icon_path;

        $this->put("/admin/programs/{$program->id}", [
            'name' => "Tahfizh Al-Qur'an Lanjutan",
            'description' => 'Update',
            'category' => 'Akademik',
            'icon_path' => UploadedFile::fake()->image('icon2.jpg', 512, 512),
        ])->assertRedirect(route('admin.programs.edit', $program, absolute: false));

        $program = $program->fresh();
        $this->assertNotNull($program->icon_path);
        $this->assertNotSame($oldPath, $program->icon_path);
        $this->assertTrue(Storage::disk('public')->exists($program->icon_path));
        $this->assertStoredImageHasDimensions($program->icon_path, 256, 256);
        $this->assertFalse(Storage::disk('public')->exists($oldPath));
    }

    public function test_admin_gallery_upload_saves_image_file(): void
    {
        $this->skipIfNoImageDriver();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Storage::fake('public');

        $this->post('/admin/galleries', [
            'title' => 'Galeri Kegiatan',
            'description' => 'Dokumentasi',
            'category' => 'Kegiatan',
            'images' => [
                UploadedFile::fake()->image('img1.jpg', 1200, 800),
            ],
        ])->assertRedirect();

        $gallery = Gallery::query()->firstOrFail();
        $image = GalleryImage::query()->where('gallery_id', $gallery->id)->firstOrFail();

        $this->assertNotNull($image->image_path);
        $this->assertNotNull($image->thumbnail_path);
        $this->assertTrue(Storage::disk('public')->exists($image->image_path));
        $this->assertTrue(Storage::disk('public')->exists($image->thumbnail_path));
        $this->assertStoredImageHasDimensions($image->thumbnail_path, 900, 600);
    }

    public function test_admin_gallery_image_destroy_deletes_files(): void
    {
        $this->skipIfNoImageDriver();

        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Storage::fake('public');

        $this->post('/admin/galleries', [
            'title' => 'Galeri Kegiatan',
            'description' => 'Dokumentasi',
            'category' => 'Kegiatan',
            'images' => [
                UploadedFile::fake()->image('img1.jpg', 1200, 800),
            ],
        ])->assertRedirect();

        $image = GalleryImage::query()->firstOrFail();
        $this->assertNotNull($image->image_path);
        $this->assertNotNull($image->thumbnail_path);
        $this->assertTrue(Storage::disk('public')->exists($image->image_path));
        $this->assertTrue(Storage::disk('public')->exists($image->thumbnail_path));

        $this->delete(route('admin.gallery-images.destroy', $image, absolute: false))
            ->assertRedirect();

        $this->assertFalse(Storage::disk('public')->exists($image->image_path));
        $this->assertFalse(Storage::disk('public')->exists($image->thumbnail_path));
    }
}
