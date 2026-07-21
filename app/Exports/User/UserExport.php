<?php

namespace App\Exports\User;

use App\Http\Interfaces\Repositories\Admin\AdminRepositoryInterface;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UserExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private AdminRepositoryInterface $repository;

    public function __construct(
        private array $ids = [],
        private $url = null,
    ) {
        $this->repository = app(AdminRepositoryInterface::class);
    }

    public function query(): Builder
    {
        if (!empty($this->ids)) {
            return User::query()
                ->when(
                    !empty($this->ids),
                    fn(Builder $query) => $query->whereIn('id', $this->ids)
                )
                ->orderByDesc('created_at');
        }
        return $this->repository->getAllByRequest($this->url);
    }

    public function headings(): array
    {
        return [
            'Staff ID',
            'Name',
            'Role',
            'Date of Birth',
            'Gender',
            'Identification Number',

            'Phone Number',
            'Email',
            'Emergency Contact Name',
            'Emergency Contact Phone',
            'Residential Address',

            'Position',
            'Department',
            'Employment Type',
            'Employment Status',
            'Joined Date',
            'End Date',

            'Username',
            'Account Status',
            
            'Created At',
        ];
    }

    public function map($user): array
    {
        return [
            $user->staff_id,
            $user->name,
            $user->roles->pluck('name')->implode(', '),
            $user->dob?->format(config('system.date_format')),
            $user->gender?->label(),
            $user->identification_number,
            $user->phone_number,
            $user->email,
            $user->emergency_contact_name,
            $user->emergency_contact_phone,
            $user->residential_address,
            $user->position?->name,
            $user->department?->name,
            $user->employment_status?->label(),
            $user->employment_type?->label(),
            $user->joined_date?->format(config('system.date_format')),
            $user->end_date?->format(config('system.date_format')),
            $user->username,
            $user->is_active ? 'Active' : 'Inactive',
            $user->created_at?->format(config('system.datetime_format')),
        ];
    }
}