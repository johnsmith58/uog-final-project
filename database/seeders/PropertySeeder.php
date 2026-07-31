<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Property;
use Illuminate\Database\Seeder;

class PropertySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Property::factory()->count(10)->create();

        Property::create([
            'code' => 'SC',
            'name' => 'Star City Condo',
            'address' => 'Thanlyin, Yangon',
            'is_active' => true,
        ]);
    }
}
