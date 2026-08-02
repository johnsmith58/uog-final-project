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
        $month = $endDate;

        $monthCharges = Charge::query()
            ->with(['chargeType', 'unit.property', 'payments.invoice'])
            ->whereBetween('billing_month', [$startDate, $endDate])
            ->get();

        $collected = Payment::query()
            ->where('status', PaymentStatusEnum::VERIFIED)
            ->whereHas('charge', fn ($query) => $query->whereBetween('billing_month', [$startDate, $endDate]))
            ->sum('amount');

        $summary = [
            'total_billed' => $monthCharges->sum('amount'),
            'collected' => $collected,
            'pending' => $monthCharges->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::PARTIALLY_PAID])->sum('balance_amount'),
            'overdue' => $monthCharges->where('status', ChargeStatusEnum::OVERDUE)->sum('balance_amount'),
        ];

        $yearCharges = Charge::query()
            ->with('chargeType')
            ->whereBetween('billing_month', [$startDate, $endDate])
            ->get();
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

        $invoiceRows = Charge::query()
            ->with(['chargeType', 'unit', 'payments.invoice'])
            ->whereBetween('billing_month', [$startDate, $endDate])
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
        ));
    }
}
