<?php

namespace Tests\Feature\Admin;

use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Program;
use App\Models\StudentRegistration;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_posts_index_is_paginated(): void
    {
        $admin = User::factory()->admin()->create();
        Post::factory()->count(11)->create();

        $this->actingAs($admin)
            ->get('/admin/posts')
            ->assertOk()
            ->assertViewHas('posts', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->perPage() === 10
                    && $paginator->total() === 11
                    && $paginator->count() === 10
                    && $paginator->currentPage() === 1;
            });

        $this->actingAs($admin)
            ->get('/admin/posts?page=2')
            ->assertOk()
            ->assertViewHas('posts', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->count() === 1
                    && $paginator->currentPage() === 2;
            });
    }

    public function test_admin_galleries_index_is_paginated(): void
    {
        $admin = User::factory()->admin()->create();
        Gallery::factory()->count(11)->create();

        $this->actingAs($admin)
            ->get('/admin/galleries')
            ->assertOk()
            ->assertViewHas('galleries', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->perPage() === 10
                    && $paginator->total() === 11
                    && $paginator->count() === 10
                    && $paginator->currentPage() === 1;
            });

        $this->actingAs($admin)
            ->get('/admin/galleries?page=2')
            ->assertOk()
            ->assertViewHas('galleries', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->count() === 1
                    && $paginator->currentPage() === 2;
            });
    }

    public function test_admin_teachers_index_is_paginated(): void
    {
        $admin = User::factory()->admin()->create();
        Teacher::factory()->count(11)->create();

        $this->actingAs($admin)
            ->get('/admin/teachers')
            ->assertOk()
            ->assertViewHas('teachers', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->perPage() === 10
                    && $paginator->total() === 11
                    && $paginator->count() === 10
                    && $paginator->currentPage() === 1;
            });

        $this->actingAs($admin)
            ->get('/admin/teachers?page=2')
            ->assertOk()
            ->assertViewHas('teachers', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->count() === 1
                    && $paginator->currentPage() === 2;
            });
    }

    public function test_admin_programs_index_is_paginated(): void
    {
        $admin = User::factory()->admin()->create();
        Program::factory()->count(11)->create();

        $this->actingAs($admin)
            ->get('/admin/programs')
            ->assertOk()
            ->assertViewHas('programs', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->perPage() === 10
                    && $paginator->total() === 11
                    && $paginator->count() === 10
                    && $paginator->currentPage() === 1;
            });

        $this->actingAs($admin)
            ->get('/admin/programs?page=2')
            ->assertOk()
            ->assertViewHas('programs', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->count() === 1
                    && $paginator->currentPage() === 2;
            });
    }

    public function test_admin_contact_messages_index_is_paginated(): void
    {
        $admin = User::factory()->admin()->create();
        ContactMessage::factory()->count(16)->create();

        $this->actingAs($admin)
            ->get('/admin/contact-messages')
            ->assertOk()
            ->assertViewHas('contactMessages', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->perPage() === 15
                    && $paginator->total() === 16
                    && $paginator->count() === 15
                    && $paginator->currentPage() === 1;
            });

        $this->actingAs($admin)
            ->get('/admin/contact-messages?page=2')
            ->assertOk()
            ->assertViewHas('contactMessages', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->count() === 1
                    && $paginator->currentPage() === 2;
            });
    }

    public function test_admin_student_registrations_index_is_paginated(): void
    {
        $admin = User::factory()->admin()->create();
        StudentRegistration::factory()->count(16)->create();

        $this->actingAs($admin)
            ->get('/admin/student-registrations')
            ->assertOk()
            ->assertViewHas('studentRegistrations', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->perPage() === 15
                    && $paginator->total() === 16
                    && $paginator->count() === 15
                    && $paginator->currentPage() === 1;
            });

        $this->actingAs($admin)
            ->get('/admin/student-registrations?page=2')
            ->assertOk()
            ->assertViewHas('studentRegistrations', function ($paginator) {
                return $paginator instanceof LengthAwarePaginator
                    && $paginator->count() === 1
                    && $paginator->currentPage() === 2;
            });
    }
}
