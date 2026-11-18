<?php

namespace App\Http\Controllers;

use App\Enums\ChargeStatusEnum;
use App\Enums\LeaseStatusEnum;
use App\Enums\MaintenanceRequestStatusEnum;
use App\Enums\NotificationStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Requests\Tenant\StoreMaintenanceRequest;
use App\Http\Requests\Tenant\SubmitRentPaymentRequest;
use App\Http\Services\PaymentNotificationService;
use App\Models\Charge;
use App\Models\Invoice;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\MaintenanceRequestCategory;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TenantDashboardController extends Controller
{
    public function index()
    {
        $tenant = auth()->user();
        $lease = Lease::query()->where('user_id', $tenant->id)->where('lease_status', LeaseStatusEnum::ACTIVE)->with(['unit.property', 'unit.building', 'unit.unitOwners.propertyOwner'])->latest('start_date')->first();
        $unitId = $lease?->unit_id;
        $rentCharges = $unitId ? Charge::query()
            ->where('user_id', $tenant->id)
            ->where('unit_id', $unitId)
            ->whereHas('chargeType', fn ($query) => $query->where('category', 'Rent'))
            ->with(['chargeType', 'unit', 'payments.invoice'])
            ->latest('billing_month')
            ->get() : collect();
        $pendingCharges = $rentCharges->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::OVERDUE, ChargeStatusEnum::PARTIALLY_PAID]);
        $openRequests = $unitId ? MaintenanceRequest::query()->where('unit_id', $unitId)->whereIn('status', [MaintenanceRequestStatusEnum::PENDING, MaintenanceRequestStatusEnum::ASSIGNED, MaintenanceRequestStatusEnum::IN_PROGRESS])->count() : 0;
        $owner = $lease?->unit?->unitOwners->first()?->propertyOwner;

        return view('tenant.dashboard', compact('tenant', 'lease', 'rentCharges', 'pendingCharges', 'openRequests', 'owner'));
    }

    public function submitRentPayment(SubmitRentPaymentRequest $request, PaymentNotificationService $notificationService)
    {
        $tenant = $request->user();
        $validated = $request->validated();
        $charge = Charge::query()
            ->whereKey($validated['charge_id'])
            ->where('user_id', $tenant->id)
            ->whereHas('chargeType', fn ($query) => $query->where('category', 'Rent'))
            ->whereHas('unit.leases', fn ($query) => $query
                ->where('user_id', $tenant->id)
                ->where('lease_status', LeaseStatusEnum::ACTIVE))
            ->first();

        if (! $charge) {
            return back()->withErrors(['charge_id' => 'The selected monthly rent charge is not available for your active lease.'])->withInput();
        }

        if (! in_array($charge->status, [ChargeStatusEnum::PENDING, ChargeStatusEnum::OVERDUE, ChargeStatusEnum::PARTIALLY_PAID], true)) {
            return back()->withErrors(['charge_id' => 'This monthly rent charge is not payable.'])->withInput();
        }

        if ($charge->payments()->where('status', PaymentStatusEnum::PENDING)->exists()) {
            return back()->withErrors(['charge_id' => 'This rent payment is already awaiting review.'])->withInput();
        }

        if ($charge->payments()->whereHas('invoice')->exists()) {
            return back()->withErrors(['charge_id' => 'An invoice has already been created for this rent charge.'])->withInput();
        }

        $payment = DB::transaction(function () use ($request, $validated, $charge, $tenant): Payment {
            $file = $request->file('evidence');
            $path = $file->store('payment-evidence', 'public');
            $payment = Payment::create([
                'payment_no' => 'PAY-'.now()->format('Ym').'-'.strtoupper(Str::random(8)),
                'charge_id' => $charge->id,
                'user_id' => $tenant->id,
                'amount' => $charge->balance_amount,
                'payment_method_type' => $validated['payment_method_type'],
                'reference_no' => $validated['reference_no'] ?? null,
                'paid_at' => $validated['paid_at'],
                'status' => PaymentStatusEnum::PENDING,
                'remark' => $validated['remark'] ?? null,
            ]);
            $payment->evidences()->create([
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'remark' => $validated['remark'] ?? null,
            ]);

            return $payment;
        });

        $notificationService->notifyPaymentSubmitted($payment, $tenant);

        return redirect()->route('tenant.dashboard')->with('alert-success', 'Monthly rent payment evidence submitted for review.');
    }

    public function lease()
    {
        $tenant = auth()->user();
        $lease = Lease::query()->where('user_id', $tenant->id)->where('lease_status', LeaseStatusEnum::ACTIVE)->with(['unit.property', 'unit.building', 'unit.unitOwners.propertyOwner'])->latest('start_date')->first();
        $maintenanceFee = $lease ? Charge::query()->where('unit_id', $lease->unit_id)->whereMonth('billing_month', now()->month)->whereYear('billing_month', now()->year)->whereHas('chargeType', fn ($query) => $query->where('category', 'Maintenance'))->sum('amount') : 0;
        $owner = $lease?->unit?->unitOwners->first()?->propertyOwner;

        return view('tenant.lease', compact('tenant', 'lease', 'maintenanceFee', 'owner'));
    }

    public function invoices()
    {
        $tenant = auth()->user();
        $unitIds = Lease::query()
            ->where('user_id', $tenant->id)
            ->pluck('unit_id');

        $invoices = Invoice::query()
            ->where('user_id', $tenant->id)
            ->whereIn('unit_id', $unitIds)
            ->with(['user', 'unit.property', 'payment.charge.chargeType'])
            ->latest('issued_at')
            ->paginate(15)
            ->withQueryString();

        return view('tenant.invoices', compact('tenant', 'invoices'));
    }

    public function maintenance()
    {
        $tenant = auth()->user();
        $unitIds = Lease::query()->where('user_id', $tenant->id)->pluck('unit_id');
        $requests = MaintenanceRequest::query()
            ->where('request_user_id', $tenant->id)
            ->with(['unit', 'maintenanceRequestCategory', 'assignedUser'])
            ->latest('request_date')
            ->paginate(10)
            ->withQueryString();
        $counts = [
            'open' => MaintenanceRequest::query()->where('request_user_id', $tenant->id)->whereIn('status', [MaintenanceRequestStatusEnum::PENDING, MaintenanceRequestStatusEnum::ASSIGNED])->count(),
            'inProgress' => MaintenanceRequest::query()->where('request_user_id', $tenant->id)->where('status', MaintenanceRequestStatusEnum::IN_PROGRESS)->count(),
            'completed' => MaintenanceRequest::query()->where('request_user_id', $tenant->id)->where('status', MaintenanceRequestStatusEnum::COMPLETED)->count(),
        ];
        $units = Unit::query()->whereIn('id', $unitIds)->orderBy('code')->get();
        $categories = MaintenanceRequestCategory::query()->where('is_active', true)->orderBy('name')->get();

        return view('tenant.maintenance', compact('tenant', 'requests', 'counts', 'units', 'categories'));
    }

    public function storeMaintenance(StoreMaintenanceRequest $request)
    {
        $tenant = auth()->user();
        abort_unless(Lease::query()->where('user_id', $tenant->id)->where('unit_id', $request->unit_id)->exists(), 403);

        $data = $request->safe()->except('photo');
        $data['request_user_id'] = $tenant->id;
        $data['request_date'] = now();
        $data['status'] = MaintenanceRequestStatusEnum::PENDING;

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('maintenance-requests', 'public');
        }

        MaintenanceRequest::create($data);

        return redirect()->route('tenant.maintenance')->with('alert-success', 'Maintenance request submitted.');
    }

    public function paymentHistory()
    {
        $tenant = auth()->user();
        $unitIds = Lease::query()->where('user_id', $tenant->id)->pluck('unit_id');
        $paymentQuery = Payment::query()
            ->where('user_id', $tenant->id)
            ->whereHas('charge', fn ($query) => $query->whereIn('unit_id', $unitIds))
            ->whereHas('charge.chargeType', fn ($query) => $query->where('category', 'Rent'));

        $payments = (clone $paymentQuery)
            ->with(['invoice', 'charge', 'evidences'])
            ->latest('paid_at')
            ->paginate(15)
            ->withQueryString();
        $verifiedQuery = (clone $paymentQuery)->where('status', PaymentStatusEnum::VERIFIED);
        $summary = [
            'totalPaid' => (clone $verifiedQuery)->sum('amount'),
            'paymentsMade' => (clone $paymentQuery)->count(),
            'verified' => $verifiedQuery->count(),
        ];

        return view('tenant.payment-history', compact('tenant', 'payments', 'summary'));
    }

    public function contactSupport()
    {
        $tenant = auth()->user();
        $lease = Lease::query()
            ->where('user_id', $tenant->id)
            ->where('lease_status', LeaseStatusEnum::ACTIVE)
            ->with('unit.property')
            ->latest('start_date')
            ->first();
        $unit = $lease?->unit;
        $property = $unit?->property;

        return view('tenant.contact-support', compact('tenant', 'lease', 'unit', 'property'));
    }

    public function notifications()
    {
        $tenant = auth()->user();
        $notifications = Notification::query()
            ->where('receiverable_type', $tenant::class)
            ->where('receiverable_id', $tenant->id)
            ->where('status', '!=', NotificationStatusEnum::DRAFT)
            ->where('send_at', '<=', now())
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();
        $unreadCount = Notification::query()
            ->where('receiverable_type', $tenant::class)
            ->where('receiverable_id', $tenant->id)
            ->where('status', '!=', NotificationStatusEnum::DRAFT)
            ->where('send_at', '<=', now())
            ->whereNull('read_at')
            ->count();

        return view('tenant.notifications', compact('notifications', 'unreadCount'));
    }

    public function markNotificationsRead()
    {
        $tenant = auth()->user();
        Notification::query()
            ->where('receiverable_type', $tenant::class)
            ->where('receiverable_id', $tenant->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return redirect()->route('tenant.notifications')->with('alert-success', 'All notifications marked as read.');
    }
}
