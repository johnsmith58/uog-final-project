<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Services\RentPaymentReviewRoutingService;
use App\Models\Payment;

class PaymentReviewController extends Controller
{
    public function __construct(private readonly RentPaymentReviewRoutingService $reviewRouting) {}

    public function index()
    {
        $selectedStatus = request('status');
        $payments = Payment::query()
            ->with(['charge.chargeType', 'charge.unit.property', 'user', 'evidences', 'invoice'])
            ->when($selectedStatus, fn ($query) => $query->where('status', $selectedStatus))
            ->latest('paid_at')
            ->paginate(15)
            ->withQueryString();
        $reviewablePaymentIds = $payments->getCollection()
            ->filter(fn (Payment $payment) => $this->reviewRouting->canReview(auth()->user(), $payment))
            ->pluck('id');

        $summary = [
            'pending_count' => Payment::query()->where('status', PaymentStatusEnum::PENDING)->count(),
            'pending_amount' => Payment::query()->where('status', PaymentStatusEnum::PENDING)->sum('amount'),
            'verified_count' => Payment::query()->where('status', PaymentStatusEnum::VERIFIED)->count(),
            'rejected_count' => Payment::query()->where('status', PaymentStatusEnum::REJECTED)->count(),
        ];

        return view('admin.payment-review.index', compact('payments', 'summary', 'selectedStatus', 'reviewablePaymentIds'));
    }
}
