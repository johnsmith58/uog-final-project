<?php

declare(strict_types=1);

namespace App\Http\Repositories\Admin;

use App\Http\Controllers\Traits\Search;
use App\Http\Interfaces\Repositories\Admin\BaseWebRepository;
use App\Http\Interfaces\Repositories\Admin\RoleRepositoryInterface;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class RoleRepository extends BaseWebRepository implements RoleRepositoryInterface
{
    use Search;

    protected $search = ["name"];

    public function model(): String
    {
        return Role::class;
    }

    public function store(array $data): Model
    {
        $this->model->fill($data)->save();

        $this->model->syncPermissions($data['permissions']);

        return $this->model;
    }

    public function update(Model $model, array $data): Model
    {
        $model->update($data);

        $model->syncPermissions($data['permissions']);

        return $model;
    }
}
