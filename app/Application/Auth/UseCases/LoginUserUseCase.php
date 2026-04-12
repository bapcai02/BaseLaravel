<?php

namespace App\Application\Auth\UseCases;

final class LoginUserUseCase
{
    /**
     * @param  array{email: string, password: string}  $credentials
     * @return array{access_token: string, token_type: string, expires_in: int}|null
     */
    public function execute(array $credentials): ?array
    {
        if (! $token = auth('api')->attempt($credentials)) {
            return null;
        }

        return $this->accessTokenPayload($token);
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
