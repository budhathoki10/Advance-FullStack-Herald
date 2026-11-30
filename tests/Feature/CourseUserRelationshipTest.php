<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseUserRelationshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_has_many_courses_and_each_course_belongs_to_its_user(): void
    {
        $user = User::factory()->create();

        $firstCourse = $user->courses()->create($this->courseData('Laravel'));
        $secondCourse = $user->courses()->create($this->courseData('PHP'));

        $this->assertCount(2, $user->courses);
        $this->assertTrue($firstCourse->user->is($user));
        $this->assertTrue($secondCourse->user->is($user));
        $this->assertDatabaseHas('courses', [
            'id' => $firstCourse->id,
            'user_id' => $user->id,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function courseData(string $name): array
    {
        return [
            'name' => $name,
            'description' => $name.' course',
            'duration' => 8,
            'fee' => '15000.00',
            'difficulty' => 'medium',
            'is_active' => true,
        ];
    }
}
