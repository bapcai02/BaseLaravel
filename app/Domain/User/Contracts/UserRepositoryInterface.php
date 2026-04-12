<?php

namespace App\Domain\User\Contracts;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Port: user persistence for the User domain (framework-agnostic contract).
 */
interface UserRepositoryInterface
{
    /**
     * @param  array<string, mixed>  $filters  validated list params (search, orderBy, …)
     * @return LengthAwarePaginator<int, User>
     */
    public function paginateForIndex(int $perPage, array $filters = []): LengthAwarePaginator;
}
