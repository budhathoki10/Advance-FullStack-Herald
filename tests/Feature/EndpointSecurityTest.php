<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EndpointSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_remain_available_to_guests(): void
    {
        $this->get('/')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_all_course_endpoints_redirect_guests_to_login(): void
    {
        $this->assertGuestRequestsRedirectToLogin([
            ['get', '/courses'],
            ['get', '/courses/create'],
            ['post', '/courses'],
            ['get', '/courses/999'],
            ['get', '/courses/999/edit'],
            ['put', '/courses/999'],
            ['patch', '/courses/999'],
            ['delete', '/courses/999'],
        ]);
    }

    public function test_all_student_endpoints_redirect_guests_to_login(): void
    {
        $this->assertGuestRequestsRedirectToLogin([
            ['get', '/students'],
            ['get', '/students/create'],
            ['post', '/students'],
            ['get', '/students/999'],
            ['get', '/students/999/edit'],
            ['put', '/students/999'],
            ['patch', '/students/999'],
            ['delete', '/students/999'],
        ]);
    }

    public function test_logout_endpoint_requires_authentication(): void
    {
        $this->post('/logout')->assertRedirect(route('login'));
    }

    /**
     * @param  array<int, array{0: string, 1: string}>  $requests
     */
    private function assertGuestRequestsRedirectToLogin(array $requests): void
    {
        foreach ($requests as [$method, $uri]) {
            $this->{$method}($uri)->assertRedirect(route('login'));
        }
    }
}
