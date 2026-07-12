<?php

declare(strict_types=1);

namespace App\Http\Repositories\Admin;

use App\Http\Controllers\Traits\Search;
use App\Http\Interfaces\Repositories\Admin\AdminRepositoryInterface;
use App\Http\Interfaces\Repositories\Admin\BaseWebRepository;
use App\Models\Admin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class AdminRepository extends BaseWebRepository implements AdminRepositoryInterface
{
    use Search;

    protected $search = ["name", "email"];
    protected $filterByActive = ["is_active"];

    public function model(): String
    {
        return Admin::class;
    }

    public function store(array $data): Model
    {
        $this->model->fill($data)->save();

        $this->model->assignRole($data['role_id']);

        return $this->model;
    }

    public function update(Model $model, array $data): Model
    {
        $model->update($data);

        $model->syncRoles($data['role_id']);

        return $model;
    }

    public function updateLoginUser(Model $model , array $data): Model
    {
        $model->name = $data['name'];

        $model->save();

        return $model;
    }

}
