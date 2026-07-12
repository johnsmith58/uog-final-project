<?php

declare(strict_types=1);

namespace App\Http\Interfaces\Repositories\Admin;

use App\Http\Controllers\Traits\GetList;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Database\Eloquent\Model;

abstract class BaseWebRepository
{
    use GetList;

    private Application $app;

    public Model $model;

    protected $query;

    public function __construct(Application $app)
    {
        $this->app = $app;
        $this->init();
    }

    abstract protected function model(): string;

    private function init(): void
    {
        $model = $this->app->make($this->model());

        $this->model = $model;
    }

    public function query()
    {
        if (!$this->query) {
            $model = static::model();
            $this->query = $model::query();
        }

        return $this->query;
    }

    public function where($column, $value)
    {
        $this->query()->where($column, $value);

        return $this;
    }

    public function update(Model $model, array $value)
    {
        $model->update($value);

        return $this;
    }

    public function find($id): Model
    {
        return $this->query()->find($id);
    }

    public function destroy(Model $model): bool
    {
        return $model->delete();
    }
}
