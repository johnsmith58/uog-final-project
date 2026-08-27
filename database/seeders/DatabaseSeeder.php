<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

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
            StaffPropertySeeder::class,
            BuildingSeeder::class,
            UnitSeeder::class,

            UnitOwnerSeeder::class,
            LeaseSeeder::class,

            MaintenanceRequestCategorySeeder::class,
            MaintenanceRequestSeeder::class,
            ChargeSeeder::class,
            PaymentSeeder::class,
            PaymentEvidenceSeeder::class,
            InvoiceSeeder::class,
        ]);
    }
}
