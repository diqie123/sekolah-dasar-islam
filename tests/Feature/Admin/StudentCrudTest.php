<?php

namespace Tests\Feature\Admin;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_students(): void
    {
        $this->get('/admin/students')->assertRedirect('/admin/login');
    }

    public function test_non_admin_forbidden_access_admin_students(): void
    {
        $user = User::factory()->create(['is_admin' => false, 'role' => 'user']);
        $this->actingAs($user)
            ->get('/admin/students')
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
    }

    public function test_admin_can_create_update_and_delete_student(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        Storage::fake('public');

        $payload = [
            'full_name' => 'Ahmad Fauzi',
            'nis' => '12345',
            'grade' => '3A',
            'gender' => 'Laki-laki',
            'birth_date' => now()->subYears(9)->format('Y-m-d'),
            'is_active' => true,
            'parent_name' => 'Bapak Ahmad',
            'parent_phone' => '08123456789',
            'address' => 'Alamat siswa',
        ];

        if (! extension_loaded('gd') && ! extension_loaded('imagick')) {
            $create = $this->post('/admin/students', $payload);
        } else {
            $create = $this->post('/admin/students', [
                ...$payload,
                'photo' => UploadedFile::fake()->image('photo.jpg', 900, 900),
            ]);
        }

        $create->assertRedirect();

        $student = Student::query()->firstOrFail();
        $this->assertDatabaseHas('students', ['id' => $student->id, 'full_name' => 'Ahmad Fauzi']);

        if ($student->photo) {
            Storage::disk('public')->assertExists($student->photo);
        }

        $this->put("/admin/students/{$student->id}", [
            'full_name' => 'Ahmad Fauzi Update',
            'nis' => '12345',
            'grade' => '4B',
            'gender' => 'Laki-laki',
            'birth_date' => now()->subYears(10)->format('Y-m-d'),
            'is_active' => false,
            'parent_name' => 'Bapak Ahmad',
            'parent_phone' => '08123456789',
            'address' => 'Alamat siswa update',
        ])->assertRedirect(route('admin.students.edit', $student, absolute: false));

        $this->assertDatabaseHas('students', ['id' => $student->id, 'full_name' => 'Ahmad Fauzi Update']);

        $this->delete("/admin/students/{$student->id}")
            ->assertRedirect(route('admin.students.index', absolute: false));

        $this->assertSoftDeleted('students', ['id' => $student->id]);
    }
}
