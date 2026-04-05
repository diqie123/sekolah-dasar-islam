<?php

namespace Tests\Feature\Admin;

use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProgramCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_programs(): void
    {
        $this->get('/admin/programs')->assertRedirect('/admin/login');
    }

    public function test_non_admin_forbidden_access_admin_programs(): void
    {
        $user = User::factory()->create(['is_admin' => false, 'role' => 'user']);
        $this->actingAs($user)
            ->get('/admin/programs')
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_create_update_and_delete_program(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Storage::fake('public');

        $payload = [
            'name' => "Tahfizh Al-Qur'an",
            'description' => 'Program tahfizh untuk siswa.',
            'category' => 'Akademik',
        ];

        if (! extension_loaded('gd') && ! extension_loaded('imagick')) {
            $create = $this->post('/admin/programs', $payload);
        } else {
            $create = $this->post('/admin/programs', [
                ...$payload,
                'icon_path' => UploadedFile::fake()->image('icon.jpg', 512, 512),
            ]);
        }

        $create->assertRedirect();

        $program = Program::query()->firstOrFail();
        $this->assertDatabaseHas('programs', ['id' => $program->id, 'name' => "Tahfizh Al-Qur'an"]);

        if ($program->icon_path) {
            Storage::disk('public')->assertExists($program->icon_path);
        }

        $this->put("/admin/programs/{$program->id}", [
            'name' => "Tahfizh Al-Qur'an Lanjutan",
            'description' => 'Update deskripsi',
            'category' => 'Akademik',
        ])->assertRedirect(route('admin.programs.edit', $program, absolute: false));

        $this->assertDatabaseHas('programs', ['id' => $program->id, 'name' => "Tahfizh Al-Qur'an Lanjutan"]);

        $this->delete("/admin/programs/{$program->id}")
            ->assertRedirect(route('admin.programs.index', absolute: false));

        $this->assertSoftDeleted('programs', ['id' => $program->id]);
    }
}
