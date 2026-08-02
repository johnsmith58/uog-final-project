<?php

namespace App\Imports\Lease;

use App\Enums\LeaseStatusEnum;
use App\Http\Interfaces\Services\Admin\LeaseServiceInterface;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class LeaseImport implements SkipsEmptyRows, ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    public function model(array $row)
    {
        $tenant = User::role(Role::$tenant)
            ->where('username', $row['tenant_username'])
            ->firstOrFail();
            
        $unit = Unit::query()->where('code', $row['unit_code'])->firstOrFail();

        return app(LeaseServiceInterface::class)->store([
            'user_id' => $tenant->id,
            'unit_id' => $unit->id,
            'lease_status' => strtolower($row['lease_status']),
            'start_date' => $row['start_date'],
            'end_date' => $row['end_date'],
            'montly_rent_fee' => $row['monthly_rent_fee'],
            'security_deposit_fee' => $row['security_deposit_fee'],
            'remark' => $row['remark'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            '*.tenant_username' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! User::role(Role::$tenant)->where('username', $value)->exists()) {
                        $fail('The selected tenant username is invalid.');
                    }
                },
            ],
            '*.unit_code' => ['required', 'string', Rule::exists('units', 'code')],
            '*.lease_status' => ['required', Rule::in(LeaseStatusEnum::values())],
            '*.start_date' => ['required', 'date'],
            '*.end_date' => ['required', 'date', 'after_or_equal:*.start_date'],
            '*.monthly_rent_fee' => ['required', 'integer', 'min:0'],
            '*.security_deposit_fee' => ['required', 'integer', 'min:0'],
            '*.remark' => ['nullable', 'string'],
        ];
    }
}
