<?php

namespace App\Domains\Auth\Http\Controllers\Api;

use App\Domains\Auth\Http\Requests\LoginRequest;
use App\Domains\Auth\Services\AuthService;
use App\Http\Controllers\Api\BaseController;
use App\Support\ApiResponder;
use Illuminate\Http\JsonResponse;

class AuthController extends BaseController
{
    public function __construct(
        protected AuthService $authService
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $payload = $this->authService->attemptLogin($request->validated());

        if ($payload === null) {
            return ApiResponder::error(__('api.auth.invalid_credentials'), 401);
        }

        return $this->ok($payload, __('api.auth.login_success'));
    }

    public function me(): JsonResponse
    {
        return $this->ok($this->authService->currentUser());
    }

    public function refresh(): JsonResponse
    {
        return $this->ok($this->authService->refreshTokenPayload());
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return $this->ok(null, __('api.auth.logged_out'));
    }
}
