<?php

declare(strict_types=1);

namespace App\Http\Repositories\Admin;

use App\Http\Controllers\Traits\Search;
use App\Http\Interfaces\Repositories\Admin\BaseWebRepository;
use App\Http\Interfaces\Repositories\Admin\UserRepositoryInterface;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserRepository extends BaseWebRepository implements UserRepositoryInterface
{
    use Search;

    protected $search = ["name", "email", "phone_number"];
    protected $filterByActive = ["is_active"];

    public function model(): String
    {
        return User::class;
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
