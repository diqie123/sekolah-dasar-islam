<?php

namespace Tests\Unit\Models;

use App\Models\ContactMessage;
use App\Models\StudentRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactRegistrationModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_fillable_casts_and_soft_deletes(): void
    {
        $message = new ContactMessage;

        $this->assertSame([
            'name',
            'email',
            'phone',
            'subject',
            'message',
            'read_at',
        ], $message->getFillable());

        $this->assertSame('datetime', $message->getCasts()['read_at'] ?? null);

        $created = ContactMessage::factory()->create([
            'name' => 'Ahmad',
            'email' => 'ahmad@gmail.com',
            'phone' => '08123456789',
            'subject' => 'Pertanyaan',
            'message' => 'Assalamualaikum',
        ]);

        $created->delete();

        $this->assertSoftDeleted('contact_messages', ['id' => $created->id]);
    }

    public function test_student_registration_fillable_casts_and_soft_deletes(): void
    {
        $registration = new StudentRegistration;

        $this->assertSame([
            'student_full_name',
            'student_nick_name',
            'birth_place',
            'birth_date',
            'gender',
            'address',
            'parent_name',
            'parent_email',
            'phone',
            'target_grade',
            'message',
            'status',
        ], $registration->getFillable());

        $this->assertSame('date', $registration->getCasts()['birth_date'] ?? null);

        $created = StudentRegistration::factory()->create([
            'student_full_name' => 'Muhammad Ali',
            'birth_place' => 'Bandung',
            'birth_date' => '2016-01-10',
            'gender' => 'laki-laki',
            'address' => 'Jl. Merdeka',
            'parent_name' => 'Ummu Ali',
            'parent_email' => 'parent@gmail.com',
            'phone' => '08123456780',
            'target_grade' => '1',
            'status' => 'new',
        ]);

        $created->delete();

        $this->assertSoftDeleted('student_registrations', ['id' => $created->id]);
    }
}
