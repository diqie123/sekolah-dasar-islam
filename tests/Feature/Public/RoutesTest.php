<?php

namespace Tests\Feature\Public;

use App\Models\Gallery;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_routes_return_success(): void
    {
        $post = Post::factory()->create([
            'title' => 'Berita 1',
            'slug' => 'berita-1',
            'content' => 'Konten',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $gallery = Gallery::factory()->create(['title' => 'Galeri 1']);

        $this->get(route('home', absolute: false))->assertOk();
        $this->get(route('profil', absolute: false))->assertOk();
        $this->get(route('program', absolute: false))->assertOk();
        $this->get(route('guru', absolute: false))->assertOk();
        $this->get(route('galeri', absolute: false))->assertOk();
        $this->get(route('galeri.show', $gallery, absolute: false))->assertOk();
        $this->get(route('berita', absolute: false))->assertOk();
        $this->get(route('berita.show', ['post' => $post->slug], absolute: false))->assertOk();
        $this->get(route('kontak', absolute: false))->assertOk();
    }
}
