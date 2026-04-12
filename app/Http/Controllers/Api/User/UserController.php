<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\User\IndexUserRequest;
use App\Services\User\UserService;
use Illuminate\Http\JsonResponse;

class UserController extends BaseController
{
    public function __construct(
        protected UserService $userService
    ) {}

    public function index(IndexUserRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $perPage = pagination_per_page($validated['per_page'] ?? null);

        return $this->ok(
            $this->userService->paginateIndex($perPage, $validated)
        );
    }
}
