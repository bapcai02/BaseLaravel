<?php

namespace App\Interfaces\Http\Controllers\Api\User;

use App\Application\User\UseCases\PaginateUsersForIndexUseCase;
use App\Interfaces\Http\Controllers\Api\BaseController;
use App\Interfaces\Http\Requests\User\IndexUserRequest;
use Illuminate\Http\JsonResponse;

class UserController extends BaseController
{
    public function __construct(
        protected PaginateUsersForIndexUseCase $paginateUsersForIndex
    ) {}

    public function index(IndexUserRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $perPage = pagination_per_page($validated['per_page'] ?? null);

        return $this->ok(
            $this->paginateUsersForIndex->execute($perPage, $validated)
        );
    }
}
