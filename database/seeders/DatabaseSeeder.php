<?php

namespace Database\Seeders;

use App\Models\UnitOwner;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
// use App\Models\NewsCategory;
// use App\Models\News;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PositionSeeder::class,
            DepartmentSeeder::class,
            
            RoleSeeder::class,
            UserSeeder::class,

            PropertySeeder::class,
            BuildingSeeder::class,
            UnitSeeder::class,
            UnitOwnerSeeder::class,
            LeaseSeeder::class,
            MaintenanceRequestCategorySeeder::class,
            MaintenanceRequestSeeder::class,
        ]);
    }
}
