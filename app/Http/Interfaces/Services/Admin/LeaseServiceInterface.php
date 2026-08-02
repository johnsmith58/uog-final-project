<?php

declare(strict_types=1);

namespace App\Http\Interfaces\Services\Admin;

use Illuminate\Database\Eloquent\Model;

interface LeaseServiceInterface
{
    public function store(array $data): Model;

    public function update(Model $model, array $data): Model;

    public function destroy(Model $model): bool;
}
