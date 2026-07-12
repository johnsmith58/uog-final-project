<?php

namespace App\Http\Services\Admin;

use App\Http\Interfaces\Repositories\Admin\RoleRepositoryInterface;
use App\Http\Interfaces\Services\Admin\RoleServiceInterface;
use Exception;
use Illuminate\Database\Eloquent\Model;

class RoleService implements RoleServiceInterface
{
    protected $repository;

    public function __construct(RoleRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function store(array $data): Model
    {
        try {
            return $this->repository->store($data);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function update(Model $model, array $data): Model
    {
        try {
            return $this->repository->update($model, $data);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function destroy(Model $model): bool
    {
        try {
            if($model->users()->count() > 0)
            {
                throw new Exception('Cannot delete role with user');
            }
            return $this->repository->destroy($model);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
