<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChargeStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaymentVerificationRequest;
use App\Http\Services\Admin\PaymentVerificationService;
use App\Models\Charge;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentVerificationService $verificationService) {}

    public function index()
    {
        $selectedStatus = request('status');
        $perPage = (int) request('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50], true) ? $perPage : 10;

        $payments = Payment::query()
            ->with(['charge.chargeType', 'evidences', 'invoice'])
            ->when($selectedStatus, fn ($query) => $query->where('status', $selectedStatus))
            ->latest('paid_at')
            ->paginate($perPage)
            ->withQueryString();

        $summary = [
            'total_billed' => Charge::query()->sum('amount'),
            'collected' => Payment::query()->where('status', PaymentStatusEnum::VERIFIED)->sum('amount'),
            'pending' => Charge::query()->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::PARTIALLY_PAID])->sum('balance_amount'),
            'overdue' => Charge::query()->where('status', ChargeStatusEnum::OVERDUE)->sum('balance_amount'),
        ];

        return view('admin.payments.index', compact('payments', 'summary', 'selectedStatus', 'perPage'));
    }

    public function update(PaymentVerificationRequest $request)
    {
        $payment = Payment::findOrFail($request->payment_id);
        $this->verificationService->process($payment, $request->validated('status'));

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => 'Payment updated successfully.',
            ]);
        }

        $route = $request->input('redirect_to') === 'payment-review'
            ? 'admin.payment-review.index'
            : 'admin.payments.index';

        return redirect()->route($route, request()->query())
            ->with('alert-success', 'Payment updated successfully.');
    }
}
