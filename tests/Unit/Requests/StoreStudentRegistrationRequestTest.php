<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\StoreStudentRegistrationRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class StoreStudentRegistrationRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejects_invalid_gender(): void
    {
        $request = new StoreStudentRegistrationRequest;
        $validator = Validator::make([
            'student_full_name' => 'Muhammad Ali',
            'birth_place' => 'Bandung',
            'birth_date' => '2016-01-10',
            'gender' => 'lainnya',
            'address' => 'Jl. Merdeka',
            'parent_name' => 'Ummu Ali',
            'parent_email' => 'parent@gmail.com',
            'phone' => '08123456780',
            'target_grade' => '1',
        ], $request->rules());

        $this->assertTrue($validator->fails());
        $this->assertArrayHasKey('gender', $validator->errors()->toArray());
    }
}
