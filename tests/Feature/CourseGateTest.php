<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class CourseGateTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_owner_can_manage_their_course(): void
    {
        $owner = User::factory()->create();
        $course = $owner->courses()->create($this->courseData());

        $this->assertTrue(
            Gate::forUser($owner)->allows('manage-course', $course),
        );
    }

    public function test_regular_user_cannot_manage_another_users_course(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = $owner->courses()->create($this->courseData());

        $this->assertTrue(
            Gate::forUser($otherUser)->denies('manage-course', $course),
        );
    }

    public function test_admin_can_manage_any_users_course(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $owner->courses()->create($this->courseData());

        $this->assertTrue(
            Gate::forUser($admin)->allows('manage-course', $course),
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function courseData(): array
    {
        return [
            'name' => 'Laravel Fundamentals',
            'description' => 'Routing, Blade and Eloquent.',
            'duration' => 8,
            'fee' => '15000.50',
            'difficulty' => 'medium',
            'is_active' => true,
        ];
    }
}
