<?php

namespace Tests\Browser;

use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class FormsTest extends DuskTestCase
{
    use DatabaseTruncation;

    public function test_contact_form_submission_shows_success_and_persists(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('kontak')
                ->within('@contact-form', function (Browser $form) {
                    $form->type('name', 'Wali Murid')
                        ->type('email', 'wali@example.com')
                        ->type('phone', '+6281200000000')
                        ->type('subject', 'Info pendaftaran')
                        ->type('message', 'Assalamu’alaikum, mohon info pendaftaran.')
                        ->press('@contact-submit');
                })
                ->waitForLocation('/kontak', 15)
                ->waitForText('Pesan berhasil dikirim.', 15)
                ->assertSee('Pesan berhasil dikirim.');
        });

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'wali@example.com',
            'subject' => 'Info pendaftaran',
        ]);
    }

    public function test_contact_form_validation_errors_are_shown(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('kontak')
                ->within('@contact-form', function (Browser $form) {
                    $form->press('@contact-submit');
                })
                ->waitForText('The name field is required.')
                ->assertSee('The email field is required.')
                ->assertSee('The phone field is required.')
                ->assertSee('The subject field is required.')
                ->assertSee('The message field is required.');
        });
    }

    public function test_registration_form_submission_shows_success_and_persists(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('kontak')
                ->within('@registration-form', function (Browser $form) {
                    $form->type('parent_name', 'Bapak Ahmad')
                        ->type('student_full_name', 'Ananda Fatimah')
                        ->type('parent_email', 'ortu@example.com')
                        ->type('phone', '+6281200000001')
                        ->type('birth_place', 'Jakarta')
                        ->type('birth_date', '2018-02-11')
                        ->select('gender', 'perempuan')
                        ->select('target_grade', '1')
                        ->type('address', 'Jl. Amanah No. 2')
                        ->type('message', 'Bismillah ingin daftar.')
                        ->press('@registration-submit');
                })
                ->waitForLocation('/kontak', 15)
                ->waitForText('Pendaftaran berhasil dikirim.', 15)
                ->assertSee('Pendaftaran berhasil dikirim.');
        });

        $this->assertDatabaseHas('student_registrations', [
            'parent_email' => 'ortu@example.com',
            'student_full_name' => 'Ananda Fatimah',
            'status' => 'new',
        ]);
    }

    public function test_registration_form_validation_errors_are_shown(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visitRoute('kontak')
                ->within('@registration-form', function (Browser $form) {
                    $form->press('@registration-submit');
                })
                ->waitForText('The student full name field is required.')
                ->assertSee('The birth place field is required.')
                ->assertSee('The birth date field is required.')
                ->assertSee('The gender field is required.')
                ->assertSee('The address field is required.')
                ->assertSee('The parent name field is required.')
                ->assertSee('The parent email field is required.')
                ->assertSee('The phone field is required.')
                ->assertSee('The target grade field is required.');
        });
    }
}
