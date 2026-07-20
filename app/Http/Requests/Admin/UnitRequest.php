<?php

namespace App\Http\Requests\Admin;

use App\Enums\UnitStatusEnum;
use App\Enums\UnitTypeEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UnitRequest extends FormRequest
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
            'property_id' => ['nullable', 'string', 'exists:properties,id'],
            'building_id' => ['nullable', 'string', 'exists:buildings,id'],

            'unit_type' => ['nullable', 'string', new Enum(UnitTypeEnum::class)],
            'unit_status' => ['nullable', 'string', new Enum(UnitStatusEnum::class)],

            "code" => ["nullable"],
            "floor" => ["nullable"],
            "area" => ["nullable"],
        ];
    }
}
