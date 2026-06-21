<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Health check dependencies
    |--------------------------------------------------------------------------
    |
    | Used by the /up endpoint (DiagnosingHealth). Disable Redis in local SQLite
    | setups without Redis; enable in Docker/production (REDIS_HOST set).
    |
    */

    'check_database' => env('HEALTH_CHECK_DATABASE', true),

    'check_redis' => env('HEALTH_CHECK_REDIS', (bool) env('REDIS_HOST')),

];
