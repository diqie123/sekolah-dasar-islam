<?php

namespace Tests\Browser\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Illuminate\Support\Facades\Hash;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class LoginTest extends DuskTestCase
{
    use DatabaseTruncation;

    public function test_invalid_data_shows_validation_errors(): void
    {
        $this->browse(function (Browser $browser) {
            $browser->visit('/admin/login')
                ->press('Masuk')
                ->assertSee('Email')
                ->assertSee('Password');
        });
    }

    public function test_valid_non_admin_shows_access_error(): void
    {
        $user = User::factory()->create([
            'email' => 'user@sd-islam.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_admin' => false,
        ]);

        $this->browse(function (Browser $browser) use ($user) {
            $browser->visit('/admin/login')
                ->type('email', $user->email)
                ->type('password', 'password')
                ->press('Masuk')
                ->assertPathIs('/admin/login')
                ->assertSee('Akses hanya untuk admin');
        });
    }

    public function test_valid_admin_redirects_to_dashboard_and_renders_sidebar(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@sd-islam.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_admin' => true,
        ]);

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->visit('/admin/login')
                ->type('email', $admin->email)
                ->type('password', 'password')
                ->press('Masuk')
                ->waitForLocation('/admin/dashboard')
                ->assertSee('Dashboard Admin')
                ->assertSee('Ringkasan');
        });
    }

    public function test_mobile_viewport_can_submit_login_form(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@sd-islam.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_admin' => true,
        ]);

        $this->browse(function (Browser $browser) use ($admin) {
            $browser->resize(390, 844)
                ->visit('/admin/login')
                ->type('email', $admin->email)
                ->type('password', 'password')
                ->press('Masuk')
                ->waitForLocation('/admin/dashboard')
                ->waitForText('Ringkasan')
                ->assertSee('Ringkasan');
        });
    }
}
