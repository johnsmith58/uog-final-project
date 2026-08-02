<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Payment;

class PaymentReviewController extends Controller
{
    public function index()
    {
        $pendingPayments = Payment::query()
            ->with(['charge.chargeType', 'charge.unit', 'user', 'evidences'])
            ->where('status', PaymentStatusEnum::PENDING)
            ->latest('paid_at')
            ->paginate(10);

        $summary = [
            'pending_count' => Payment::query()->where('status', PaymentStatusEnum::PENDING)->count(),
            'pending_amount' => Payment::query()->where('status', PaymentStatusEnum::PENDING)->sum('amount'),
            'verified_count' => Payment::query()->where('status', PaymentStatusEnum::VERIFIED)->count(),
            'rejected_count' => Payment::query()->where('status', PaymentStatusEnum::REJECTED)->count(),
        ];

        return view('admin.payment-review.index', compact('pendingPayments', 'summary'));
    }
}
