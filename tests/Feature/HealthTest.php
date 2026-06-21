<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_up_endpoint(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_health_endpoint_returns_json(): void
    {
        $r = $this->getJson('/health');
        $r->assertOk();
        $r->assertJsonStructure(['status', 'app', 'environment', 'checks' => ['db', 'cache']]);
    }
}
