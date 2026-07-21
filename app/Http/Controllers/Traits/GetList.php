<?php

declare(strict_types=1);

namespace App\Http\Controllers\Traits;

use Illuminate\Support\Str;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Database\Query\Builder;

trait GetList
{
    public function queryByRequest(Request $request): QueryBuilder
    {
        $qb = $this->query();

        if (method_exists($this, 'getSearchableColumns')) {
            $this->searchInMultipleColumns($qb, $this->getSearchableColumns(), $request->all());
        }

        // Keyword search
        if (method_exists($this, 'applyTextSearch')) {
            $this->applyTextSearch($qb, $request->query('search'));
        }

        return $qb;
    }

    public function getAllByRequest(
        Request $request,
        ?array $eagerLoads = null,
        ?array $scopes = null,
        ?string $roleType = null
    ): LengthAwarePaginator|Collection|QueryBuilder
    {
        $qb = $this->queryByRequest($request);

        // Pagination
        $page = $request->query('page', null);
        $perPage = $request->query('per_page', null);
        $order = $request->query('order_by', "desc");
        $sortBy = $request->query('sort_by', 'created_at');
        $isExport = $request->query('is_export', false);

        $customFilters = $request->except('page', 'per_page', 'order_by', 'sort_by', 'search');
        // if(count($customFilters))
        // {
        //     $this->applyCustomFilters($qb, $customFilters);
        // }

        if(class_basename($qb->getModel()) == 'User')
        {
            $path = parse_url($request->header('referer'), PHP_URL_PATH);
            if ($request->getPathInfo() == '/property-owners' || $roleType == Role::$propertyOwner)
            {
                $qb->whereHas('roles', function($q){
                    return $q->where('name', Role::$propertyOwner);
                });
            } else if ($request->getPathInfo() == '/tenants' || $roleType == Role::$tenant)
            {
                $qb->whereHas('roles', function($q){
                    return $q->where('name', Role::$tenant);
                });
            } else {
                $qb->whereHas('roles', function($q){
                    return $q->whereNotIn('name', [Role::$tenant, Role::$propertyOwner]);
                });
            }
        }

        if ($eagerLoads) {
            $qb->with($eagerLoads);
        }

        if($isExport) {
            return $qb;
        }

        if ($page > 0 && $perPage > 0) {

            if ($scopes) {
                foreach ($scopes as $item) {
                    $qb->{$item}();
                }
            }

            $collection = $qb->get();

            $sorted = $collection->sortBy(function ($item) use ($sortBy) {
                return Str::lower(data_get($item, $sortBy)); // case-insensitive alphabetical sort
            }, SORT_REGULAR, $order === 'desc')->values();

            // Paginate manually
            $total = $sorted->count();
            $results = $sorted->slice(($page - 1) * $perPage, $perPage)->values();

            return new LengthAwarePaginator(
                $results,
                $total,
                $perPage,
                $page,
                ['path' => request()->url(), 'query' => request()->query()]
            );
        }

        // No pagination
        return $qb->get();
    }
}
