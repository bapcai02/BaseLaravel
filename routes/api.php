<?php

use App\Domains\Auth\Http\Controllers\Api\AuthController;
use App\Domains\User\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/auth/login', [AuthController::class, 'login']);

    Route::post('/auth/refresh', [AuthController::class, 'refresh'])
        ->middleware('jwt.refresh');

    Route::middleware('auth:api')->group(function (): void {
        Route::get('/auth/me', [AuthController::class, 'me']);
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/users', [UserController::class, 'index']);
    });
});
