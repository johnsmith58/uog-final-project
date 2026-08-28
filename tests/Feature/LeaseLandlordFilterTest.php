<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Role;
use App\Models\UnitOwner;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaseLandlordFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_lease_list_can_search_and_filter_by_landlord(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::role(Role::$systemAdmin)->firstOrFail();
        $ownership = UnitOwner::query()
            ->whereHas('unit.leases')
            ->with(['propertyOwner', 'unit.leases'])
            ->firstOrFail();
        $landlord = $ownership->propertyOwner;
        $landlord->update(['name' => 'LEASE SEARCH LANDLORD XYZ']);

        $response = $this->actingAs($admin)->get(route('admin.leases.index', [
            'page' => 1,
            'per_page' => 50,
            'search' => 'LEASE SEARCH LANDLORD XYZ',
            'landlord_id' => $landlord->id,
        ]));

        $response->assertOk();
        $leases = $response->viewData('lists');
        $this->assertNotEmpty($leases);
        $this->assertTrue($leases->every(fn (Lease $lease) => $lease->unit->unitOwners->contains('user_id', $landlord->id)));
    }
}
