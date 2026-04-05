<?php

namespace Tests\Unit\Models;

use App\Models\Program;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherProgramModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_teacher_fillable_and_soft_deletes(): void
    {
        $teacher = new Teacher;

        $this->assertSame([
            'name',
            'position',
            'photo',
            'short_bio',
            'subject',
        ], $teacher->getFillable());

        $created = Teacher::factory()->create(['name' => 'Ust. Ahmad']);
        $created->delete();

        $this->assertSoftDeleted('teachers', ['id' => $created->id]);
    }

    public function test_program_fillable_and_soft_deletes(): void
    {
        $program = new Program;

        $this->assertSame([
            'name',
            'description',
            'icon_path',
            'category',
        ], $program->getFillable());

        $created = Program::factory()->create(['name' => "Tahfizh Al-Qur'an"]);
        $created->delete();

        $this->assertSoftDeleted('programs', ['id' => $created->id]);
    }
}
