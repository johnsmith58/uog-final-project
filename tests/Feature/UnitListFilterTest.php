<?php

namespace Tests\Feature;

use App\Enums\UnitStatusEnum;
use App\Enums\UnitTypeEnum;
use App\Models\Building;
use App\Models\Property;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitListFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_unit_list_can_be_filtered_by_building_type_and_status(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::role(Role::$systemAdmin)->firstOrFail();
        $property = Property::factory()->create();
        $selectedBuilding = Building::factory()->create(['property_id' => $property->id]);
        $otherBuilding = Building::factory()->create(['property_id' => $property->id]);

        $matchingUnit = Unit::factory()->create([
            'property_id' => $property->id,
            'building_id' => $selectedBuilding->id,
            'code' => 'FILTER-MATCH',
            'unit_type' => UnitTypeEnum::TwoBedroom,
            'unit_status' => UnitStatusEnum::Available,
        ]);
        Unit::factory()->create([
            'property_id' => $property->id,
            'building_id' => $selectedBuilding->id,
            'code' => 'FILTER-WRONG-STATUS',
            'unit_type' => UnitTypeEnum::TwoBedroom,
            'unit_status' => UnitStatusEnum::Occupied,
        ]);
        Unit::factory()->create([
            'property_id' => $property->id,
            'building_id' => $otherBuilding->id,
            'code' => 'FILTER-WRONG-BUILDING',
            'unit_type' => UnitTypeEnum::TwoBedroom,
            'unit_status' => UnitStatusEnum::Available,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.units.index', [
            'page' => 1,
            'per_page' => 10,
            'property_id' => $property->id,
            'building_id' => $selectedBuilding->id,
            'unit_type' => UnitTypeEnum::TwoBedroom->value,
            'unit_status' => UnitStatusEnum::Available->value,
        ]));

        $response->assertOk();
        $this->assertSame([$matchingUnit->id], $response->viewData('lists')->pluck('id')->all());
    }
}
