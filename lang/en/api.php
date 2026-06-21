<?php

return [

    'success' => 'Data retrieved successfully',

    'created' => 'Created',

    'updated' => 'Updated',

    'deleted' => 'Deleted',

    'validation_invalid' => 'The given data was invalid.',

    'not_found' => 'Resource not found.',

    'http_not_found' => 'Not found.',

    'unauthenticated' => 'Unauthenticated.',

    'forbidden' => 'Forbidden.',

    'forbidden_action' => 'This action is unauthorized.',

    'too_many_requests' => 'Too many requests.',

    'health' => [
        'ok' => 'Application is healthy.',
    ],

    'server_error' => 'Something went wrong',

    'jwt_secret_missing' => 'JWT is not configured. Run `php artisan jwt:secret` and set JWT_SECRET in your environment.',

    'auth' => [
        'login_success' => 'Signed in successfully',
        'invalid_credentials' => 'Invalid credentials.',
        'logged_out' => 'Logged out',
    ],

];
