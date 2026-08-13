<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChargeStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\ResolvesReportDateRange;
use App\Models\Charge;
use App\Models\Payment;
use Carbon\Carbon;

class FinancialReportController extends Controller
{
    use ResolvesReportDateRange;

    public function index()
    {
        [$startDate, $endDate] = $this->reportDateRange();
        [$reportProperties, $selectedPropertyId] = $this->reportPropertyContext();
        $month = $endDate;

        $monthChargesQuery = Charge::query()
            ->with(['chargeType', 'unit.property', 'payments.invoice'])
            ->whereBetween('billing_month', [$startDate, $endDate]);
        $monthCharges = $this->filterByUnitProperty($monthChargesQuery, $selectedPropertyId)->get();

        $paymentQuery = Payment::query()
            ->where('status', PaymentStatusEnum::VERIFIED)
            ->whereHas('charge', fn ($query) => $query->whereBetween('billing_month', [$startDate, $endDate]));
        $collected = $this->filterByUnitProperty($paymentQuery, $selectedPropertyId, 'charge.unit')->sum('amount');

        $summary = [
            'total_billed' => $monthCharges->sum('amount'),
            'collected' => $collected,
            'pending' => $monthCharges->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::PARTIALLY_PAID])->sum('balance_amount'),
            'overdue' => $monthCharges->where('status', ChargeStatusEnum::OVERDUE)->sum('balance_amount'),
        ];

        $yearChargesQuery = Charge::query()
            ->with('chargeType')
            ->whereBetween('billing_month', [$startDate, $endDate]);
        $yearCharges = $this->filterByUnitProperty($yearChargesQuery, $selectedPropertyId)->get();
        $monthlyTrend = collect(range(1, 12))->map(function (int $number) use ($yearCharges): array {
            $charges = $yearCharges->filter(fn (Charge $charge) => $charge->billing_month?->month === $number);

            return [
                'label' => Carbon::create()->month($number)->format('M'),
                'billed' => (float) $charges->sum('amount'),
            ];
        });

        $revenueByType = $monthCharges
            ->groupBy(fn (Charge $charge) => $charge->chargeType?->name ?? 'Unassigned')
            ->map(fn ($charges) => (float) $charges->sum('amount'))
            ->sortDesc();

        $revenueByProperty = $monthCharges
            ->groupBy(fn (Charge $charge) => $charge->unit?->property?->name ?? 'Unassigned')
            ->map(fn ($charges) => [
                'billed' => (float) $charges->sum('amount'),
                'collected' => (float) $charges->sum('paid_amount'),
            ]);

        $invoiceRowsQuery = Charge::query()
            ->with(['chargeType', 'unit', 'payments.invoice'])
            ->whereBetween('billing_month', [$startDate, $endDate]);
        $invoiceRows = $this->filterByUnitProperty($invoiceRowsQuery, $selectedPropertyId)
            ->latest('created_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reports.financial', compact(
            'startDate',
            'endDate',
            'month',
            'summary',
            'monthlyTrend',
            'revenueByType',
            'revenueByProperty',
            'invoiceRows',
            'reportProperties',
            'selectedPropertyId',
        ));
    }
}
