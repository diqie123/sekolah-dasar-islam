<?php

namespace Tests\Unit\Models;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_post_fillable_and_casts(): void
    {
        $post = new Post;

        $this->assertSame([
            'title',
            'slug',
            'type',
            'excerpt',
            'content',
            'featured_image',
            'attachment_path',
            'external_url',
            'event_date',
            'location',
            'sort_order',
            'published_at',
            'status',
        ], $post->getFillable());

        $this->assertSame('datetime', $post->getCasts()['published_at'] ?? null);
        $this->assertSame('date', $post->getCasts()['event_date'] ?? null);
    }

    public function test_post_soft_deletes(): void
    {
        $post = Post::factory()->create([
            'title' => 'Berita SD Islam',
            'slug' => 'berita-sd-islam',
            'content' => 'Konten berita',
            'status' => 'draft',
        ]);

        $post->delete();

        $this->assertSoftDeleted('posts', ['id' => $post->id]);
    }
}
