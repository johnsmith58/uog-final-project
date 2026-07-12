<?php

declare(strict_types=1);

namespace App\Http\Interfaces\Repositories\Admin;

use Illuminate\Database\Eloquent\Model;

interface UserRepositoryInterface
{
    public function store(array $data): Model;

    public function update(Model $mode, array $data): Model;
}
