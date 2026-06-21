<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Health\HealthController;
use App\Http\Controllers\Api\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', HealthController::class);

    Route::post('/auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:auth-login');

    Route::post('/auth/refresh', [AuthController::class, 'refresh'])
        ->middleware(['jwt.refresh', 'throttle:auth-refresh']);

    Route::middleware('auth:api')->group(function (): void {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/users', [UserController::class, 'index']);
    });
});
