<?php

namespace Tests\Feature\Frontend;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormsValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_validation_errors_are_rendered_in_view(): void
    {
        $response = $this->from(route('kontak', absolute: false))
            ->post(route('contact.store', absolute: false), []);

        $response->assertRedirect(route('kontak', absolute: false));
        $response->assertSessionHasErrors(['name', 'email', 'phone', 'subject', 'message']);

        $this->followingRedirects()
            ->from(route('kontak', absolute: false))
            ->post(route('contact.store', absolute: false), [])
            ->assertOk()
            ->assertSee('The name field is required.')
            ->assertSee('The email field is required.')
            ->assertSee('The phone field is required.')
            ->assertSee('The subject field is required.')
            ->assertSee('The message field is required.');
    }

    public function test_registration_form_validation_errors_are_rendered_in_view(): void
    {
        $response = $this->from(route('kontak', absolute: false))
            ->post(route('registration.store', absolute: false), []);

        $response->assertRedirect(route('kontak', absolute: false));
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

        $this->followingRedirects()
            ->from(route('kontak', absolute: false))
            ->post(route('registration.store', absolute: false), [])
            ->assertOk()
            ->assertSee('The student full name field is required.')
            ->assertSee('The birth place field is required.')
            ->assertSee('The birth date field is required.')
            ->assertSee('The gender field is required.')
            ->assertSee('The address field is required.')
            ->assertSee('The parent name field is required.')
            ->assertSee('The parent email field is required.')
            ->assertSee('The phone field is required.')
            ->assertSee('The target grade field is required.');
    }
}
