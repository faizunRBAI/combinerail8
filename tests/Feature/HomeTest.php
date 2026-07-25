<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeTest extends TestCase
{
    public function test_home_page_returns_ok(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_health_endpoint_returns_ok_status(): void
    {
        $response = $this->getJson('/health');

        $response->assertStatus(200)
                 ->assertJson(['status' => 'ok']);
    }
}
