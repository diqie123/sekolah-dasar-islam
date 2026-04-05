<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\StoreGalleryRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreGalleryRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_requires_images_array(): void
    {
        $request = new StoreGalleryRequest;
        $validator = Validator::make([
            'title' => 'Galeri',
            'images' => [],
        ], $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('images', $validator->errors()->toArray());
    }
}
