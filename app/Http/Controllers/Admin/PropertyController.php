<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LeaseStatusEnum;
use App\Enums\MaintenanceRequestStatusEnum;
use App\Enums\UnitStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\SessionFlashTrait;
use App\Http\Interfaces\Repositories\Admin\PropertyRepositoryInterface;
use App\Http\Interfaces\Services\Admin\PropertyServiceInterface;
use App\Http\Requests\Admin\ListParamRequest;
use App\Http\Requests\Admin\PropertyRequest;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;

class PropertyController extends Controller
{
    private $repository;

    private $service;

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
                'title' => __('default.code'),
                'is_sort' => true,
                'column' => 'code',
            ],
            [
                'title' => __('default.name'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.address'),
                'is_sort' => true,
                'column' => 'address',
            ],
            [
                'title' => __('default.created_at'),
                'is_sort' => true,
                'column' => 'created_at',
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

        return redirect()->route('admin.properties.show', $property->id);
    }

    public function show(Property $property)
    {
        $property->loadCount([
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
        ]);

        $buildings = $property->buildings()
            ->withCount([
                'units',
                'units as occupied_units_count' => fn ($query) => $query->where('unit_status', UnitStatusEnum::Occupied),
                'units as maintenance_units_count' => fn ($query) => $query->where('unit_status', UnitStatusEnum::Maintenance),
            ])
            ->orderBy('name')
            ->get();

        $units = $property->units()
            ->with(['building', 'unitOwners.propertyOwner', 'activeLeases.tenant'])
            ->orderBy('building_id')
            ->orderBy('floor')
            ->orderBy('code')
            ->get();

        $landlords = User::role(Role::$propertyOwner)
            ->whereHas('unitOwners', fn ($query) => $query->where('property_id', $property->id))
            ->with(['unitOwners' => fn ($query) => $query
                ->where('property_id', $property->id)
                ->with('unit')])
            ->orderBy('name')
            ->get();

        $leases = Lease::query()
            ->where('lease_status', LeaseStatusEnum::ACTIVE)
            ->whereHas('unit', fn ($query) => $query->where('property_id', $property->id))
            ->with(['tenant', 'unit.building', 'unit.unitOwners.propertyOwner'])
            ->orderByDesc('start_date')
            ->get();

        $maintenanceRequests = MaintenanceRequest::query()
            ->whereHas('unit', fn ($query) => $query->where('property_id', $property->id))
            ->with(['unit.building', 'requestUser', 'assignedUser', 'maintenanceRequestCategory'])
            ->latest('request_date')
            ->get();

        $maintenanceCounts = collect(MaintenanceRequestStatusEnum::cases())
            ->mapWithKeys(fn (MaintenanceRequestStatusEnum $status) => [
                $status->value => $maintenanceRequests->where('status', $status)->count(),
            ]);

        return view('admin.properties.show', compact(
            'property',
            'buildings',
            'units',
            'landlords',
            'leases',
            'maintenanceRequests',
            'maintenanceCounts',
        ));
    }

    public function edit(Property $property)
    {
        return view('admin.properties.edit', compact(['property']));
    }

    public function update(PropertyRequest $request, Property $property)
    {
        $property = $this->service->update($property, $request->validated());

        $this->updateFlash();

        return redirect()->route('admin.properties.show', $property->id);
    }

    public function destroy(Property $property)
    {
        $this->service->destroy($property);

        $this->destroyFlash();

        return redirect()->back();
    }
}
