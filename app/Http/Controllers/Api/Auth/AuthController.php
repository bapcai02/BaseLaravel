<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\Auth\AuthService;
use App\Transform\User\UserResource;
use Illuminate\Http\JsonResponse;

class AuthController extends BaseController
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login(LoginRequest $request): JsonResponse
    {
        return $this->success(
            $this->authService->attemptLogin($request->validated()),
            __('api.auth.login_success')
        );
    }

    public function me(): JsonResponse
    {
        /** @var User $user */
        $user = $this->authService->currentUser();

        return $this->success(UserResource::make($user)->resolve());
    }

    public function refresh(): JsonResponse
    {
        return $this->success($this->authService->refreshTokenPayload());
    }

    public function logout(): JsonResponse
    {
        $this->authService->logout();

        return $this->success(null, __('api.auth.logged_out'));
    }
}
