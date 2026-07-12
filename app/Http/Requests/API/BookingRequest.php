<?php

namespace App\Http\Requests\API;

use App\Enums\BookingStatusEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_id' => [
                'required',
                'exists:services,id',
                Rule::exists('services', 'id')->where(function ($query) {
                    $query->where('status', 'active');
                }),
            ],
            'practitioner_id' => [
                'required',
                'exists:practitioners,id',
                Rule::exists('practitioners', 'id')->where(function ($query) {
                    $query->where('status', 'active');
                }),
            ],
            'consultation_method_id' => [
                'required',
                'exists:consultation_methods,id',
                Rule::exists('consultation_methods', 'id')->where(function ($query) {
                    $query->where('status', 'active');
                })
            ],
            'appt_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            // 'status' => ['nullable', Rule::enum(BookingStatusEnum::class)]
        ];
    }
}
