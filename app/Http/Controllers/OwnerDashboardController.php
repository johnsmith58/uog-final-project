<?php

namespace App\Http\Controllers;

use App\Enums\ChargeStatusEnum;
use App\Enums\LeaseStatusEnum;
use App\Enums\MaintenanceRequestStatusEnum;
use App\Enums\NotificationStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Enums\UnitStatusEnum;
use App\Http\Requests\Admin\MaintenanceRequestRequest;
use App\Http\Requests\Admin\SubmitOwnerPaymentRequest;
use App\Models\Charge;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\MaintenanceRequestCategory;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Property;
use App\Models\UnitOwner;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OwnerDashboardController extends Controller
{
    public function index()
    {
        $owner = auth()->user();
        $ownerships = UnitOwner::query()->where('user_id', $owner->id)->with(['unit.building', 'unit.activeLeases.tenant'])->get();
        $unitIds = $ownerships->pluck('unit_id');
        $charges = Charge::query()->where('user_id', $owner->id)->with('unit')->latest('due_date')->get();
        $pendingStatuses = [ChargeStatusEnum::PENDING, ChargeStatusEnum::OVERDUE, ChargeStatusEnum::PARTIALLY_PAID];
        $pendingCharges = $charges->whereIn('status', $pendingStatuses);
        $income = Payment::query()->where('user_id', $owner->id)->where('status', PaymentStatusEnum::VERIFIED)->whereMonth('verified_at', now()->month)->whereYear('verified_at', now()->year)->sum('amount');
        $maintenance = MaintenanceRequest::query()->whereIn('unit_id', $unitIds)->whereIn('status', [MaintenanceRequestStatusEnum::PENDING, MaintenanceRequestStatusEnum::ASSIGNED, MaintenanceRequestStatusEnum::IN_PROGRESS])->with('unit')->latest('request_date')->limit(5)->get();

        return view('owner.dashboard', [
            'owner' => $owner,
            'ownerships' => $ownerships,
            'pendingCharges' => $pendingCharges->take(5),
            'maintenance' => $maintenance,
            'stats' => [
                'units' => $ownerships->count(),
                'occupied' => $ownerships->filter(fn ($ownership) => $ownership->unit?->unit_status === UnitStatusEnum::Occupied)->count(),
                'tenants' => $ownerships->flatMap(fn ($ownership) => $ownership->unit?->activeLeases ?? collect())->count(),
                'income' => $income,
                'pending' => $pendingCharges->count(),
                'amountDue' => $pendingCharges->sum('balance_amount'),
            ],
        ]);
    }

    public function units()
    {
        $owner = auth()->user();
        [$ownerProperties, $selectedPropertyId] = $this->propertyContext();
        $ownerships = UnitOwner::query()->where('user_id', $owner->id)
            ->when($selectedPropertyId, fn ($query) => $query->where('property_id', $selectedPropertyId))
            ->with(['unit.property', 'unit.building', 'unit.activeLeases.tenant'])->get();
        $unitIds = $ownerships->pluck('unit_id');
        $monthlyFees = Charge::query()->where('user_id', $owner->id)->whereIn('unit_id', $unitIds)->whereMonth('billing_month', now()->month)->whereYear('billing_month', now()->year)->get()->groupBy('unit_id')->map->sum('amount');
        $openMaintenance = MaintenanceRequest::query()->whereIn('unit_id', $unitIds)->whereIn('status', [MaintenanceRequestStatusEnum::PENDING, MaintenanceRequestStatusEnum::ASSIGNED, MaintenanceRequestStatusEnum::IN_PROGRESS])->get()->groupBy('unit_id')->map->count();

        return view('owner.units', compact('owner', 'ownerships', 'monthlyFees', 'openMaintenance', 'ownerProperties', 'selectedPropertyId'));
    }

    public function tenants()
    {
        $owner = auth()->user();
        $unitIds = UnitOwner::query()->where('user_id', $owner->id)->pluck('unit_id');
        $leases = Lease::query()->whereIn('unit_id', $unitIds)->where('lease_status', LeaseStatusEnum::ACTIVE)->with(['tenant.position', 'unit'])->orderBy('unit_id')->get();

        return view('owner.tenants', compact('owner', 'leases'));
    }

    public function leases()
    {
        $owner = auth()->user();
        [$ownerProperties, $selectedPropertyId] = $this->propertyContext();
        $unitIds = UnitOwner::query()->where('user_id', $owner->id)
            ->when($selectedPropertyId, fn ($query) => $query->where('property_id', $selectedPropertyId))
            ->pluck('unit_id');
        $leases = Lease::query()->whereIn('unit_id', $unitIds)->with(['tenant', 'unit.property'])->orderByDesc('end_date')->get();

        return view('owner.leases', compact('owner', 'leases', 'ownerProperties', 'selectedPropertyId'));
    }

    public function charges()
    {
        $owner = auth()->user();
        [$ownerProperties, $selectedPropertyId] = $this->propertyContext();
        $charges = Charge::query()->where('user_id', $owner->id)
            ->when($selectedPropertyId, fn ($query) => $query->whereHas('unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)))
            ->with(['unit.property', 'payments.invoice'])->latest('due_date')->paginate(15)->withQueryString();
        $pending = $charges->getCollection()->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::OVERDUE, ChargeStatusEnum::PARTIALLY_PAID]);
        $invoices = Invoice::query()->where('user_id', $owner->id)
            ->when($selectedPropertyId, fn ($query) => $query->whereHas('unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)))
            ->with(['unit.property', 'payment.charge'])->latest('issued_at')->paginate(10, ['*'], 'invoices_page')->withQueryString();

        return view('owner.charges', compact('owner', 'charges', 'pending', 'invoices', 'ownerProperties', 'selectedPropertyId'));
    }

    public function submitPayment(SubmitOwnerPaymentRequest $request)
    {
        $owner = $request->user();
        $charge = Charge::query()
            ->whereKey($request->charge_id)
            ->where('user_id', $owner->id)
            ->firstOrFail();

        abort_if($charge->balance_amount <= 0, 422, 'This charge has no amount due.');
        abort_if(
            $charge->payments()->where('status', PaymentStatusEnum::PENDING)->exists(),
            422,
            'This charge already has a payment awaiting review.'
        );
        abort_if(
            $charge->payments()->whereHas('invoice')->exists(),
            422,
            'An invoice has already been created for this charge.'
        );

        DB::transaction(function () use ($request, $charge, $owner): void {
            $file = $request->file('evidence');
            $path = $file->store('payment-evidence', 'public');
            $payment = Payment::create([
                'payment_no' => 'PAY-'.now()->format('Ym').'-'.strtoupper(Str::random(8)),
                'charge_id' => $charge->id,
                'user_id' => $owner->id,
                'amount' => $charge->balance_amount,
                'payment_method_type' => $request->payment_method_type,
                'reference_no' => $request->reference_no,
                'paid_at' => $request->paid_at,
                'status' => PaymentStatusEnum::PENDING,
                'remark' => $request->remark,
            ]);
            $payment->evidences()->create([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'remark' => $request->remark,
            ]);
        });

        return redirect()->route('owner.charges')->with('alert-success', 'Payment evidence submitted for verification.');
    }

    public function maintenance()
    {
        $owner = auth()->user();
        [$ownerProperties, $selectedPropertyId] = $this->propertyContext();
        $ownershipQuery = UnitOwner::query()->where('user_id', $owner->id)
            ->when($selectedPropertyId, fn ($query) => $query->where('property_id', $selectedPropertyId));
        $unitIds = (clone $ownershipQuery)->pluck('unit_id');
        $requests = MaintenanceRequest::query()->whereIn('unit_id', $unitIds)->with(['unit.property', 'maintenanceRequestCategory', 'assignedUser'])->latest('request_date')->get();
        $units = $ownershipQuery->with('unit.property')->get()->pluck('unit')->filter();
        $categories = MaintenanceRequestCategory::query()->where('is_active', true)->orderBy('name')->get();
        $counts = ['open' => $requests->whereIn('status', [MaintenanceRequestStatusEnum::PENDING, MaintenanceRequestStatusEnum::ASSIGNED])->count(), 'in_progress' => $requests->where('status', MaintenanceRequestStatusEnum::IN_PROGRESS)->count(), 'completed' => $requests->where('status', MaintenanceRequestStatusEnum::COMPLETED)->count(), 'total' => $requests->count()];

        return view('owner.maintenance', compact('owner', 'requests', 'units', 'categories', 'counts', 'ownerProperties', 'selectedPropertyId'));
    }

    public function paymentHistory()
    {
        $owner = auth()->user();
        [$ownerProperties, $selectedPropertyId] = $this->propertyContext();
        $payments = Payment::query()->where('user_id', $owner->id)
            ->when($selectedPropertyId, fn ($query) => $query->whereHas('charge.unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)))
            ->with(['charge.unit.property', 'evidences', 'invoice'])->latest('paid_at')->paginate(15)->withQueryString();
        $invoicePayments = Payment::query()->where('user_id', $owner->id)->whereHas('invoice')
            ->when($selectedPropertyId, fn ($query) => $query->whereHas('charge.unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)))
            ->with(['charge.unit.property', 'evidences', 'invoice'])->latest('paid_at')->paginate(15, ['*'], 'invoice_page')->withQueryString();

        return view('owner.payment-history', compact('owner', 'payments', 'invoicePayments', 'ownerProperties', 'selectedPropertyId'));
    }

    public function notifications()
    {
        $owner = auth()->user();
        $notifications = Notification::query()
            ->where('receiverable_type', $owner::class)
            ->where('receiverable_id', $owner->id)
            ->where('status', '!=', NotificationStatusEnum::DRAFT)
            ->where('send_at', '<=', now())
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();
        $unreadCount = Notification::query()
            ->where('receiverable_type', $owner::class)
            ->where('receiverable_id', $owner->id)
            ->where('status', '!=', NotificationStatusEnum::DRAFT)
            ->where('send_at', '<=', now())
            ->whereNull('read_at')
            ->count();

        return view('owner.notifications', compact('owner', 'notifications', 'unreadCount'));
    }

    public function markNotificationsRead()
    {
        $owner = auth()->user();
        Notification::query()->where('receiverable_type', $owner::class)->where('receiverable_id', $owner->id)->whereNull('read_at')->update(['read_at' => now()]);

        return redirect()->route('owner.notifications')->with('alert-success', 'All notifications marked as read.');
    }

    public function storeMaintenance(MaintenanceRequestRequest $request)
    {
        $owner = auth()->user();
        abort_unless(UnitOwner::query()->where('user_id', $owner->id)->where('unit_id', $request->unit_id)->exists(), 403);
        MaintenanceRequest::create([...$request->validated(), 'request_user_id' => $owner->id, 'request_date' => now(), 'status' => MaintenanceRequestStatusEnum::PENDING]);

        return redirect()->route('owner.maintenance', request()->only('property_id'))->with('alert-success', 'Maintenance request submitted.');
    }

    private function propertyContext(): array
    {
        $owner = auth()->user();
        $properties = Property::query()
            ->whereHas('unitOwners', fn ($query) => $query->where('user_id', $owner->id))
            ->orderBy('name')
            ->get(['id', 'name']);
        $selectedPropertyId = request()->string('property_id')->toString() ?: null;

        abort_if($selectedPropertyId && ! $properties->contains('id', $selectedPropertyId), 403);

        return [$properties, $selectedPropertyId];
    }
}
