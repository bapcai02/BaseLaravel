<?php

namespace App\Interfaces\Http\Controllers\Api\Auth;

use App\Application\Auth\UseCases\GetAuthenticatedUserUseCase;
use App\Application\Auth\UseCases\LoginUserUseCase;
use App\Application\Auth\UseCases\LogoutUserUseCase;
use App\Application\Auth\UseCases\RefreshJwtUseCase;
use App\Interfaces\Http\Controllers\Api\BaseController;
use App\Interfaces\Http\Requests\Auth\LoginRequest;
use App\Support\ApiResponder;
use Illuminate\Http\JsonResponse;

class AuthController extends BaseController
{
    public function __construct(
        protected LoginUserUseCase $loginUser,
        protected GetAuthenticatedUserUseCase $getAuthenticatedUser,
        protected RefreshJwtUseCase $refreshJwt,
        protected LogoutUserUseCase $logoutUser
    ) {}

    public function login(LoginRequest $request): JsonResponse
    {
        $payload = $this->loginUser->execute($request->validated());

        if ($payload === null) {
            return ApiResponder::error(__('api.auth.invalid_credentials'), 401);
        }

        return $this->ok($payload, __('api.auth.login_success'));
    }

    public function me(): JsonResponse
    {
        return $this->ok($this->getAuthenticatedUser->execute());
    }

    public function refresh(): JsonResponse
    {
        return $this->ok($this->refreshJwt->execute());
    }

    public function logout(): JsonResponse
    {
        $this->logoutUser->execute();

        return $this->ok(null, __('api.auth.logged_out'));
    }
}
