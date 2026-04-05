<?php

namespace Tests\Feature\Admin;

use App\Models\StudentRegistration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentRegistrationsCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_student_registrations(): void
    {
        $this->get('/admin/student-registrations')->assertRedirect('/admin/login');
    }

    public function test_non_admin_forbidden_access_admin_student_registrations(): void
    {
        $user = User::factory()->create(['is_admin' => false, 'role' => 'user']);
        $this->actingAs($user)
            ->get('/admin/student-registrations')
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_view_student_registration(): void
    {
        $admin = User::factory()->admin()->create();
        $registration = StudentRegistration::factory()->create([
            'student_full_name' => 'Muhammad Ali',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.student-registrations.show', $registration, absolute: false))
            ->assertOk();
    }

    public function test_admin_can_delete_student_registration(): void
    {
        $admin = User::factory()->admin()->create();
        $registration = StudentRegistration::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.student-registrations.destroy', $registration, absolute: false))
            ->assertRedirect(route('admin.student-registrations.index', absolute: false));

        $this->assertSoftDeleted('student_registrations', ['id' => $registration->id]);
    }
}
