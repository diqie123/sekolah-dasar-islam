<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\StoreTeacherRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreTeacherRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_requires_name(): void
    {
        $request = new StoreTeacherRequest;
        $validator = Validator::make([
            'name' => '',
        ], $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('name', $validator->errors()->toArray());
    }
}
