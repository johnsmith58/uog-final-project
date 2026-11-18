<?php

namespace Tests\Feature;

use App\Enums\ChargeBasisEnum;
use App\Enums\ChargeFrequencyEnum;
use App\Enums\LeaseStatusEnum;
use App\Http\Services\Admin\ChargeGenerationService;
use App\Models\Charge;
use App\Models\ChargeType;
use App\Models\Lease;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class MonthlyChargePayerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Avoid the sample seeder's month-end date overflow when building fixtures.
        $this->travelTo(now()->startOfMonth()->addDays(14));
    }

    public function test_monthly_rent_is_assigned_to_tenant_and_can_be_paid_without_billing_the_owner(): void
    {
        $this->seed(DatabaseSeeder::class);
        $lease = Lease::query()->where('lease_status', LeaseStatusEnum::ACTIVE)->with('unit')->firstOrFail();
        $type = $this->monthlyRent();
        $this->actingAs(User::role(Role::$systemAdmin)->firstOrFail());
        $target = ['apply_type' => 'selected_units', 'property_id' => $lease->unit->property_id, 'unit_id' => $lease->unit_id];
        $service = app(ChargeGenerationService::class);

        $this->assertSame(1, $service->generate(now()->format('Y-m'), [$type->id], $target));
        $this->assertSame(0, $service->generate(now()->format('Y-m'), [$type->id], $target));
        $charge = Charge::where('charge_type_id', $type->id)->sole();
        $this->assertSame($lease->user_id, $charge->user_id);
        $this->assertEquals($lease->montly_rent_fee, $charge->amount);
        $this->assertDatabaseHas('notifications', ['modelable_id' => $charge->id, 'receiverable_id' => $lease->user_id]);
        $this->actingAs($lease->tenant)->get(route('tenant.dashboard'))->assertOk()->assertSee($charge->charge_no);
        $this->post(route('tenant.rent-payments.store'), [
            'charge_id' => $charge->id,
            'paid_at' => now()->toDateString(),
            'payment_method_type' => 'bank_transfer',
            'evidence' => UploadedFile::fake()->create('monthly-fee.pdf', 10, 'application/pdf'),
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', ['charge_id' => $charge->id, 'user_id' => $lease->user_id]);
    }

    public function test_monthly_rent_uses_the_owner_when_no_active_lease_covers_the_billing_month(): void
    {
        $this->seed(DatabaseSeeder::class);
        $lease = Lease::query()->where('lease_status', LeaseStatusEnum::ACTIVE)->with('unit.unitOwners')->firstOrFail();
        $type = $this->monthlyRent();
        $period = $lease->end_date->copy()->addMonths(2)->format('Y-m');
        $this->actingAs(User::role(Role::$systemAdmin)->firstOrFail());
        app(ChargeGenerationService::class)->generate($period, [$type->id], [
            'apply_type' => 'selected_units', 'property_id' => $lease->unit->property_id, 'unit_id' => $lease->unit_id,
        ]);
        $this->assertSame($lease->unit->unitOwners->first()->user_id, Charge::where('charge_type_id', $type->id)->sole()->user_id);
    }

    public function test_a_leased_unit_without_an_owner_still_receives_a_tenant_monthly_rent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $lease = Lease::query()->where('lease_status', LeaseStatusEnum::ACTIVE)->with('unit')->firstOrFail();
        $lease->unit->unitOwners()->delete();
        $type = $this->monthlyRent();
        $this->actingAs(User::role(Role::$systemAdmin)->firstOrFail());
        app(ChargeGenerationService::class)->generate(now()->format('Y-m'), [$type->id], [
            'apply_type' => 'all_units', 'property_id' => $lease->unit->property_id,
        ]);
        $this->assertDatabaseHas('charges', ['charge_type_id' => $type->id, 'unit_id' => $lease->unit_id, 'user_id' => $lease->user_id]);
    }

    public function test_other_monthly_charge_types_are_assigned_to_the_landlord_even_with_an_active_lease(): void
    {
        $this->seed(DatabaseSeeder::class);
        $lease = Lease::query()->where('lease_status', LeaseStatusEnum::ACTIVE)->with('unit.unitOwners')->firstOrFail();
        $this->actingAs(User::role(Role::$systemAdmin)->firstOrFail());

        foreach (['Maintenance', 'Utilities', 'Other'] as $category) {
            $type = $this->monthlyRent();
            $type->update(['name' => 'Monthly '.$category, 'category' => $category]);
            app(ChargeGenerationService::class)->generate(now()->format('Y-m'), [$type->id], [
                'apply_type' => 'selected_units', 'property_id' => $lease->unit->property_id, 'unit_id' => $lease->unit_id,
            ]);
            $charge = Charge::where('charge_type_id', $type->id)->sole();
            $this->assertSame($lease->unit->unitOwners->first()->user_id, $charge->user_id);
            $this->assertDatabaseHas('notifications', ['modelable_id' => $charge->id, 'receiverable_id' => $charge->user_id]);
            $this->assertDatabaseMissing('charges', ['charge_type_id' => $type->id, 'user_id' => $lease->user_id]);
        }
    }

    public function test_override_is_the_final_amount_for_rent_and_other_charge_types(): void
    {
        $this->seed(DatabaseSeeder::class);
        $lease = Lease::query()->where('lease_status', LeaseStatusEnum::ACTIVE)->with('unit')->firstOrFail();
        $this->actingAs(User::role(Role::$systemAdmin)->firstOrFail());

        foreach (['Rent', 'Maintenance'] as $category) {
            $type = $this->monthlyRent();
            $type->update(['category' => $category, 'amount' => 0, 'basis' => ChargeBasisEnum::PER_SQUARE_METER]);
            app(ChargeGenerationService::class)->generate(now()->format('Y-m'), [$type->id], [
                'apply_type' => 'selected_units', 'property_id' => $lease->unit->property_id,
                'unit_id' => $lease->unit_id, 'override_amount' => '250.75',
            ]);
            $charge = Charge::where('charge_type_id', $type->id)->sole();
            $this->assertEquals(250.75, $charge->amount);
            $this->assertEquals(250.75, $charge->balance_amount);
        }
    }

    public function test_zero_or_negative_amount_from_any_source_cannot_create_a_charge(): void
    {
        $this->seed(DatabaseSeeder::class);
        $lease = Lease::query()->where('lease_status', LeaseStatusEnum::ACTIVE)->with('unit')->firstOrFail();
        $this->actingAs(User::role(Role::$systemAdmin)->firstOrFail());
        $target = ['apply_type' => 'selected_units', 'property_id' => $lease->unit->property_id, 'unit_id' => $lease->unit_id];

        foreach (['override', 'lease', 'charge_type'] as $source) {
            foreach ([0, -10] as $amount) {
                $type = $this->monthlyRent();
                $lease->update(['montly_rent_fee' => $source === 'lease' ? $amount : 500]);
                if ($source === 'charge_type') {
                    $type->update(['category' => 'Maintenance', 'amount' => $amount]);
                }

                try {
                    app(ChargeGenerationService::class)->generate(now()->format('Y-m'), [$type->id],
                        $source === 'override' ? [...$target, 'override_amount' => $amount] : $target);
                    $this->fail('Non-positive amounts must be rejected.');
                } catch (ValidationException $exception) {
                    $this->assertArrayHasKey('override_amount', $exception->errors());
                }
                $this->assertDatabaseMissing('charges', ['charge_type_id' => $type->id]);
            }
        }
    }

    public function test_zero_charge_type_amount_does_not_replace_positive_lease_rent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $lease = Lease::query()->where('lease_status', LeaseStatusEnum::ACTIVE)->with('unit')->firstOrFail();
        $type = $this->monthlyRent();
        $type->update(['amount' => 0]);
        $this->actingAs(User::role(Role::$systemAdmin)->firstOrFail());
        app(ChargeGenerationService::class)->generate(now()->format('Y-m'), [$type->id], [
            'apply_type' => 'selected_units', 'property_id' => $lease->unit->property_id, 'unit_id' => $lease->unit_id,
        ]);
        $this->assertEquals($lease->montly_rent_fee, Charge::where('charge_type_id', $type->id)->sole()->amount);
    }

    private function monthlyRent(): ChargeType
    {
        return ChargeType::create([
            'name' => 'Monthly Rent', 'category' => 'Rent',
            'frequency' => ChargeFrequencyEnum::MONTHLY, 'basis' => ChargeBasisEnum::FIXED_PER_UNIT,
            'amount' => 100, 'is_active' => true,
        ]);
    }
}
