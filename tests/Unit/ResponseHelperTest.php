<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Helpers\ResponseHelper;

class ResponseHelperTest extends TestCase
{
    public function test_success_response_structure(): void
    {
        $response = ResponseHelper::success(['key' => 'value'], 'Test message');
        
        $this->assertEquals(200, $response->status());
        
        $data = json_decode($response->content(), true);
        $this->assertTrue($data['success']);
        $this->assertEquals('Test message', $data['message']);
        $this->assertArrayHasKey('data', $data);
    }

    public function test_error_response_structure(): void
    {
        $response = ResponseHelper::error('Error message', 400);
        
        $this->assertEquals(400, $response->status());
        
        $data = json_decode($response->content(), true);
        $this->assertFalse($data['success']);
        $this->assertEquals('Error message', $data['message']);
    }

    public function test_validation_error_response(): void
    {
        $errors = ['field' => ['Field is required']];
        $response = ResponseHelper::validationError($errors);
        
        $this->assertEquals(422, $response->status());
        
        $data = json_decode($response->content(), true);
        $this->assertFalse($data['success']);
        $this->assertArrayHasKey('errors', $data);
    }
}
