<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_up_returns_ok_when_database_is_reachable(): void
    {
        Config::set('health.check_database', true);
        Config::set('health.check_redis', false);

        $this->get('/up')->assertOk();
    }

    public function test_up_returns_server_error_when_database_check_fails(): void
    {
        Config::set('health.check_database', true);
        Config::set('health.check_redis', false);

        DB::shouldReceive('connection->getPdo')
            ->once()
            ->andThrow(new \PDOException('Connection refused'));

        $this->get('/up')->assertStatus(500);
    }

    public function test_up_pings_redis_when_enabled(): void
    {
        if (! config('database.redis.default.host')) {
            $this->markTestSkipped('Redis is not configured for this environment.');
        }

        Config::set('health.check_database', false);
        Config::set('health.check_redis', true);

        $this->get('/up')->assertOk();
    }

    public function test_api_health_returns_json_envelope(): void
    {
        Config::set('health.check_database', true);
        Config::set('health.check_redis', false);

        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonPath('data.status', 'ok')
            ->assertJsonPath('data.checks.database', true)
            ->assertJsonPath('data.checks.redis', false);
    }
}
