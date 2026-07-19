<?php

declare(strict_types=1);

namespace App\Http\Controllers\Traits;

use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

trait Search
{
    /**
     * Apply keyword search.
     * Assume the model implements `Searchable` interface, which defines `scopeSearch`
     */
    public function applyTextSearch($qb, $keyword): Builder
    {
        if (!isset($this->search) || $this->search === false || is_null($keyword) || empty($keyword))
            return $qb;
        elseif (is_array($this->search) && count($this->search) == 0)
            throw new \LogicException(sprintf('Property $search must not be empty in model %s when using Search trait, or else change it to `false` to disable text search', static::class));

        $qb->where(function (Builder $q) use ($keyword) {
            foreach ($this->search as $col) {
                if (is_callable($col)) {
                    $col($q, $keyword);
                    continue;
                }

                $this->addSearchCondition($q, $col, 'LIKE', '%' . $keyword . '%');
            }
        });
        return $qb;
    }

    protected function addSearchCondition(Builder $query, string $columnPath, string $operator, mixed $value): void
    {
        if (str_contains($columnPath, '.')) {
            $segments = explode('.', $columnPath);
            $column = array_pop($segments);
            $relationPath = implode('.', $segments);

            if (!empty($relationPath)) {
                $query->orWhereHas($relationPath, function (Builder $relationQuery) use ($column, $operator, $value): void {
                    $relationQuery->where($column, $operator, $value);
                });

                return;
            }
        }

        $query->orWhere($columnPath, $operator, $value);
    }

    public function applyStatusFilter($qb, $status): builder
    {
        if($status != "null")
        {
            if ($status == "publish" || $status == "unpublish") {
                if (isset($this->filterByStatus) && is_array($this->filterByStatus) && count($this->filterByStatus) > 0) {
                    foreach ($this->filterByStatus as $statusField) {
                        $qb->where($statusField, $status);
                    }
                }
            } else {
                if (isset($this->filterByActive) && is_array($this->filterByActive) && count($this->filterByActive) > 0) {
                    foreach ($this->filterByActive as $activeField) {
                        $qb->where($activeField, $status);
                    }
                }
            }
        }
        return $qb;
    }

    public function applyDateFilter(Builder $qb, ?string $fromDate, ?string $toDate, $column = 'created_at'): Builder
    {
        if (isset($fromDate) || isset($toDate)) {
            $fromDate = isset($fromDate) ? Carbon::createFromFormat('d/m/Y', $fromDate) : null;
            $toDate = isset($toDate) ? Carbon::createFromFormat('d/m/Y', $toDate) : null;

            if (isset($fromDate)) {
                $fromDate = Carbon::parse($fromDate)->startOfDay();
                $qb->whereDate($column, '>=', $fromDate);
            }

            if (isset($toDate)) {
                $toDate = Carbon::parse($toDate)->endOfDay();
                $qb->whereDate($column, '<=', $toDate);
            }

            if (isset($fromDate) && isset($toDate)) {
                $qb->whereBetween($column, [Carbon::parse($fromDate)->startOfDay(), Carbon::parse($toDate)->endOfDay()]);
            }
        }
        return $qb;
    }

    public function applyFormStatusFilter($qb, $applyNowFilters): Builder
    {
        foreach ($applyNowFilters as $key => $value) {
            if (isset($value) && $value !== null && $value !== 'all' && $value != 0) {
                $qb->where($key, $value);
            }
        }

        return $qb;
    }

    /**
     * Apply search filters across multiple columns based on the searchable columns definition
     *
     * @param Builder $qb Query builder instance
     * @param array $searchableColumns Array of searchable column definitions
     * @param array $request Request parameters to filter by
     * @return Builder
     */
    public function searchInMultipleColumns(Builder $qb, array $searchableColumns, array $request): Builder
    {
        $searchKeyword = $request['search'] ?? null;

        if ($searchKeyword) {
            $qb->where(function (Builder $query) use ($searchableColumns, $searchKeyword) {
                foreach ($searchableColumns as $column) {
                    $columnPath = $column['column'];
                    $type = $column['type'];

                    if (isset($column['column']) && is_callable($column['column'])) {
                        $column['column']($query, $searchKeyword);
                        continue;
                    }

                    switch ($type) {
                        case 'text':
                            $query->orWhere($columnPath, 'LIKE', '%' . $searchKeyword . '%');
                            break;
                        case 'dropdown':
                            $query->orWhere($columnPath, $searchKeyword);
                            break;
                        case 'daterange':
                            // This part may require specific handling depending on the desired logic for date ranges with a single keyword
                            break;
                    }
                }
            });
        }

        return $qb;
    }

    public function applyCustomFilters(Builder $qb, array $request): Builder
    {
        $customFilters = $this->filterColumns();
        foreach ($customFilters as $filter) {
            $column = $filter['column'] ?? null;
            $value = $request[$filter['name']] ?? null;
            if ($value && $value !== 'all') {
                if ($column && is_callable($column)) {
                    $column($qb, $value);
                } else {
                    $qb->where($column, $value);
                }
            }
        }
        return $qb;
    }
}
