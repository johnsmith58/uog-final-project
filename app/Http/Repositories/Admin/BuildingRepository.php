<?php

declare(strict_types=1);

namespace App\Http\Repositories\Admin;

use App\Http\Controllers\Traits\Search;
use App\Http\Interfaces\Repositories\Admin\BaseWebRepository;
use App\Http\Interfaces\Repositories\Admin\BuildingRepositoryInterface;
use App\Models\Building;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class BuildingRepository extends BaseWebRepository implements BuildingRepositoryInterface
{
    use Search;

    protected $search = [
        'property.name',
        'code',
        'name',
    ];

    protected $filterByActive = ['is_active'];

    public function model(): string
    {
        return Building::class;
    }

    public function queryByRequest(Request $request): Builder
    {
        return parent::queryByRequest($request)
            ->when($request->filled('property_id'), fn (Builder $query) => $query->where('property_id', $request->property_id));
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
