<?php

namespace Tests\Feature\Public;

use App\Mail\StudentRegistrationAdminNotification;
use App\Mail\StudentRegistrationParentConfirmation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_form_stores_data_and_sends_emails(): void
    {
        config()->set('mail.from.address', 'admin@sdi.test');

        Mail::fake();

        $response = $this->post(route('registration.store', absolute: false), [
            'student_full_name' => 'Muhammad Ali',
            'student_nick_name' => 'Ali',
            'birth_place' => 'Bandung',
            'birth_date' => '2016-01-10',
            'gender' => 'laki-laki',
            'address' => 'Jl. Merdeka',
            'parent_name' => 'Ummu Ali',
            'parent_email' => 'parent@gmail.com',
            'phone' => '08123456780',
            'target_grade' => '1',
            'message' => 'Mohon info jadwal tes.',
        ]);

        $response->assertRedirect(route('kontak', absolute: false));

        $this->assertDatabaseHas('student_registrations', [
            'student_full_name' => 'Muhammad Ali',
            'parent_email' => 'parent@gmail.com',
            'status' => 'new',
        ]);

        Mail::assertSent(StudentRegistrationAdminNotification::class, function (StudentRegistrationAdminNotification $mail) {
            return $mail->hasTo('admin@sdi.test');
        });

        Mail::assertSent(StudentRegistrationParentConfirmation::class, function (StudentRegistrationParentConfirmation $mail) {
            return $mail->hasTo('parent@gmail.com');
        });
    }

    public function test_registration_form_validation_fails_for_invalid_payload(): void
    {
        $response = $this->post(route('registration.store', absolute: false), [
            'student_full_name' => '',
        ]);

        $response->assertSessionHasErrors([
            'student_full_name',
            'birth_place',
            'birth_date',
            'gender',
            'address',
            'parent_name',
            'parent_email',
            'phone',
            'target_grade',
        ]);
    }
}
