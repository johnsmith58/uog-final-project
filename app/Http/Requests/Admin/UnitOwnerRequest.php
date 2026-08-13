<?php

namespace App\Http\Requests\Admin;

use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitOwnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'property_id' => ['required', 'uuid', 'exists:properties,id'],
            'building_id' => ['required', 'uuid', 'exists:buildings,id'],
            'unit_id' => ['required', 'uuid', Rule::exists('units', 'id')->whereNull('deleted_at')],
            'user_id' => ['required', 'uuid', Rule::exists('users', 'id')->whereNull('deleted_at')],
            'ownership_date' => ['required', 'date'],
            'ownership_document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'remark' => ['nullable', 'string'],
        ];
    }

    public function after(): array
    {
        return [function ($validator): void {
            $userId = $this->input('user_id');

            if ($userId && ! User::role(Role::$propertyOwner)->whereKey($userId)->exists()) {
                $validator->errors()->add('user_id', 'The selected user must be a property owner.');
            }

            if ($this->unit_id && $this->building_id && $this->property_id && ! Unit::query()
                ->whereKey($this->unit_id)
                ->where('building_id', $this->building_id)
                ->where('property_id', $this->property_id)
                ->exists()) {
                $validator->errors()->add('unit_id', 'The selected unit does not belong to the selected property and building.');
            }
        }];
    }
}
