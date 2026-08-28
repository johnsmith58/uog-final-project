<?php

namespace App\Http\Requests\Admin;

use App\Enums\PaymentMethodTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitOwnerPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'charge_id' => [
                'required',
                Rule::exists('charges', 'id')->where('user_id', $this->user()->id),
            ],
            'paid_at' => ['required', 'date'],
            'payment_method_type' => ['required', Rule::enum(PaymentMethodTypeEnum::class)],
            'reference_no' => ['nullable', 'string', 'max:255'],
            'evidence' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:1536'],
            'remark' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
