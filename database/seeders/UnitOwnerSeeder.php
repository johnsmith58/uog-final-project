<?php

namespace Database\Seeders;

use App\Models\UnitOwner;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitOwnerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UnitOwner::factory()->count(10)->create();
    }
}
