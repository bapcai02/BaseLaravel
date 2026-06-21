<?php

namespace App\Http\Controllers\Api\Health;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Event;

class HealthController extends BaseController
{
    public function __invoke(): JsonResponse
    {
        Event::dispatch(new DiagnosingHealth);

        return $this->success([
            'status' => 'ok',
            'checks' => [
                'database' => (bool) config('health.check_database'),
                'redis' => (bool) config('health.check_redis'),
            ],
        ], __('api.health.ok'));
    }
}
