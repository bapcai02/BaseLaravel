<?php

namespace App\Domains\User\Http\Controllers\Api;

use App\Domains\User\Http\Requests\IndexUserRequest;
use App\Domains\User\Services\UserService;
use App\Http\Controllers\Api\BaseController;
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
