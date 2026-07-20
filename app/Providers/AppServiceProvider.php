<?php

namespace App\Providers;

use App\Http\Interfaces\Repositories\Admin\AdminRepositoryInterface;
use App\Http\Repositories\Admin\PropertyRepository;
use App\Http\Interfaces\Repositories\Admin\PropertyRepositoryInterface;
use App\Http\Services\Admin\PropertyService;
use App\Http\Interfaces\Services\Admin\PropertyServiceInterface;
use URL;
use Illuminate\Support\ServiceProvider;
use App\Http\Interfaces\Repositories\Admin\RoleRepositoryInterface;
use App\Http\Interfaces\Services\Admin\AdminServiceInterface;
use App\Http\Interfaces\Services\Admin\RoleServiceInterface;
use App\Http\Repositories\Admin\AdminRepository;
use App\Http\Repositories\Admin\RoleRepository;
use App\Http\Services\Admin\AdminService;
use App\Http\Services\Admin\RoleService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(RoleServiceInterface::class, RoleService::class);
        $this->app->bind(RoleRepositoryInterface::class, RoleRepository::class);

        $this->app->bind(AdminServiceInterface::class, AdminService::class);
        $this->app->bind(AdminRepositoryInterface::class, AdminRepository::class);

        $this->app->bind(PropertyServiceInterface::class, PropertyService::class);
        $this->app->bind(PropertyRepositoryInterface::class, PropertyRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if(env("APP_ENV") != 'local')
        {
            URL::forceScheme('https');
        }
    }
}
