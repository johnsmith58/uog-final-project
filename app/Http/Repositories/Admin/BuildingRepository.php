<?php

declare(strict_types=1);

namespace App\Http\Repositories\Admin;

use App\Http\Interfaces\Repositories\Admin\BuildingRepositoryInterface;
use App\Http\Interfaces\Repositories\Admin\BaseWebRepository;
use App\Models\Building;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\Traits\Search;

class BuildingRepository extends BaseWebRepository implements BuildingRepositoryInterface
{
    use Search;

    protected $search = [
        "property.name",
        "code",
        "name"
    ];

    protected $filterByActive = ["is_active"];

    public function model(): String
    {
        return Building::class;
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
