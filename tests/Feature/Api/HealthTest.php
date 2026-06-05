<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HealthTest extends TestCase
{
    use RefreshDatabase;

    public function test_ping_returns_ok(): void
    {
        $this->getJson('/api/ping')
            ->assertOk()
            ->assertJson(['message' => 'API is working!']);
    }
}
