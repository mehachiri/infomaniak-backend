<?php

namespace Tests\Feature\Bonus;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Group;
use Tests\TestCase;

#[Group('bonus')]
#[Group('monitoring')]
class HealthCheckTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_200_when_every_dependency_is_up()
    {
        Http::fake(['*' => Http::response([], 200)]);

        $this->getJson('/health')
            ->assertOk()
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('checks.database.status', 'up')
            ->assertJsonPath('checks.cache.status', 'up')
            ->assertJsonPath('checks.external_api.status', 'up')
            ->assertJsonPath('checks.queue.status', 'skipped'); // "sync" driver in tests
    }

    public function test_it_returns_503_when_a_dependency_is_down()
    {
        Http::fake(['*' => Http::response(null, 500)]);

        $this->getJson('/health')
            ->assertStatus(503)
            ->assertJsonPath('status', 'fail')
            ->assertJsonPath('checks.external_api.status', 'down')
            ->assertJsonPath('checks.database.status', 'up');
    }

    public function test_api_responses_carry_a_request_id()
    {
        $this->getJson('/api/movies')->assertHeader('X-Request-Id');
    }
}
