<?php

namespace App\Http\Services\Admin;

use App\Http\Interfaces\Repositories\Admin\AdminRepositoryInterface;
use App\Http\Interfaces\Services\Admin\AdminServiceInterface;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminService implements AdminServiceInterface
{
    protected $repository;

    public function __construct(AdminRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function store(array $data): Model
    {
        try {
            $data['password'] = filled($data['password'] ?? null)
                ? Hash::make($data['password'])
                : null;

            return DB::transaction(fn () => $this->repository->store($data));
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function update(Model $model, array $data): Model
    {
        try {
            if (isset($data['password']) && $data['password']) {
                $data['password'] = Hash::make($data['password']);
            } else {
                unset($data['password']);
            }

            return DB::transaction(fn () => $this->repository->update($model, $data));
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

    public function updateLoginUser(Model $model, array $data): Model|bool
    {
        try {
            if (filled($data['oldpassword'] ?? null)) {
                if (Hash::check($data['oldpassword'], $model->password)) {
                    $model->password = Hash::make($data['newpassword']);
                } else {
                    return false;
                }
            }

            unset($data['oldpassword'], $data['newpassword'], $data['newpassword_confirmation']);

            return $this->repository->updateLoginUser($model, $data);
        } catch (Exception $e) {
            throw new Exception($e->getMessage());
        }
    }
}
