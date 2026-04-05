<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class UpdatePostRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_allows_same_slug_for_same_post(): void
    {
        $post = Post::factory()->create([
            'title' => 'Berita 1',
            'slug' => 'berita-sama',
            'content' => 'Konten',
            'status' => 'draft',
        ]);

        $request = new UpdatePostRequest;
        $request->setRouteResolver(function () use ($post) {
            return new class($post)
            {
                public function __construct(private Post $post) {}

                public function parameter($key, $default = null)
                {
                    return $key === 'post' ? $this->post : $default;
                }
            };
        });

        $validator = Validator::make([
            'type' => 'berita',
            'title' => 'Berita 1',
            'slug' => 'berita-sama',
            'content' => 'Konten',
            'status' => 'published',
        ], $request->rules());

        $this->assertFalse($validator->fails(), json_encode($validator->errors()->toArray()));
    }
}
