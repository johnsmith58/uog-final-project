<?php

namespace App\Exports\Unit;

use App\Http\Interfaces\Repositories\Admin\UnitRepositoryInterface;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class UnitExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private UnitRepositoryInterface $repository;

    public function __construct(
        private array $ids = [],
        private $url = null,
    ) {
        $this->repository = app(UnitRepositoryInterface::class);
    }

    public function query(): Builder
    {
        if (!empty($this->ids)) {
            return Unit::query()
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
            'Code',
            'Property',
            'Building',
            'Floor',
            'Unit Type',
            'Area',
            'Unit Status',
            
            'Created At',
        ];
    }

    public function map($data): array
    {
        return [
            $data->code,
            $data->property?->name,
            $data->building?->name,
            $data->floor,
            $data->unit_type->label(),
            $data->area,
            $data->unit_status->label(),

            $data->created_at?->format(config('system.datetime_format')),
        ];
    }
}