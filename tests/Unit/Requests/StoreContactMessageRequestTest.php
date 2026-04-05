<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\StoreContactMessageRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreContactMessageRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_requires_fields(): void
    {
        $request = new StoreContactMessageRequest;
        $validator = Validator::make([
            'name' => '',
            'email' => 'not-email',
            'phone' => '',
            'subject' => '',
            'message' => '',
        ], $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
        $this->assertArrayHasKey('email', $validator->errors()->toArray());
        $this->assertArrayHasKey('phone', $validator->errors()->toArray());
        $this->assertArrayHasKey('subject', $validator->errors()->toArray());
        $this->assertArrayHasKey('message', $validator->errors()->toArray());
    }
}
