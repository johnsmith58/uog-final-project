<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UnitStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\SessionFlashTrait;
use App\Http\Requests\Admin\ListParamRequest;
use App\Http\Interfaces\Repositories\Admin\PropertyRepositoryInterface;
use App\Http\Interfaces\Services\Admin\PropertyServiceInterface;
use App\Http\Requests\Admin\PropertyRequest;
use App\Models\Property;
use App\Models\Role;
use App\Models\UnitOwner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PropertyController extends Controller
{
    private $repository, $service;
    protected $model = Property::class;
    use SessionFlashTrait;

    public function __construct(PropertyRepositoryInterface $repository, PropertyServiceInterface $service)
    {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function index(ListParamRequest $request)
    {
        $lists = $this->repository->getAllByRequest($request);
        $tbHeaders = $this->getListHeaders();
        return view('admin.properties.index', compact(['lists', 'tbHeaders']));
    }

    private function getListHeaders(): array
    {
        return [
            [
                "title" => __('default.code'),
                "is_sort" => true,
                "column" => "code"
            ],
            [
                "title" => __('default.name'),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __('default.address'),
                "is_sort" => true,
                "column" => "address"
            ],
            [
                "title" => __('default.created_at'),
                "is_sort" => true,
                "column" => "created_at"
            ],
            [
                "title" => __('default.status'),
                "is_sort" => false
            ],
            [
                "title" => __('default.activate'),
                "is_sort" => false,
                "column" => "is_active"
            ],
        ];
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(PropertyRequest $request)
    {
        $property = $this->service->store($request->validated());

        $this->createFlash();

        return redirect()->route("admin.properties.show", $property->id);
    }

    public function show(Property $property)
    {
        $property = Property::withCount([
            'buildings',
            'units',
            'units as occupied_units_count' => function ($query) {
                $query->where('unit_status', UnitStatusEnum::Occupied);
            },
            'units as available_units_count' => function ($query) {
                $query->where('unit_status', UnitStatusEnum::Available);
            },
            'units as maintenance_units_count' => function ($query) {
                $query->where('unit_status', UnitStatusEnum::Maintenance);
            },
        ])->firstOrFail($property->id);

        return view('admin.properties.show', compact(['property']));
    }

    public function edit(Property $property)
    {
        return view('admin.properties.edit', compact(['property']));
    }

    public function update(PropertyRequest $request, Property $property)
    {
        $property = $this->service->update($property, $request->validated());

        $this->updateFlash();

        return redirect()->route("admin.properties.show", $property->id);
    }

    public function destroy(Property $property)
    {
        $this->service->destroy($property);

        $this->destroyFlash();

        return redirect()->back();
    }
}
