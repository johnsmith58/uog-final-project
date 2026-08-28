<?php

declare(strict_types=1);

namespace App\Http\Repositories\Admin;

use App\Http\Controllers\Traits\Search;
use App\Http\Interfaces\Repositories\Admin\BaseWebRepository;
use App\Http\Interfaces\Repositories\Admin\UnitRepositoryInterface;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class UnitRepository extends BaseWebRepository implements UnitRepositoryInterface
{
    use Search;

    protected $search = [
        'code',
        // 'floor',
        'unit_type',
        'area',
        'unit_status',
        'property.name',
        'building.name',
    ];

    // protected $filterByActive = ["is_active"];

    public function model(): string
    {
        return Unit::class;
    }

    public function queryByRequest(Request $request): Builder
    {
        return parent::queryByRequest($request)
            ->when($request->filled('property_id'), fn (Builder $query) => $query->where('property_id', $request->property_id))
            ->when($request->filled('building_id'), fn (Builder $query) => $query->where('building_id', $request->building_id))
            ->when($request->filled('unit_type'), fn (Builder $query) => $query->where('unit_type', $request->unit_type))
            ->when($request->filled('unit_status'), fn (Builder $query) => $query->where('unit_status', $request->unit_status));
    }

    public function store(array $data): Model
    {
        $this->model->fill($data)->save();

        return $this->model;
    }

    public function update(Model $model, array $data): Model
    {
        $model->update($data);

        return $model;
    }
}
