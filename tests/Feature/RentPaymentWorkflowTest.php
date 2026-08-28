<?php

namespace Tests\Feature;

use App\Enums\ChargeStatusEnum;
use App\Enums\InvoiceTypeEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Services\Admin\ChargeGenerationService;
use App\Models\Charge;
use App\Models\ChargeType;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Role;
use App\Models\UnitOwner;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class RentPaymentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_submission_can_be_verified_by_the_unit_owner_and_creates_a_rent_invoice(): void
    {
        $this->seed(DatabaseSeeder::class);

        $rentCharge = Charge::query()
            ->whereHas('chargeType', fn ($query) => $query->where('category', 'Rent'))
            ->with(['user', 'payments.invoice'])
            ->firstOrFail();

        $rentCharge->payments->each(function (Payment $payment): void {
            $payment->invoice?->forceDelete();
            $payment->evidences()->forceDelete();
            $payment->forceDelete();
        });
        $rentCharge->update([
            'status' => ChargeStatusEnum::OVERDUE,
            'paid_amount' => 0,
            'balance_amount' => $rentCharge->amount,
        ]);

        $response = $this->actingAs($rentCharge->user)->post(route('tenant.rent-payments.store'), [
            'charge_id' => $rentCharge->id,
            'paid_at' => now()->toDateString(),
            'payment_method_type' => 'mobile_banking',
            'reference_no' => 'TEST-RENT-001',
            'evidence' => UploadedFile::fake()->create('rent-evidence.pdf', 100, 'application/pdf'),
        ]);

        $response->assertRedirect(route('tenant.dashboard'))->assertSessionHasNoErrors();

        $submittedPayment = Payment::query()
            ->where('charge_id', $rentCharge->id)
            ->where('status', PaymentStatusEnum::PENDING)
            ->latest('created_at')
            ->firstOrFail();

        $owner = UnitOwner::query()
            ->where('unit_id', $submittedPayment->charge->unit_id)
            ->firstOrFail()
            ->propertyOwner;

        $this->assertDatabaseHas('notifications', [
            'modelable_id' => $submittedPayment->id,
            'receiverable_id' => $owner->id,
            'senderable_id' => $rentCharge->user_id,
        ]);

        $reviewResponse = $this->actingAs($owner)->patch(route('owner.rent-payments.review'), [
            'payment_id' => $submittedPayment->id,
            'status' => 'verify',
        ]);

        $reviewResponse->assertRedirect(route('owner.rent-payments'))->assertSessionHasNoErrors();
        $this->assertSame(PaymentStatusEnum::VERIFIED, $submittedPayment->fresh()->status);
        $this->assertSame(InvoiceTypeEnum::RENT, $submittedPayment->fresh('invoice')->invoice->type);
        $this->assertSame('paid', $submittedPayment->charge->fresh()->status->value);
        $this->assertDatabaseHas('notifications', [
            'modelable_id' => $submittedPayment->id,
            'receiverable_id' => $rentCharge->user_id,
            'senderable_id' => $owner->id,
            'title' => 'Payment verified',
        ]);
    }

    public function test_ownerless_unit_rent_submission_notifies_and_can_be_reviewed_by_assigned_property_manager(): void
    {
        $this->seed(DatabaseSeeder::class);

        $rentCharge = Charge::query()
            ->whereHas('chargeType', fn ($query) => $query->where('category', 'Rent'))
            ->with(['user', 'payments.invoice', 'unit'])
            ->firstOrFail();

        $rentCharge->payments->each(function (Payment $payment): void {
            $payment->invoice?->forceDelete();
            $payment->evidences()->forceDelete();
            $payment->forceDelete();
        });
        UnitOwner::query()->where('unit_id', $rentCharge->unit_id)->delete();
        $rentCharge->update([
            'status' => ChargeStatusEnum::OVERDUE,
            'paid_amount' => 0,
            'balance_amount' => $rentCharge->amount,
        ]);

        $this->actingAs($rentCharge->user)->post(route('tenant.rent-payments.store'), [
            'charge_id' => $rentCharge->id,
            'paid_at' => now()->toDateString(),
            'payment_method_type' => 'bank_transfer',
            'evidence' => UploadedFile::fake()->create('ownerless-rent.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('tenant.dashboard'))->assertSessionHasNoErrors();

        $payment = Payment::query()
            ->where('charge_id', $rentCharge->id)
            ->where('status', PaymentStatusEnum::PENDING)
            ->firstOrFail();
        $manager = User::role(Role::$propertyManager)
            ->whereHas('assignedProperties', fn ($query) => $query->whereKey($rentCharge->unit->property_id))
            ->firstOrFail();
        $assistant = User::role(Role::$assistantPropertyManager)
            ->whereHas('assignedProperties', fn ($query) => $query->whereKey($rentCharge->unit->property_id))
            ->firstOrFail();

        $this->assertTrue(Notification::query()->where('modelable_id', $payment->id)->where('receiverable_id', $manager->id)->exists());
        $this->assertTrue(Notification::query()->where('modelable_id', $payment->id)->where('receiverable_id', $assistant->id)->exists());

        $this->actingAs($manager)->patch(route('admin.payments.update'), [
            'payment_id' => $payment->id,
            'status' => 'verify',
            'redirect_to' => 'payment-review',
        ])->assertRedirect(route('admin.payment-review.index'))->assertSessionHasNoErrors();

        $this->assertSame(PaymentStatusEnum::VERIFIED, $payment->fresh()->status);
        $this->assertSame(InvoiceTypeEnum::RENT, $payment->fresh('invoice')->invoice->type);
        $this->assertDatabaseHas('notifications', [
            'modelable_id' => $payment->id,
            'receiverable_id' => $rentCharge->user_id,
            'senderable_id' => $manager->id,
            'title' => 'Payment verified',
        ]);
    }

    public function test_generating_a_charge_notifies_the_landlord(): void
    {
        $this->seed(DatabaseSeeder::class);

        $ownership = UnitOwner::query()->with(['propertyOwner', 'unit'])->firstOrFail();
        $chargeType = ChargeType::query()->where('is_active', true)->firstOrFail();
        $admin = User::role(Role::$systemAdmin)->firstOrFail();
        $this->actingAs($admin);

        $count = app(ChargeGenerationService::class)->generate('2040-01', [$chargeType->id], [
            'apply_type' => 'selected_units',
            'property_id' => $ownership->property_id,
            'unit_id' => $ownership->unit_id,
        ]);

        $charge = Charge::query()
            ->where('user_id', $ownership->user_id)
            ->where('unit_id', $ownership->unit_id)
            ->where('charge_type_id', $chargeType->id)
            ->whereYear('billing_month', 2040)
            ->firstOrFail();

        $this->assertSame(1, $count);
        $this->assertDatabaseHas('notifications', [
            'modelable_id' => $charge->id,
            'receiverable_id' => $ownership->user_id,
            'senderable_id' => $admin->id,
            'title' => 'New charge generated',
        ]);
    }
}
