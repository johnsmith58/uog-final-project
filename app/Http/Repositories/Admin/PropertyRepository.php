<?php

declare(strict_types=1);

namespace App\Http\Repositories\Admin;

use App\Http\Interfaces\Repositories\Admin\PropertyRepositoryInterface;
use App\Http\Controllers\Traits\Search;
use App\Http\Interfaces\Repositories\Admin\BaseWebRepository;
use Illuminate\Database\Eloquent\Model;
use App\Models\Property;

class PropertyRepository extends BaseWebRepository implements PropertyRepositoryInterface
{
    use Search;

    protected $search = [
        "code",
        "name",
        "address"
    ];

    protected $filterByActive = ["is_active"];

    public function model(): String
    {
        return Property::class;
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
