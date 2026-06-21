<?php

namespace App\Traits;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Shared Eloquent repository helpers. Every concrete repository must implement
 * {@see static::baseQuery()} and {@see static::buildQuery()}.
 */
trait RepositoryTraits
{
    abstract protected function baseQuery(): Builder;

    /**
     * Apply domain filters (search, IDs, flags, …) to the query.
     *
     * @param  array<string, mixed>  $filters
     */
    abstract protected function buildQuery(Builder $query, array $filters): Builder;

    /**
     * @param  array<string, mixed>  $where  column => value (AND)
     */
    protected function applyWhereAttributes(Builder $query, array $where): void
    {
        foreach ($where as $column => $value) {
            if (is_array($value) && count($value) === 3) {
                [$col, $operator, $val] = $value;
                $query->where($col, $operator, $val);
            } else {
                $query->where($column, $value);
            }
        }
    }

    protected function buildRelationShip(Builder $query, array $relationship): Builder
    {
        if ($relationship !== []) {
            $query->with($relationship);
        }

        return $query;
    }

    /**
     * @param  array<string, string>  $orderBy  column => direction
     */
    protected function buildOrderBy(Builder $query, array $orderBy): Builder
    {
        foreach ($orderBy as $column => $direction) {
            if ($column !== '' && $column !== null && $direction !== '' && $direction !== null) {
                $query->orderBy((string) $column, strtolower((string) $direction));
            }
        }

        return $query;
    }

    protected function buildLimit(Builder $query, int $limit, int $offset): Builder
    {
        return $query->limit($limit)->offset($offset);
    }

    /**
     * @param  array<string, mixed>  $where
     * @param  list<string>  $columns
     */
    public function firstByWhere(array $where, array $relationship = [], array $columns = ['*']): ?Model
    {
        $query = $this->baseQuery();
        $this->applyWhereAttributes($query, $where);
        $query = $this->buildRelationShip($query, $relationship);

        return $query->first($columns);
    }

    /**
     * @param  list<string>  $columns
     */
    public function firstByWhereWithTrashed(array $where, array $relationship = [], array $columns = ['*']): ?Model
    {
        $query = $this->baseQuery()->withTrashed();
        $this->applyWhereAttributes($query, $where);
        $query = $this->buildRelationShip($query, $relationship);

        return $query->first($columns);
    }

    public function firstById(int|string $id, array $relationship = []): ?Model
    {
        $query = $this->baseQuery()->whereKey($id);
        $query = $this->buildRelationShip($query, $relationship);

        return $query->first();
    }

    /**
     * @param  list<int|string>  $ids
     */
    public function multiDelete(array $ids): int
    {
        if ($ids === []) {
            return 0;
        }

        $query = $this->baseQuery();
        $key = $query->getModel()->getQualifiedKeyName();

        return (int) $query->whereIn($key, $ids)->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @param  array<string, string>  $orderBy
     */
    public function firstByFilters(array $filters = [], array $relationship = [], array $orderBy = []): ?Model
    {
        $query = $this->buildQuery($this->baseQuery(), $filters);
        $query = $this->buildRelationShip($query, $relationship);
        $query = $this->buildOrderBy($query, $orderBy);

        return $query->first();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @param  array<string, string>  $orderBy
     */
    public function firstByFiltersWithTrashed(array $filters = [], array $relationship = [], array $orderBy = []): ?Model
    {
        $query = $this->baseQuery()->withTrashed();
        $query = $this->buildQuery($query, $filters);
        $query = $this->buildRelationShip($query, $relationship);
        $query = $this->buildOrderBy($query, $orderBy);

        return $query->first();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @param  array<string, string>  $orderBy
     * @return Collection<int, Model>
     */
    public function getByFilters(
        array $filters = [],
        array $relationship = [],
        int $limit = 10,
        int $offset = 0,
        array $orderBy = ['id' => 'desc']
    ): Collection {
        $query = $this->buildQuery($this->baseQuery(), $filters);
        $query = $this->buildRelationShip($query, $relationship);
        $query = $this->buildLimit($query, $limit, $offset);
        $query = $this->buildOrderBy($query, $orderBy);

        return $query->get();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @param  array<string, string>  $orderBy
     * @param  list<string>|string  $columns
     * @return Collection<int, Model>
     */
    public function getAllByFilters(
        array $filters = [],
        array $relationship = [],
        array $orderBy = [],
        array|string $columns = ['*']
    ): Collection {
        $query = $this->buildQuery($this->baseQuery(), $filters);
        $query = $this->buildRelationShip($query, $relationship);
        $query = $this->buildOrderBy($query, $orderBy);
        $cols = $this->normalizeSelectColumns($columns);

        return $query->get($cols);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @param  array<string, string>  $orderBy
     * @param  list<string>|string  $columns
     */
    public function paginateByFilters(
        array $filters = [],
        int $pageSize = 10,
        array $relationship = [],
        array $orderBy = ['id' => 'desc'],
        array|string $columns = ['*']
    ): LengthAwarePaginator {
        $query = $this->buildQuery($this->baseQuery(), $filters);
        $query = $this->buildRelationShip($query, $relationship);
        $query = $this->buildOrderBy($query, $orderBy);
        $cols = $this->normalizeSelectColumns($columns);

        return $query->paginate($pageSize, $cols);
    }

    /**
     * @param  list<string>|string  $columns
     */
    public function find(int|string $id, array|string $columns = ['*']): ?Model
    {
        return $this->baseQuery()->find($id, $this->normalizeSelectColumns($columns));
    }

    /**
     * @param  list<string>|string  $columns
     */
    public function findOrFail(int|string $id, array|string $columns = ['*']): Model
    {
        return $this->baseQuery()->findOrFail($id, $this->normalizeSelectColumns($columns));
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(array $attributes): Model
    {
        return $this->baseQuery()->getModel()->create($attributes);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function update(int|string $id, array $attributes): Model
    {
        $record = $this->findOrFail($id);
        $record->update($attributes);

        return $record->fresh() ?? $record;
    }

    public function delete(int|string $id): bool
    {
        return (bool) $this->findOrFail($id)->delete();
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function updateByFilters(array $filters, array $columns): int
    {
        return $this->buildQuery($this->baseQuery(), $filters)->update($columns);
    }

    /**
     * @param  array<int, array<string, mixed>>  $data
     */
    public function createMultiple(array $data): bool
    {
        if ($data === []) {
            return true;
        }

        $model = $this->baseQuery()->getModel();

        return $model::insert($data);
    }

    /**
     * @param  list<string>|string  $columns
     * @return list<string>
     */
    protected function normalizeSelectColumns(array|string $columns): array
    {
        if (is_array($columns)) {
            return $columns;
        }

        $trimmed = trim($columns);

        return $trimmed === '*' ? ['*'] : array_map('trim', explode(',', $trimmed));
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<array-key, mixed>
     */
    public function getColumnToArray(array $filters, string $value = 'id', ?string $key = null): array
    {
        $query = $this->buildQuery($this->baseQuery(), $filters);

        return $query->pluck($value, $key)->all();
    }

    public function countByFilters(array $filters = []): int
    {
        return $this->buildQuery($this->baseQuery(), $filters)->count();
    }

    public function existsByFilters(array $filters = []): bool
    {
        return $this->buildQuery($this->baseQuery(), $filters)->exists();
    }
}
