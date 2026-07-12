<?php

declare(strict_types=1);

namespace App\Http\Interfaces\Repositories\Admin;

use Illuminate\Database\Eloquent\Model;

interface AdminRepositoryInterface
{
    public function store(array $data): Model;

    public function update(Model $model, array $data): Model;

    public function updateLoginUser(Model $model , array $data): Model;
}
