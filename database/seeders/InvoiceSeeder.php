<?php

namespace Database\Seeders;

use App\Enums\InvoiceTypeEnum;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $payments = Payment::query()
            ->with('charge.chargeType')
            ->where('status', 'verified')
            ->whereDoesntHave('invoice')
            ->get();

        foreach ($payments as $payment) {
            $issuedAt = $payment->verified_at ?? now();

            $nextNumber = Invoice::withTrashed()
                ->whereYear('issued_at', $issuedAt->year)
                ->whereMonth('issued_at', $issuedAt->month)
                ->count() + 1;

            Invoice::create([
                'invoice_no' => sprintf(
                    'INV-%s-%06d',
                    $issuedAt->format('Ym'),
                    $nextNumber
                ),

                'payment_id' => $payment->id,
                'user_id' => $payment->user_id,
                'unit_id' => $payment->charge?->unit_id,
                'type' => $payment->charge?->chargeType?->category === 'Rent'
                    ? InvoiceTypeEnum::RENT->value
                    : InvoiceTypeEnum::CHARGE->value,
                'amount' => $payment->amount,
                'issued_at' => $issuedAt,
                'invoice_file_path' => 'invoices/'.Str::uuid().'.pdf',
                'remark' => 'Invoice generated after payment verification.',
            ]);
        }
    }
}
