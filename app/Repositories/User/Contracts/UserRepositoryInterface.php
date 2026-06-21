<?php

namespace App\Repositories\User\Contracts;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserRepositoryInterface
{
    /**
     * @param  array<string, mixed>  $filters  validated list params (search, orderBy, …)
     * @return LengthAwarePaginator<int, User>
     */
    public function paginateForIndex(int $perPage, array $filters = []): LengthAwarePaginator;
}
