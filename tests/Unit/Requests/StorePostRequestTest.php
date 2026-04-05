<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StorePostRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejects_invalid_payload(): void
    {
        $request = new StorePostRequest;
        $validator = Validator::make([
            'title' => '',
            'slug' => str_repeat('a', 300),
            'content' => '',
            'status' => 'invalid',
        ], $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('title', $validator->errors()->toArray());
        $this->assertArrayHasKey('content', $validator->errors()->toArray());
        $this->assertArrayHasKey('status', $validator->errors()->toArray());
    }

    public function test_enforces_unique_slug_when_provided(): void
    {
        Post::factory()->create([
            'title' => 'Berita 1',
            'slug' => 'berita-unik',
            'content' => 'Konten',
            'status' => 'draft',
        ]);

        $request = new StorePostRequest;
        $validator = Validator::make([
            'type' => 'berita',
            'title' => 'Berita 2',
            'slug' => 'berita-unik',
            'content' => 'Konten',
            'status' => 'draft',
        ], $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('slug', $validator->errors()->toArray());
    }
}
