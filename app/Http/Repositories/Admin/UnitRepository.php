<?php

declare(strict_types=1);

namespace App\Http\Repositories\Admin;

use App\Http\Interfaces\Repositories\Admin\UnitRepositoryInterface;
use App\Http\Interfaces\Repositories\Admin\BaseWebRepository;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Traits\Search;

class UnitRepository extends BaseWebRepository implements UnitRepositoryInterface
{
    use Search;

    protected $search = [
        'code',
        // 'floor',
        'unit_type',
        'area',
        'unit_status',
        "property.name",
        "building.name"
    ];

    // protected $filterByActive = ["is_active"];

    public function model(): String
    {
        return Unit::class;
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
