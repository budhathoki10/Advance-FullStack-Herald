<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_form_renders(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Log in')
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);
    }

    public function test_user_can_log_in_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'asha@example.com',
            'password' => 'Password123!',
        ]);

        $this->post('/login', [
            'email' => 'asha@example.com',
            'password' => 'Password123!',
        ])
            ->assertRedirect(route('courses.index'))
            ->assertSessionHas('success');

        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_are_rejected_with_a_generic_error(): void
    {
        User::factory()->create([
            'email' => 'asha@example.com',
            'password' => 'Password123!',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'asha@example.com',
            'password' => 'wrong-password',
        ])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email')
            ->assertSessionHasInput('email', 'asha@example.com')
            ->assertSessionMissing('password');

        $this->assertGuest();
    }

    public function test_authenticated_user_can_log_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'))
            ->assertSessionHas('success');

        $this->assertGuest();
    }

    public function test_logout_does_not_accept_get_requests(): void
    {
        $this->get('/logout')->assertMethodNotAllowed();
    }
}
