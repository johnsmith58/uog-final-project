<?php

namespace App\Exports\Lease;

use App\Http\Interfaces\Repositories\Admin\LeaseRepositoryInterface;
use App\Models\Lease;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LeaseExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    use Exportable;

    public function __construct(
        private readonly array $ids = [],
        private readonly mixed $url = null,
    ) {}

    public function query(): Builder
    {
        if ($this->ids !== []) {
            return Lease::query()
                ->with(['tenant', 'unit'])
                ->whereIn('id', $this->ids)
                ->orderByDesc('created_at');
        }

        return app(LeaseRepositoryInterface::class)
            ->getAllByRequest($this->url, ['tenant', 'unit']);
    }

    public function headings(): array
    {
        return [
            'Tenant ID',
            'Tenant Name',
            'Unit Code',
            'Lease Status',
            'Start Date',
            'End Date',
            'Monthly Rent Fee',
            'Security Deposit Fee',
            'Remark',
            'Created At',
        ];
    }

    public function map($lease): array
    {
        return [
            $lease->tenant?->staff_id,
            $lease->tenant?->name,
            $lease->unit?->code,
            $lease->lease_status?->label(),
            $lease->start_date?->format(config('system.date_format')),
            $lease->end_date?->format(config('system.date_format')),
            $lease->montly_rent_fee,
            $lease->security_deposit_fee,
            $lease->remark,
            $lease->created_at?->format(config('system.datetime_format')),
        ];
    }
}
