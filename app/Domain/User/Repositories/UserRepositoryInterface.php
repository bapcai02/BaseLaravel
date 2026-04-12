<?php

namespace App\Domain\User\Repositories;

use App\Domain\User\Entities\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Port: user persistence for the User bounded context.
 */
interface UserRepositoryInterface
{
    /**
     * @param  array<string, mixed>  $filters  validated list params (search, orderBy, …)
     * @return LengthAwarePaginator<int, User>
     */
    public function paginateForIndex(int $perPage, array $filters = []): LengthAwarePaginator;
}
