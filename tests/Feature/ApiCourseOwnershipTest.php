<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiCourseOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_an_unowned_course_through_the_api(): void
    {
        $this->postJson('/api/courses', $this->courseData())
            ->assertUnauthorized();

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_authenticated_api_course_is_owned_by_the_current_user(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/courses', $this->courseData([
            'user_id' => $otherUser->id,
        ]))->assertCreated();

        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Fundamentals',
            'user_id' => $user->id,
        ]);
    }

    public function test_regular_api_user_only_sees_their_own_courses(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();
        $user->courses()->create($this->courseData(['name' => 'My API Course']));
        $otherUser->courses()->create($this->courseData(['name' => 'Hidden API Course']));
        Sanctum::actingAs($user);

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonFragment(['name' => 'My API Course'])
            ->assertJsonMissing(['name' => 'Hidden API Course']);
    }

    public function test_admin_api_user_sees_every_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();
        $firstUser->courses()->create($this->courseData(['name' => 'First API Course']));
        $secondUser->courses()->create($this->courseData(['name' => 'Second API Course']));
        Sanctum::actingAs($admin);

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonFragment(['name' => 'First API Course'])
            ->assertJsonFragment(['name' => 'Second API Course']);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function courseData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laravel Fundamentals',
            'description' => 'Routing, Blade and Eloquent.',
            'duration' => 8,
            'fee' => '15000.50',
            'difficulty' => 'medium',
            'is_active' => true,
        ], $overrides);
    }
}
