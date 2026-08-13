<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChargeStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Charge;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Property;

class InvoiceController extends Controller
{
    public function index()
    {
        $selectedStatus = request('status');
        $perPage = (int) request('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50], true) ? $perPage : 10;
        $selectedPropertyId = request('property_id');

        $invoices = Invoice::query()
            ->with(['user', 'unit.property', 'payment.charge.chargeType'])
            ->when($selectedPropertyId, fn ($query) => $query->whereHas('unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)))
            ->when($selectedStatus, fn ($query) => $query->whereHas('payment.charge', fn ($chargeQuery) => $chargeQuery->where('status', $selectedStatus)))
            ->latest('issued_at')
            ->paginate($perPage)
            ->withQueryString();

        $summary = [
            'total_billed' => Charge::query()->when($selectedPropertyId, fn ($query) => $query->whereHas('unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)))->sum('amount'),
            'collected' => Payment::query()->when($selectedPropertyId, fn ($query) => $query->whereHas('charge.unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)))->where('status', PaymentStatusEnum::VERIFIED)->sum('amount'),
            'pending' => Charge::query()->when($selectedPropertyId, fn ($query) => $query->whereHas('unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)))->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::PARTIALLY_PAID])->sum('balance_amount'),
            'overdue' => Charge::query()->when($selectedPropertyId, fn ($query) => $query->whereHas('unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)))->where('status', ChargeStatusEnum::OVERDUE)->sum('balance_amount'),
        ];

        $statuses = [
            ChargeStatusEnum::PENDING,
            ChargeStatusEnum::PAID,
            ChargeStatusEnum::OVERDUE,
            ChargeStatusEnum::CANCELLED,
        ];

        $properties = Property::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.invoices.index', compact('invoices', 'summary', 'statuses', 'properties', 'selectedStatus', 'selectedPropertyId', 'perPage'));
    }
}
