<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageMarkAllReadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_mark_all_contact_messages_as_read(): void
    {
        $admin = User::factory()->admin()->create();

        $unread1 = ContactMessage::factory()->create(['read_at' => null]);
        $unread2 = ContactMessage::factory()->create(['read_at' => null]);
        $read = ContactMessage::factory()->create(['read_at' => now()]);

        $this->actingAs($admin)
            ->post(route('admin.contact-messages.mark-all-read', absolute: false))
            ->assertRedirect();

        $this->assertDatabaseHas('contact_messages', ['id' => $unread1->id]);
        $this->assertDatabaseHas('contact_messages', ['id' => $unread2->id]);
        $this->assertDatabaseHas('contact_messages', ['id' => $read->id]);

        $this->assertNotNull($unread1->fresh()->read_at);
        $this->assertNotNull($unread2->fresh()->read_at);
        $this->assertNotNull($read->fresh()->read_at);
    }
}
