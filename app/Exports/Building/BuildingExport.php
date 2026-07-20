<?php

namespace App\Exports\Building;

use App\Http\Interfaces\Repositories\Admin\BuildingRepositoryInterface;
use App\Models\Building;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BuildingExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private BuildingRepositoryInterface $repository;

    public function __construct(
        private array $ids = [],
        private $url = null,
    ) {
        $this->repository = app(BuildingRepositoryInterface::class);
    }

    public function query(): Builder
    {
        if (!empty($this->ids)) {
            return Building::query()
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
            'Name',
            'Property Name',
            'Total Floor',
            'Units Per Floor',
            
            'Created At',
        ];
    }

    public function map($data): array
    {
        return [
            $data->code,
            $data->name,
            $data->property?->name,
            $data->total_floor,
            $data->units_per_floor,

            $data->created_at?->format(config('system.datetime_format')),
        ];
    }
}