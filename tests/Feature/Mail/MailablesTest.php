<?php

namespace Tests\Feature\Mail;

use App\Mail\ContactMessageAdminNotification;
use App\Mail\StudentRegistrationAdminNotification;
use App\Mail\StudentRegistrationParentConfirmation;
use App\Models\ContactMessage;
use App\Models\StudentRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MailablesTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_admin_notification_has_subject_and_view(): void
    {
        $message = ContactMessage::factory()->create([
            'subject' => 'Info Pendaftaran',
        ]);

        $mail = new ContactMessageAdminNotification($message);

        $this->assertStringContainsString('Pesan Kontak:', $mail->envelope()->subject);
        $this->assertSame('emails.contact-message-admin', $mail->content()->view);
        $this->assertSame($message->id, ($mail->content()->with['contactMessage']->id ?? null));
    }

    public function test_student_registration_admin_notification_has_subject_and_view(): void
    {
        $registration = StudentRegistration::factory()->create([
            'student_full_name' => 'Muhammad Ali',
        ]);

        $mail = new StudentRegistrationAdminNotification($registration);

        $this->assertStringContainsString('Pendaftaran Siswa Baru:', $mail->envelope()->subject);
        $this->assertSame('emails.student-registration-admin', $mail->content()->view);
        $this->assertSame($registration->id, ($mail->content()->with['studentRegistration']->id ?? null));
    }

    public function test_student_registration_parent_confirmation_has_subject_and_view(): void
    {
        $registration = StudentRegistration::factory()->create([
            'student_full_name' => 'Muhammad Ali',
        ]);

        $mail = new StudentRegistrationParentConfirmation($registration);

        $this->assertStringContainsString('Konfirmasi Pendaftaran:', $mail->envelope()->subject);
        $this->assertSame('emails.student-registration-parent', $mail->content()->view);
        $this->assertSame($registration->id, ($mail->content()->with['studentRegistration']->id ?? null));
    }
}
