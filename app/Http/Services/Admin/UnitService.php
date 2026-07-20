<?php

namespace App\Http\Services\Admin;

use App\Http\Interfaces\Repositories\Admin\UnitRepositoryInterface;
use App\Http\Interfaces\Services\Admin\UnitServiceInterface;
use Illuminate\Database\Eloquent\Model;
use Exception;

class UnitService implements UnitServiceInterface
{
    protected $repository;

    public function __construct(UnitRepositoryInterface $repository)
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
            return $this->repository->destroy($model);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    // Add methods specific to your service here
}
