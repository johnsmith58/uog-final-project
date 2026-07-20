<?php

namespace App\Exports\Property;

use App\Http\Interfaces\Repositories\Admin\PropertyRepositoryInterface;
use App\Models\Property;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PropertyExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private PropertyRepositoryInterface $repository;

    public function __construct(
        private array $ids = [],
        private $url = null,
    ) {
        $this->repository = app(PropertyRepositoryInterface::class);
    }

    public function query(): Builder
    {
        if (!empty($this->ids)) {
            return Property::query()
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
            'Address',
            'Status',
            
            'Created At',
        ];
    }

    public function map($data): array
    {
        return [
            $data->code,
            $data->name,
            $data->address,
            $data->is_active ? 'Active' : 'Inactive',
            $data->created_at?->format(config('system.datetime_format')),
        ];
    }
}