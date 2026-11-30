<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavbarTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_navbar_shows_register_and_login_links(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('href="'.route('register').'"', false)
            ->assertSee('href="'.route('login').'"', false)
            ->assertDontSee('Log out')
            ->assertDontSee('Students');
    }

    public function test_authenticated_navbar_shows_application_links_and_post_logout_form(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/courses')
            ->assertOk()
            ->assertSee('href="'.route('courses.index').'"', false)
            ->assertSee('href="'.route('students.index').'"', false)
            ->assertSee('action="'.route('logout').'" method="POST"', false)
            ->assertSee('Log out')
            ->assertDontSee('Register');
    }
}
