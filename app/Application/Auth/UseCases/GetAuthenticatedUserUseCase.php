<?php

namespace App\Application\Auth\UseCases;

use Illuminate\Contracts\Auth\Authenticatable;

final class GetAuthenticatedUserUseCase
{
    public function execute(): ?Authenticatable
    {
        return auth('api')->user();
    }
}
