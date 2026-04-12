<?php

namespace App\Domains\User\Services;

use App\Domains\User\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $users
    ) {}

    /**
     * Paginated listing with search/sort from validated request filters.
     *
     * @param  array<string, mixed>  $filters
     */
    public function paginateIndex(int $perPage, array $filters = []): LengthAwarePaginator
    {
        return $this->users->paginateForIndex($perPage, $filters);
    }
}
