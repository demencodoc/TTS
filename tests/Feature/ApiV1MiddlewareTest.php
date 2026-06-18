<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiV1MiddlewareTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Giả lập một API Key cho quá trình test
        config(['app.api_key' => 'test-api-key-123']);
    }

    public function test_api_v1_rejects_requests_without_app_key()
    {
        // Gửi request không có Header
        $response = $this->getJson('/api/v1/ping');

        $response->assertStatus(401)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Unauthorized. Invalid or missing X-App-Key header.',
                 ]);
    }

    public function test_api_v1_rejects_requests_with_invalid_app_key()
    {
        // Gửi request sai Header
        $response = $this->withHeaders([
            'X-App-Key' => 'wrong-key-456'
        ])->getJson('/api/v1/ping');

        $response->assertStatus(401)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Unauthorized. Invalid or missing X-App-Key header.',
                 ]);
    }

    public function test_api_v1_allows_requests_with_valid_app_key()
    {
        // Gửi request ĐÚNG Header
        $response = $this->withHeaders([
            'X-App-Key' => 'test-api-key-123'
        ])->getJson('/api/v1/ping');

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'pong! X-App-Key is valid.',
                 ]);
    }
}
