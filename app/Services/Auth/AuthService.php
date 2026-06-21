<?php

namespace App\Services\Auth;

use App\Enums\ApiErrorCode;
use App\Exceptions\ApiException;
use Illuminate\Contracts\Auth\Authenticatable;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthService
{
    /**
     * @param  array{email: string, password: string}  $credentials
     * @return array{access_token: string, token_type: string, expires_in: int}
     */
    public function attemptLogin(array $credentials): array
    {
        if (! $token = auth('api')->attempt($credentials)) {
            throw new ApiException(
                __('api.auth.invalid_credentials'),
                ApiErrorCode::Unauthorized,
                401
            );
        }

        return $this->accessTokenPayload($token);
    }

    public function currentUser(): ?Authenticatable
    {
        return auth('api')->user();
    }

    /**
     * @return array{access_token: string, token_type: string, expires_in: int}
     */
    public function refreshTokenPayload(): array
    {
        return $this->accessTokenPayload((string) JWTAuth::getToken());
    }

    public function logout(): void
    {
        auth('api')->logout();
    }

    /**
     * @return array{access_token: string, token_type: string, expires_in: int}
     */
    private function accessTokenPayload(string $accessToken): array
    {
        return [
            'access_token' => $accessToken,
            'token_type' => 'bearer',
            'expires_in' => (int) (auth('api')->factory()->getTTL() * 60),
        ];
    }
}
