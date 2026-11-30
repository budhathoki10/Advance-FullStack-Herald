<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseControllerOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_user_only_sees_their_own_courses(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $user->courses()->create($this->courseData('My Laravel Course'));
        $otherUser->courses()->create($this->courseData('Someone Else Course'));

        $this->actingAs($user)
            ->get('/courses')
            ->assertOk()
            ->assertSee('My Laravel Course')
            ->assertDontSee('Someone Else Course');
    }

    public function test_admin_sees_courses_from_every_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $firstUser = User::factory()->create(['name' => 'Course Owner One']);
        $secondUser = User::factory()->create(['name' => 'Course Owner Two']);

        $firstUser->courses()->create($this->courseData('First User Course'));
        $secondUser->courses()->create($this->courseData('Second User Course'));

        $this->actingAs($admin)
            ->get('/courses')
            ->assertOk()
            ->assertSee('Created By')
            ->assertSee('First User Course')
            ->assertSee('Second User Course')
            ->assertSee('Course Owner One')
            ->assertSee('Course Owner Two');
    }

    public function test_course_owner_comes_from_session_not_submitted_user_id(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($user)
            ->post('/courses', $this->courseData('Secure Ownership', [
                'user_id' => $otherUser->id,
            ]))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Secure Ownership',
            'user_id' => $user->id,
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function courseData(string $name, array $overrides = []): array
    {
        return array_merge([
            'name' => $name,
            'description' => $name.' description',
            'duration' => 8,
            'fee' => '15000.50',
            'difficulty' => 'medium',
            'is_active' => true,
        ], $overrides);
    }
}
