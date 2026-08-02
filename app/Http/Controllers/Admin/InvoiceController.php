<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChargeStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Charge;
use App\Models\Invoice;
use App\Models\Payment;

class InvoiceController extends Controller
{
    public function index()
    {
        $selectedStatus = request('status');
        $perPage = (int) request('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50], true) ? $perPage : 10;

        $invoices = Invoice::query()
            ->with(['user', 'unit', 'payment.charge.chargeType'])
            ->when($selectedStatus, fn ($query) => $query->whereHas('payment.charge', fn ($chargeQuery) => $chargeQuery->where('status', $selectedStatus)))
            ->latest('issued_at')
            ->paginate($perPage)
            ->withQueryString();

        $summary = [
            'total_billed' => Charge::query()->sum('amount'),
            'collected' => Payment::query()->where('status', PaymentStatusEnum::VERIFIED)->sum('amount'),
            'pending' => Charge::query()->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::PARTIALLY_PAID])->sum('balance_amount'),
            'overdue' => Charge::query()->where('status', ChargeStatusEnum::OVERDUE)->sum('balance_amount'),
        ];

        $statuses = [
            ChargeStatusEnum::PENDING,
            ChargeStatusEnum::PAID,
            ChargeStatusEnum::OVERDUE,
            ChargeStatusEnum::CANCELLED,
        ];

        return view('admin.invoices.index', compact('invoices', 'summary', 'statuses', 'selectedStatus', 'perPage'));
    }
}
