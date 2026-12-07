<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    private function course(User $owner, string $name): Course
    {
        return $owner->courses()->create([
            'name' => $name, 'description' => null, 'duration' => 4,
            'fee' => 100, 'difficulty' => 'easy', 'is_active' => true,
        ]);
    }

    public function test_guests_cannot_use_search_endpoints(): void
    {
        $this->get('/courses/search')->assertRedirect('/login');
        $this->get('/students/data')->assertRedirect('/login');
    }

    public function test_course_search_matches_name_and_is_case_insensitive(): void
    {
        $user = User::factory()->create();
        $this->course($user, 'Laravel Basics');
        $this->course($user, 'Advanced PHP');

        $this->actingAs($user)->getJson('/courses/search?search=laravel')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Laravel Basics')
            ->assertJsonPath('0.created_by', $user->name);

        $this->actingAs($user)->getJson('/courses/search?search=zzz')
            ->assertOk()->assertExactJson([]);

        $this->actingAs($user)->getJson('/courses/search')
            ->assertOk()->assertJsonCount(2);
    }

    public function test_normal_user_only_searches_own_courses(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $this->course($a, 'Laravel A');
        $this->course($b, 'Laravel B');

        $this->actingAs($a)->getJson('/courses/search?search=laravel')
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Laravel A');
    }

    public function test_admin_searches_all_courses(): void
    {
        $a = User::factory()->create();
        $b = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->course($a, 'Laravel A');
        $this->course($b, 'Laravel B');

        $this->actingAs($admin)->getJson('/courses/search?search=laravel')
            ->assertJsonCount(2);
    }

    public function test_students_index_does_not_query_students(): void
    {
        Student::create(['name' => 'Hidden Student', 'email' => 'h@example.com', 'phone' => '1']);

        $this->actingAs(User::factory()->create())->get('/students')
            ->assertOk()
            ->assertSee('student-table-body', false)
            ->assertDontSee('Hidden Student');
    }

    public function test_student_data_paginates_ten_per_page(): void
    {
        foreach (range(1, 47) as $i) {
            Student::create(['name' => "Student {$i}", 'email' => "s{$i}@example.com", 'phone' => (string) $i]);
        }
        $user = User::factory()->create();

        $this->actingAs($user)->getJson('/students/data?page=1')
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 5);

        $this->actingAs($user)->getJson('/students/data?page=5')
            ->assertJsonCount(7, 'students')
            ->assertJsonPath('current_page', 5)
            ->assertJsonPath('students.0.name', 'Student 41');
    }

    public function test_student_data_search_filters_and_recounts_pages(): void
    {
        foreach (range(1, 25) as $i) {
            Student::create(['name' => "John {$i}", 'email' => "j{$i}@example.com", 'phone' => '1']);
        }
        Student::create(['name' => 'Maria', 'email' => 'm@example.com', 'phone' => '2']);
        $user = User::factory()->create();

        $this->actingAs($user)->getJson('/students/data?search=john&page=2')
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('last_page', 3);

        $this->actingAs($user)->getJson('/students/data?search=nobody')
            ->assertJsonCount(0, 'students')
            ->assertJsonPath('last_page', 1);
    }

    public function test_invalid_page_defaults_to_first_page(): void
    {
        $this->actingAs(User::factory()->create())->getJson('/students/data?page=-3')
            ->assertOk()->assertJsonPath('current_page', 1);
    }
}
