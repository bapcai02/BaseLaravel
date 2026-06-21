<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseController;
use App\Http\Requests\User\IndexUserRequest;
use App\Models\User;
use App\Services\User\UserService;
use App\Transform\User\UserResource;
use Illuminate\Http\JsonResponse;

class UserController extends BaseController
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(IndexUserRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $perPage = pagination_per_page($validated['per_page'] ?? null);

        $paginator = $this->userService->paginateIndex($perPage, $validated);

        return $this->success(
            $paginator->through(fn (User $user) => UserResource::make($user)->resolve())
        );
    }
}
