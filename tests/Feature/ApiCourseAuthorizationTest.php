<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiCourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_api_user_cannot_manage_another_users_course(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = $owner->courses()->create($this->courseData());
        Sanctum::actingAs($otherUser);

        $this->getJson("/api/courses/{$course->id}")->assertForbidden();
        $this->putJson("/api/courses/{$course->id}", $this->courseData('Unauthorized API Update'))
            ->assertForbidden();
        $this->deleteJson("/api/courses/{$course->id}")->assertForbidden();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Laravel Fundamentals',
            'user_id' => $owner->id,
        ]);
    }

    public function test_owner_can_manage_their_course_through_the_api(): void
    {
        $owner = User::factory()->create();
        $course = $owner->courses()->create($this->courseData());
        Sanctum::actingAs($owner);

        $this->getJson("/api/courses/{$course->id}")->assertOk();
        $this->putJson("/api/courses/{$course->id}", $this->courseData('Owner API Update'))
            ->assertOk();
        $this->deleteJson("/api/courses/{$course->id}")->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_admin_can_manage_another_users_course_through_the_api(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $owner->courses()->create($this->courseData());
        Sanctum::actingAs($admin);

        $this->getJson("/api/courses/{$course->id}")->assertOk();
        $this->putJson("/api/courses/{$course->id}", $this->courseData('Admin API Update'))
            ->assertOk();
        $this->deleteJson("/api/courses/{$course->id}")->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    /**
     * @return array<string, mixed>
     */
    private function courseData(string $name = 'Laravel Fundamentals'): array
    {
        return [
            'name' => $name,
            'description' => 'Routing, Blade and Eloquent.',
            'duration' => 8,
            'fee' => '15000.50',
            'difficulty' => 'medium',
            'is_active' => true,
        ];
    }
}
