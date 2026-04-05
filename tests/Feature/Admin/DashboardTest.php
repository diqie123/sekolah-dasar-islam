<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\StudentRegistration;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_redirected_to_login_when_accessing_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_non_admin_user_forbidden_accessing_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'user',
            'is_admin' => false,
        ]);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
    }

    public function test_admin_redirected_to_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@sdi.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_admin' => true,
        ]);

        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard', absolute: false));
    }

    public function test_non_admin_user_rejected_when_logging_in_via_admin_login(): void
    {
        $user = User::factory()->create([
            'email' => 'user@sdi.test',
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
    }

    public function test_admin_dashboard_returns_statistics_and_chart_data(): void
    {
        $admin = User::factory()->admin()->create();

        Post::factory()->count(2)->create();
        Gallery::factory()->count(3)->create();
        Teacher::factory()->count(4)->create();
        Program::factory()->count(5)->create();
        StudentRegistration::factory()->count(2)->create(['status' => 'new']);
        StudentRegistration::factory()->count(1)->create(['status' => 'processed']);
        ContactMessage::factory()->count(2)->create(['read_at' => null]);
        ContactMessage::factory()->count(1)->create(['read_at' => now()]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('stats', function (array $stats) {
                return $stats['posts'] === 2
                    && $stats['galleries'] === 3
                    && $stats['teachers'] === 4
                    && $stats['programs'] === 5
                    && $stats['registrations_new'] === 2
                    && $stats['contact_unread'] === 2;
            })
            ->assertViewHas('chartLabels', fn ($labels) => count($labels) === 6)
            ->assertViewHas('chartData', fn ($data) => count($data) === 6);
    }

    public function test_admin_dashboard_passes_recent_data_to_view(): void
    {
        $admin = User::factory()->admin()->create();

        Post::factory()->count(7)->sequence(
            ['title' => 'Berita 1'],
            ['title' => 'Berita 2'],
            ['title' => 'Berita 3'],
            ['title' => 'Berita 4'],
            ['title' => 'Berita 5'],
            ['title' => 'Berita 6'],
            ['title' => 'Berita 7'],
        )->create();

        StudentRegistration::factory()->count(7)->sequence(
            ['student_full_name' => 'Siswa 1'],
            ['student_full_name' => 'Siswa 2'],
            ['student_full_name' => 'Siswa 3'],
            ['student_full_name' => 'Siswa 4'],
            ['student_full_name' => 'Siswa 5'],
            ['student_full_name' => 'Siswa 6'],
            ['student_full_name' => 'Siswa 7'],
        )->create();

        ContactMessage::factory()->count(7)->sequence(
            ['subject' => 'Subjek 1'],
            ['subject' => 'Subjek 2'],
            ['subject' => 'Subjek 3'],
            ['subject' => 'Subjek 4'],
            ['subject' => 'Subjek 5'],
            ['subject' => 'Subjek 6'],
            ['subject' => 'Subjek 7'],
        )->create();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertViewHas('recentPosts', function ($posts) {
                return $posts->count() === 5
                    && $posts->first()?->title === 'Berita 7'
                    && $posts->last()?->title === 'Berita 3';
            })
            ->assertViewHas('recentRegistrations', function ($registrations) {
                return $registrations->count() === 5
                    && $registrations->first()?->student_full_name === 'Siswa 7'
                    && $registrations->last()?->student_full_name === 'Siswa 3';
            })
            ->assertViewHas('recentContactMessages', function ($messages) {
                return $messages->count() === 5
                    && $messages->first()?->subject === 'Subjek 7'
                    && $messages->last()?->subject === 'Subjek 3';
            });
    }

    public function test_admin_dashboard_renders_layout_and_key_elements(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Ust. Ahmad',
            'email' => 'ust.ahmad@sdi.test',
        ]);

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Dashboard')
            ->assertSee('Berita / Artikel')
            ->assertSee('Pengumuman')
            ->assertSee('Galeri')
            ->assertSee('Guru & Staf', false)
            ->assertSee('Siswa')
            ->assertSee('Program')
            ->assertSee('Pesan Kontak')
            ->assertSee('Pendaftaran Siswa')
            ->assertSee('Ringkasan')
            ->assertSee('Jumlah Berita')
            ->assertSee('Jumlah Galeri')
            ->assertSee('Jumlah Guru')
            ->assertSee('Jumlah Program')
            ->assertSee('Pesan Kontak Baru')
            ->assertSee('Pendaftaran Siswa Baru')
            ->assertSee('5 Berita Terbaru')
            ->assertSee('5 Pendaftaran Terbaru')
            ->assertSee('5 Pesan Kontak Terbaru')
            ->assertSee('Tandai semua pesan kontak sebagai dibaca')
            ->assertSee('registrationsChart')
            ->assertSee('chart.umd.min.js')
            ->assertSee('Ust. Ahmad');
    }

    public function test_admin_dashboard_renders_flash_status_message(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->withSession(['status' => 'Berhasil'])
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Berhasil');
    }

    public function test_admin_can_update_and_clear_site_title_from_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.dashboard.site-title.update', absolute: false), [
                'school_name' => 'SD Islam Contoh',
            ])
            ->assertRedirect('/admin/dashboard');

        $this->assertDatabaseHas(SiteSetting::class, [
            'school_name' => 'SD Islam Contoh',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.dashboard.site-title.destroy', absolute: false))
            ->assertRedirect('/admin/dashboard');

        $this->assertDatabaseHas(SiteSetting::class, [
            'school_name' => null,
        ]);
    }

    public function test_admin_can_update_and_clear_school_logo_from_dashboard(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.dashboard.site-logo.update', absolute: false), [
                'school_logo' => UploadedFile::fake()->image('logo.png', 200, 200),
            ])
            ->assertRedirect('/admin/dashboard');

        $siteSetting = SiteSetting::query()->first();
        $this->assertNotNull($siteSetting);
        $this->assertNotNull($siteSetting?->school_logo);
        $this->assertTrue(Storage::disk('public')->exists($siteSetting->school_logo));

        $this->actingAs($admin)
            ->delete(route('admin.dashboard.site-logo.destroy', absolute: false))
            ->assertRedirect('/admin/dashboard');

        $siteSetting = SiteSetting::query()->first();
        $this->assertNotNull($siteSetting);
        $this->assertNull($siteSetting?->school_logo);
    }
}
