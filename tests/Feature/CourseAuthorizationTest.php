<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_cannot_manage_another_users_course(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $course = $owner->courses()->create($this->courseData());
        $this->actingAs($otherUser);

        $this->get("/courses/{$course->id}")->assertForbidden();
        $this->get("/courses/{$course->id}/edit")->assertForbidden();
        $this->put("/courses/{$course->id}", $this->courseData('Unauthorized Update'))
            ->assertForbidden();
        $this->delete("/courses/{$course->id}")->assertForbidden();

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Laravel Fundamentals',
            'user_id' => $owner->id,
        ]);
    }

    public function test_owner_can_manage_their_course(): void
    {
        $owner = User::factory()->create();
        $course = $owner->courses()->create($this->courseData());
        $this->actingAs($owner);

        $this->get("/courses/{$course->id}")->assertOk();
        $this->get("/courses/{$course->id}/edit")->assertOk();
        $this->put("/courses/{$course->id}", $this->courseData('Owner Update'))
            ->assertRedirect(route('courses.show', $course));
        $this->delete("/courses/{$course->id}")
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_admin_can_manage_another_users_course(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $course = $owner->courses()->create($this->courseData());
        $this->actingAs($admin);

        $this->get("/courses/{$course->id}")->assertOk();
        $this->get("/courses/{$course->id}/edit")->assertOk();
        $this->put("/courses/{$course->id}", $this->courseData('Admin Update'))
            ->assertRedirect(route('courses.show', $course));
        $this->delete("/courses/{$course->id}")
            ->assertRedirect(route('courses.index'));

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
