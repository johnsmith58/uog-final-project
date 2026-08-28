<?php

namespace App\Http\Services\Admin;

use App\Enums\ChargeStatusEnum;
use App\Enums\InvoiceTypeEnum;
use App\Enums\PaymentStatusEnum;
use App\Http\Services\PaymentNotificationService;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PaymentVerificationService
{
    public function __construct(private readonly PaymentNotificationService $notificationService) {}

    public function process(Payment $payment, string $action): Payment
    {
        $processedPayment = DB::transaction(function () use ($payment, $action): Payment {
            $payment = Payment::query()->with('charge.chargeType')->lockForUpdate()->findOrFail($payment->id);

            if ($payment->status !== PaymentStatusEnum::PENDING) {
                throw ValidationException::withMessages([
                    'payment' => 'Only payments pending verification can be updated.',
                ]);
            }

            $status = $action === 'verify'
                ? PaymentStatusEnum::VERIFIED
                : PaymentStatusEnum::REJECTED;

            $payment->update([
                'status' => $status,
                'verified_by' => Auth::id(),
                'verified_at' => now(),
            ]);

            if ($status === PaymentStatusEnum::VERIFIED) {
                $this->createInvoiceAndUpdateCharge($payment);
            }

            return $payment->fresh(['charge', 'invoice']);
        });

        if ($reviewer = Auth::user()) {
            $this->notificationService->notifyPaymentReviewed($processedPayment, $reviewer);
        }

        return $processedPayment;
    }

    private function createInvoiceAndUpdateCharge(Payment $payment): void
    {
        $charge = $payment->charge;

        Invoice::firstOrCreate(
            ['payment_id' => $payment->id],
            [
                'invoice_no' => Invoice::generateNextInvoiceNo(),
                'user_id' => $payment->user_id,
                'unit_id' => $charge->unit_id,
                'type' => $charge->chargeType?->category === 'Rent'
                    ? InvoiceTypeEnum::RENT->value
                    : InvoiceTypeEnum::CHARGE->value,
                'amount' => $payment->amount,
                'issued_at' => now(),
                'invoice_file_path' => null,
                'remark' => $charge->chargeType?->category === 'Rent'
                    ? 'Rent invoice generated after payment verification.'
                    : 'Invoice generated after payment verification.',
            ]
        );

        $paidAmount = $charge->payments()
            ->where('status', PaymentStatusEnum::VERIFIED)
            ->sum('amount');
        $balance = max($charge->amount - $paidAmount, 0);

        $charge->update([
            'paid_amount' => $paidAmount,
            'balance_amount' => $balance,
            'status' => $balance <= 0 ? ChargeStatusEnum::PAID : ChargeStatusEnum::PARTIALLY_PAID,
        ]);
    }
}
