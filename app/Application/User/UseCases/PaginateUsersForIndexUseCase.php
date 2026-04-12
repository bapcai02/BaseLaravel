<?php

namespace App\Application\User\UseCases;

use App\Domain\User\Entities\User;
use App\Domain\User\Repositories\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class PaginateUsersForIndexUseCase
{
    public function __construct(
        private UserRepositoryInterface $users
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, User>
     */
    public function execute(int $perPage, array $filters): LengthAwarePaginator
    {
        return $this->users->paginateForIndex($perPage, $filters);
    }
}
