<?php

namespace App\Infrastructure\Persistence\Eloquent;

use App\Domain\User\Entities\User as UserEntity;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Models\User;
use App\Traits\RepositoryTraits;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

final class UserRepository implements UserRepositoryInterface
{
    use RepositoryTraits;

    /** @var list<string> */
    private const SEARCH_FIELDS = ['name', 'email'];

    /** @var list<string> */
    private const SORTABLE_COLUMNS = ['id', 'name', 'email', 'created_at'];

    protected function baseQuery(): Builder
    {
        return User::query();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    protected function buildQuery(Builder $query, array $filters): Builder
    {
        $term = $filters['search'] ?? null;
        if (is_string($term) && $term !== '') {
            $fields = self::SEARCH_FIELDS;
            $raw = $filters['searchFields'] ?? null;
            if (is_string($raw) && $raw !== '') {
                $fields = [];
                foreach (array_map('trim', explode(',', $raw)) as $field) {
                    if ($field !== '' && in_array($field, self::SEARCH_FIELDS, true)) {
                        $fields[] = $field;
                    }
                }
            }

            if ($fields !== []) {
                $escaped = addcslashes($term, '%_\\');
                $pattern = '%'.$escaped.'%';
                $query->where(function (Builder $inner) use ($fields, $pattern): void {
                    foreach ($fields as $field) {
                        $inner->orWhere($field, 'like', $pattern);
                    }
                });
            }
        }

        $orderBy = $filters['orderBy'] ?? null;
        if (is_string($orderBy) && $orderBy !== '' && in_array($orderBy, self::SORTABLE_COLUMNS, true)) {
            $dir = strtolower((string) ($filters['sortedBy'] ?? 'asc'));
            $query->orderBy($orderBy, in_array($dir, ['asc', 'desc'], true) ? $dir : 'asc');
        } else {
            $query->orderBy('id', 'desc');
        }

        return $query;
    }

    public function paginateForIndex(int $perPage, array $filters = []): LengthAwarePaginator
    {
        $paginator = $this->paginateByFilters($filters, $perPage, [], []);
        $paginator->setCollection(
            $paginator->getCollection()->map(
                static fn (User $model): UserEntity => UserEntity::fromModel($model)
            )
        );

        return $paginator;
    }
}
