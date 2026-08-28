<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ChargeStatusEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PaymentVerificationRequest;
use App\Http\Services\Admin\PaymentVerificationService;
use App\Http\Services\RentPaymentReviewRoutingService;
use App\Models\Charge;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentVerificationService $verificationService,
        private readonly RentPaymentReviewRoutingService $reviewRouting,
    ) {}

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
        $reviewablePaymentIds = $payments->getCollection()
            ->filter(fn (Payment $payment) => $this->reviewRouting->canReview(auth()->user(), $payment))
            ->pluck('id');

        $summary = [
            'total_billed' => Charge::query()->sum('amount'),
            'collected' => Payment::query()->where('status', PaymentStatusEnum::VERIFIED)->sum('amount'),
            'pending' => Charge::query()->whereIn('status', [ChargeStatusEnum::PENDING, ChargeStatusEnum::PARTIALLY_PAID])->sum('balance_amount'),
            'overdue' => Charge::query()->where('status', ChargeStatusEnum::OVERDUE)->sum('balance_amount'),
        ];

        return view('admin.payments.index', compact('payments', 'summary', 'selectedStatus', 'perPage', 'reviewablePaymentIds'));
    }

    public function update(PaymentVerificationRequest $request)
    {
        $payment = Payment::query()->with(['charge.chargeType', 'charge.unit.unitOwners'])->find($request->payment_id);

        if (! $payment) {
            return back()->withErrors(['payment_id' => 'The selected payment is no longer available.']);
        }

        if (! $this->reviewRouting->canReview($request->user(), $payment)) {
            return back()->withErrors(['payment_id' => 'This rent payment must be reviewed by the unit landlord or an assigned property manager.']);
        }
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
