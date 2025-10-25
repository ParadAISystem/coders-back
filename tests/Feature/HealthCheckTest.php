<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_health_endpoint_returns_successful_response(): void
    {
        $response = $this->get('/api/health');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'status',
                'timestamp',
                'services' => [
                    'database',
                    'redis',
                ],
            ],
        ]);
    }

    public function test_health_check_validates_database_connection(): void
    {
        $response = $this->get('/api/health');

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertArrayHasKey('database', $data['services']);
        $this->assertEquals('healthy', $data['services']['database']['status']);
    }

    public function test_root_endpoint_returns_api_information(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'message',
            'version',
            'status',
            'documentation',
        ]);
    }
}
