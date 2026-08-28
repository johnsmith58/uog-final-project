<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertyDetailTabsTest extends TestCase
{
    use RefreshDatabase;

    public function test_property_detail_displays_related_data_tabs(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::role(Role::$systemAdmin)->firstOrFail();
        $property = Property::query()->whereHas('units')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.properties.show', $property));

        $response->assertOk()
            ->assertSee('Buildings')
            ->assertSee('Units')
            ->assertSee('Landlords')
            ->assertSee('Tenants')
            ->assertSee('Maintenances')
            ->assertViewHasAll([
                'buildings',
                'units',
                'landlords',
                'leases',
                'maintenanceRequests',
                'maintenanceCounts',
            ]);
    }
}
