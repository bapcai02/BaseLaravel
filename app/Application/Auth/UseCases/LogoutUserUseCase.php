<?php

namespace App\Application\Auth\UseCases;

final class LogoutUserUseCase
{
    public function execute(): void
    {
        auth('api')->logout();
    }
}
