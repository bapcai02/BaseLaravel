<?php

namespace App\Application\Auth\UseCases;

use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

final class RefreshJwtUseCase
{
    /**
     * @return array{access_token: string, token_type: string, expires_in: int}
     */
    public function execute(): array
    {
        $token = (string) JWTAuth::getToken();

        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => (int) (auth('api')->factory()->getTTL() * 60),
        ];
    }
}
