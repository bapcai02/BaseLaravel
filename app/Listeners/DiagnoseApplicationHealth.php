<?php

namespace App\Listeners;

use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use RuntimeException;

class DiagnoseApplicationHealth
{
    public function handle(DiagnosingHealth $event): void
    {
        if (config('health.check_database')) {
            $this->pingDatabase();
        }

        if (config('health.check_redis')) {
            $this->pingRedis();
        }
    }

    private function pingDatabase(): void
    {
        try {
            DB::connection()->getPdo();
        } catch (\Throwable $e) {
            throw new RuntimeException('Database connection failed: '.$e->getMessage(), 0, $e);
        }
    }

    private function pingRedis(): void
    {
        try {
            $response = Redis::connection()->ping();

            if ($response === false) {
                throw new RuntimeException('Redis ping returned false.');
            }
        } catch (\Throwable $e) {
            throw new RuntimeException('Redis connection failed: '.$e->getMessage(), 0, $e);
        }
    }
}
