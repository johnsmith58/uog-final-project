<?php

namespace App\Http\Requests\Admin;

use App\Enums\ChargeAppliesToEnum;
use App\Enums\ChargeBasisEnum;
use App\Enums\ChargeFrequencyEnum;
use App\Models\Property;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class ChargeTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return ! $this->filled('property_id') || Property::query()->whereKey($this->property_id)->exists();
    }

    public function rules(): array
    {
        return [
            'property_id' => ['required', 'uuid', 'exists:properties,id'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'frequency' => ['required', new Enum(ChargeFrequencyEnum::class)],
            'amount' => ['required', 'numeric', 'min:0'],
            'basis' => ['required', new Enum(ChargeBasisEnum::class)],
            'applies_to' => ['required', new Enum(ChargeAppliesToEnum::class)],
            'description' => ['nullable', 'string'],
        ];
    }
}
