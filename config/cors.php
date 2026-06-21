<?php

$origins = env('CORS_ALLOWED_ORIGINS');

if ($origins === null || $origins === '') {
    $origins = env('FRONTEND_URL', 'http://localhost:5173');
}

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | JWT API: SPA sends Authorization: Bearer (no cookies). List SPA origins
    | in CORS_ALLOWED_ORIGINS (comma-separated) or FRONTEND_URL.
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    'allowed_origins' => array_values(array_filter(array_map(
        trim(...),
        explode(',', (string) $origins)
    ))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
