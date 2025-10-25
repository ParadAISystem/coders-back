<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiRoutesTest extends TestCase
{
    public function test_auth_routes_are_accessible(): void
    {
        $routes = [
            '/api/v1/auth/register',
            '/api/v1/auth/login',
        ];

        foreach ($routes as $route) {
            $response = $this->post($route);
            $this->assertNotEquals(404, $response->status(), "Route {$route} should be accessible");
        }
    }

    public function test_resources_routes_are_accessible(): void
    {
        $response = $this->get('/api/v1/resources');
        $this->assertNotEquals(404, $response->status());
    }

    public function test_events_routes_are_accessible(): void
    {
        $response = $this->get('/api/v1/events');
        $this->assertNotEquals(404, $response->status());
    }

    public function test_members_routes_are_accessible(): void
    {
        $response = $this->get('/api/v1/members');
        $this->assertNotEquals(404, $response->status());
    }

    public function test_repositories_routes_are_accessible(): void
    {
        $response = $this->get('/api/v1/repositories');
        $this->assertNotEquals(404, $response->status());
    }
}
