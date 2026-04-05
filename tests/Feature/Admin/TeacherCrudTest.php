<?php

namespace Tests\Feature\Admin;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeacherCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_teachers(): void
    {
        $this->get('/admin/teachers')->assertRedirect('/admin/login');
    }

    public function test_non_admin_forbidden_access_admin_teachers(): void
    {
        $user = User::factory()->create(['is_admin' => false, 'role' => 'user']);
        $this->actingAs($user)
            ->get('/admin/teachers')
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_create_update_and_delete_teacher(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Storage::fake('public');

        $payload = [
            'name' => 'Ust. Ahmad',
            'position' => 'Wali Kelas',
            'subject' => 'Tahfizh',
            'short_bio' => 'Pengajar tahfizh berpengalaman.',
        ];

        if (! extension_loaded('gd') && ! extension_loaded('imagick')) {
            $create = $this->post('/admin/teachers', $payload);
        } else {
            $create = $this->post('/admin/teachers', [
                ...$payload,
                'photo' => UploadedFile::fake()->image('photo.jpg', 900, 900),
            ]);
        }

        $create->assertRedirect();

        $teacher = Teacher::query()->firstOrFail();
        $this->assertDatabaseHas('teachers', ['id' => $teacher->id, 'name' => 'Ust. Ahmad']);

        if ($teacher->photo) {
            Storage::disk('public')->assertExists($teacher->photo);
        }

        $this->put("/admin/teachers/{$teacher->id}", [
            'name' => 'Ust. Ahmad Update',
            'position' => 'Koordinator',
            'subject' => 'Tahfizh',
            'short_bio' => 'Update bio.',
        ])->assertRedirect(route('admin.teachers.edit', $teacher, absolute: false));

        $this->assertDatabaseHas('teachers', ['id' => $teacher->id, 'name' => 'Ust. Ahmad Update']);

        $this->delete("/admin/teachers/{$teacher->id}")
            ->assertRedirect(route('admin.teachers.index', absolute: false));

        $this->assertSoftDeleted('teachers', ['id' => $teacher->id]);
    }
}
