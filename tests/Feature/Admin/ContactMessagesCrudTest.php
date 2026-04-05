<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessagesCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_contact_messages(): void
    {
        $this->get('/admin/contact-messages')->assertRedirect('/admin/login');
    }

    public function test_non_admin_forbidden_access_admin_contact_messages(): void
    {
        $user = User::factory()->create(['is_admin' => false, 'role' => 'user']);
        $this->actingAs($user)
            ->get('/admin/contact-messages')
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_view_contact_message_and_it_marks_as_read(): void
    {
        $admin = User::factory()->admin()->create();
        $message = ContactMessage::factory()->create(['read_at' => null]);

        $this->actingAs($admin)
            ->get(route('admin.contact-messages.show', $message, absolute: false))
            ->assertOk();

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_admin_can_delete_contact_message(): void
    {
        $admin = User::factory()->admin()->create();
        $message = ContactMessage::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.contact-messages.destroy', $message, absolute: false))
            ->assertRedirect(route('admin.contact-messages.index', absolute: false));

        $this->assertSoftDeleted('contact_messages', ['id' => $message->id]);
    }
}
