<?php

namespace App\Application\User\UseCases;

use App\Domain\User\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final class PaginateUsersForIndexUseCase
{
    public function __construct(
        private UserRepositoryInterface $users
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     */
    public function execute(int $perPage, array $filters): LengthAwarePaginator
    {
        return $this->users->paginateForIndex($perPage, $filters);
    }
}
