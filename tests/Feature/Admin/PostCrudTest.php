<?php

namespace Tests\Feature\Admin;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PostCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_posts(): void
    {
        $this->get('/admin/posts')->assertRedirect('/admin/login');
    }

    public function test_non_admin_forbidden_access_admin_posts(): void
    {
        $user = User::factory()->create(['is_admin' => false, 'role' => 'user']);
        $this->actingAs($user)
            ->get('/admin/posts')
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_create_update_and_delete_post(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->get('/admin/posts')->assertOk();
        $this->get('/admin/posts/create')->assertOk();

        Storage::fake('public');

        $payload = [
            'type' => 'berita',
            'title' => 'Berita SD Islam',
            'slug' => 'berita-sd-islam',
            'content' => 'Konten berita',
            'published_at' => now()->toDateTimeString(),
            'status' => 'published',
        ];

        if (! extension_loaded('gd') && ! extension_loaded('imagick')) {
            $response = $this->post('/admin/posts', $payload);
        } else {
            $response = $this->post('/admin/posts', [
                ...$payload,
                'featured_image' => UploadedFile::fake()->image('cover.jpg', 1400, 800),
            ]);
        }

        $response->assertRedirect();

        $post = Post::query()->firstOrFail();
        $this->assertSame('Berita SD Islam', $post->title);

        if ($post->featured_image) {
            Storage::disk('public')->assertExists($post->featured_image);
        }

        $updatePayload = [
            'type' => 'berita',
            'title' => 'Berita SD Islam Update',
            'slug' => 'berita-sd-islam-update',
            'content' => 'Konten berita update',
            'published_at' => now()->toDateTimeString(),
            'status' => 'draft',
        ];

        $this->put("/admin/posts/{$post->id}", $updatePayload)
            ->assertRedirect(route('admin.posts.edit', $post, absolute: false));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Berita SD Islam Update',
            'slug' => 'berita-sd-islam-update',
            'status' => 'draft',
        ]);

        $this->delete("/admin/posts/{$post->id}")
            ->assertRedirect(route('admin.posts.index', absolute: false));

        $this->assertSoftDeleted('posts', ['id' => $post->id]);
    }
}
