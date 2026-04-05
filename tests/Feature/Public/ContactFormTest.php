<?php

namespace Tests\Feature\Public;

use App\Mail\ContactMessageAdminNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_message_and_sends_mail_to_admin(): void
    {
        config()->set('mail.from.address', 'admin@sdi.test');

        Mail::fake();

        $response = $this->post(route('contact.store', absolute: false), [
            'name' => 'Ahmad',
            'email' => 'ahmad@gmail.com',
            'phone' => '08123456789',
            'subject' => 'Info Pendaftaran',
            'message' => 'Assalamualaikum, saya ingin tanya.',
        ]);

        $response->assertRedirect(route('kontak', absolute: false));

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Ahmad',
            'email' => 'ahmad@gmail.com',
            'subject' => 'Info Pendaftaran',
        ]);

        Mail::assertSent(ContactMessageAdminNotification::class, function (ContactMessageAdminNotification $mail) {
            return $mail->hasTo('admin@sdi.test')
                && str_contains($mail->envelope()->subject, 'Pesan Kontak:');
        });
    }

    public function test_contact_form_validation_fails_for_invalid_payload(): void
    {
        $response = $this->post(route('contact.store', absolute: false), [
            'name' => '',
            'email' => 'not-email',
            'phone' => '',
            'subject' => '',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'subject', 'message']);
    }
}
