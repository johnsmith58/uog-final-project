<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UnitStatusEnum;
use App\Enums\UnitTypeEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\SessionFlashTrait;
use App\Http\Interfaces\Repositories\Admin\UnitRepositoryInterface;
use App\Http\Interfaces\Services\Admin\UnitServiceInterface;
use App\Http\Requests\Admin\UnitListRequest;
use App\Http\Requests\Admin\UnitOwnerRequest;
use App\Http\Requests\Admin\UnitRequest;
use App\Http\Services\Admin\UnitOwnershipService;
use App\Models\Building;
use App\Models\Property;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;

class UnitController extends Controller
{
    private $repository;

    private $service;

    protected $model = Unit::class;

    use SessionFlashTrait;

    public function __construct(
        UnitRepositoryInterface $repository,
        UnitServiceInterface $service,
        private readonly UnitOwnershipService $unitOwnershipService
    ) {
        $this->repository = $repository;
        $this->service = $service;
    }

    public function index(UnitListRequest $request)
    {
        $lists = $this->repository->getAllByRequest($request, ['property', 'building', 'unitOwners.propertyOwner']);
        $tbHeaders = $this->getListHeaders();
        $properties = Property::query()->orderBy('name')->get(['id', 'name']);
        $buildings = Building::query()
            ->when($request->filled('property_id'), fn ($query) => $query->where('property_id', $request->property_id))
            ->with('property:id,name')
            ->orderBy('name')
            ->get(['id', 'property_id', 'name', 'code']);
        $unitTypes = UnitTypeEnum::cases();
        $unitStatuses = UnitStatusEnum::cases();

        $units = Unit::whereDoesntHave('unitOwners')->get()->toArray();
        $propertyOwners = User::role(Role::$propertyOwner)
            ->when(auth()->user()->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager]), fn ($query) => $query->forProperties(auth()->user()->assignedProperties()->pluck('properties.id')))
            ->orderBy('name')
            ->get(['id', 'name', 'staff_id'])
            ->map(fn (User $user) => [
                'id' => $user->id,
                'name' => $user->name.' ('.$user->staff_id.')',
            ])
            ->all();

        return view('admin.units.index', compact([
            'lists',
            'tbHeaders',
            'units',
            'propertyOwners', 'properties', 'buildings', 'unitTypes', 'unitStatuses',
        ]));
    }

    private function getListHeaders(): array
    {
        return [
            [
                'title' => __('default.code'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.property'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.building'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.floor'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.unit_type'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.area'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.unit_status'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.property_owner'),
                'is_sort' => false,
                'column' => 'landlord',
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
        $properties = Property::query()->orderBy('name')->get()->toArray();
        $buildings = Building::query()->orderBy('name')->get()->toArray();
        $unitTypes = UnitTypeEnum::values();
        $unitStatus = UnitStatusEnum::values();

        return view('admin.units.create', compact([
            'properties',
            'buildings',
            'unitTypes',
            'unitStatus',
        ]));
    }

    public function store(UnitRequest $request)
    {
        $unit = $this->service->store($request->validated());

        $this->createFlash();

        return redirect()->route('admin.units.show', $unit->id);
    }

    public function storeOwner(UnitOwnerRequest $request)
    {
        $this->unitOwnershipService->store($request->validated(), $request->file('ownership_document'));

        if (! $request->expectsJson()) {
            return redirect()->route('admin.room-owners.index')->with('alert-success', __('dashboard.create_success', ['attribute' => 'Room Owner']));
        }

        return response()->json([
            'status' => true,
            'message' => __('dashboard.create_success', ['attribute' => 'Room Owner']),
        ]);
    }

    public function roomOwners()
    {
        $properties = Property::query()->orderBy('name')->get(['id', 'name']);
        $buildings = Building::query()->orderBy('name')->get(['id', 'property_id', 'name', 'code']);
        $units = Unit::query()->withCount('unitOwners')->orderBy('code')->get(['id', 'property_id', 'building_id', 'code']);
        $propertyOwners = User::role(Role::$propertyOwner)->when(auth()->user()->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager]), fn ($query) => $query->forProperties(auth()->user()->assignedProperties()->pluck('properties.id')))->orderBy('name')->get(['id', 'name', 'staff_id'])->map(fn (User $user) => ['id' => $user->id, 'name' => $user->name.' ('.$user->staff_id.')'])->all();
        $registeredOwners = User::role(Role::$propertyOwner)->whereHas('unitOwners')->with(['unitOwners.property', 'unitOwners.building', 'unitOwners.unit'])->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.room-owners.index', compact('properties', 'buildings', 'units', 'propertyOwners', 'registeredOwners'));
    }

    public function show(Unit $unit)
    {
        $unit->load(['property', 'building', 'unitOwners.propertyOwner']);

        return view('admin.units.show', compact(['unit']));
    }

    public function edit(Unit $unit)
    {
        $properties = Property::query()->orderBy('name')->get()->toArray();
        $buildings = Building::query()->orderBy('name')->get()->toArray();
        $unitTypes = UnitTypeEnum::values();
        $unitStatus = UnitStatusEnum::values();

        return view('admin.units.edit', compact([
            'properties',
            'buildings',
            'unitTypes',
            'unitStatus',
            'unit',
        ]));
    }

    public function update(UnitRequest $request, Unit $unit)
    {
        $unit = $this->service->update($unit, $request->validated());

        $this->updateFlash();

        return redirect()->route('admin.units.show', $unit->id);
    }

    public function destroy(Unit $unit)
    {
        $this->service->destroy($unit);

        $this->destroyFlash();

        return redirect()->back();
    }
}
