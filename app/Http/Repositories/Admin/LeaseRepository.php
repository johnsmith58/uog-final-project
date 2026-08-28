<?php

declare(strict_types=1);

namespace App\Http\Repositories\Admin;

use App\Http\Controllers\Traits\Search;
use App\Http\Interfaces\Repositories\Admin\BaseWebRepository;
use App\Http\Interfaces\Repositories\Admin\LeaseRepositoryInterface;
use App\Models\Lease;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class LeaseRepository extends BaseWebRepository implements LeaseRepositoryInterface
{
    use Search;

    protected $search = [
        'lease_status',
        'unit.code',
        'tenant.name',
        'tenant.staff_id',
        'unit.unitOwners.propertyOwner.name',
    ];

    protected function model(): string
    {
        return Lease::class;
    }

    public function queryByRequest(Request $request): Builder
    {
        $query = parent::queryByRequest($request);

        $query->when($request->filled('lease_status'), fn (Builder $query) => $query->where('lease_status', $request->lease_status))
            ->when($request->filled('tenant_id'), fn (Builder $query) => $query->where('user_id', $request->tenant_id))
            ->when($request->filled('landlord_id'), fn (Builder $query) => $query->whereHas(
                'unit.unitOwners',
                fn (Builder $ownerQuery) => $ownerQuery->where('user_id', $request->landlord_id)
            ))
            ->when($request->filled('property_id'), fn (Builder $query) => $query->whereHas('unit', fn (Builder $unitQuery) => $unitQuery->where('property_id', $request->property_id)))
            ->when($request->filled('unit_id'), fn (Builder $query) => $query->where('unit_id', $request->unit_id));

        return $query;
    }

    public function store(array $data): Model
    {
        return Lease::create($data);
    }

    public function update(Model $model, array $data): Model
    {
        $model->update($data);

        return $model;
    }
}
