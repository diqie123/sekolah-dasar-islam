<?php

namespace Tests\Feature\Admin\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_render_admin_login_page(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertViewIs('admin.auth.login')
            ->assertSee('Login Admin', false)
            ->assertSee('Email', false)
            ->assertSee('Password', false)
            ->assertSee('Ingat saya', false)
            ->assertSee('Lupa password?', false);
    }

    public function test_admin_user_redirected_to_dashboard_when_visiting_admin_login(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_admin' => true,
        ]);

        $this->actingAs($admin)
            ->get('/admin/login')
            ->assertRedirect('/admin/dashboard');
    }

    public function test_non_admin_user_logged_out_and_blocked_when_visiting_admin_login(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_admin' => false,
        ]);

        $this->actingAs($user)
            ->get('/admin/login')
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_login_validation_errors_for_missing_fields(): void
    {
        $this->from('/admin/login')->post('/admin/login', [])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_admin_login_fails_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@sd-islam.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_admin' => true,
        ]);

        $this->from('/admin/login')->post('/admin/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_login_rejects_valid_credentials_for_non_admin_role(): void
    {
        $user = User::factory()->create([
            'email' => 'user@sd-islam.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_admin' => false,
        ]);

        $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password',
        ])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_login_succeeds_for_admin_role(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@sd-islam.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_admin' => true,
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])
            ->assertRedirect('/admin/dashboard')
            ->assertSessionHasNoErrors();

        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_dashboard_requires_admin_role(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');

        $user = User::factory()->create(['is_admin' => false, 'role' => 'user']);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
    }
}
