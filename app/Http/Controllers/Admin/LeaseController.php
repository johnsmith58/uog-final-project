<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LeaseStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\SessionFlashTrait;
use App\Http\Interfaces\Repositories\Admin\LeaseRepositoryInterface;
use App\Http\Interfaces\Services\Admin\LeaseServiceInterface;
use App\Http\Requests\Admin\LeaseRequest;
use App\Http\Requests\Admin\ListParamRequest;
use App\Models\Building;
use App\Models\Lease;
use App\Models\Property;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;

class LeaseController extends Controller
{
    use SessionFlashTrait;

    protected $model = Lease::class;

    public function __construct(
        private readonly LeaseRepositoryInterface $repository,
        private readonly LeaseServiceInterface $service,
    ) {}

    public function index(ListParamRequest $request)
    {
        $lists = $this->repository->getAllByRequest($request, [
            'tenant',
            'unit.property',
            'unit.unitOwners.propertyOwner',
        ]);
        $tbHeaders = $this->getListHeaders();
        $tenants = $this->tenants();
        $landlords = User::role(Role::$propertyOwner)
            ->whereHas('unitOwners', fn ($query) => $query
                ->when($request->filled('property_id'), fn ($ownerQuery) => $ownerQuery->where('property_id', $request->property_id)))
            ->when(auth()->user()->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager]), fn ($query) => $query->forProperties(auth()->user()->assignedProperties()->pluck('properties.id')))
            ->orderBy('name')
            ->get(['id', 'name', 'staff_id']);
        $units = Unit::query()->orderBy('code')->get()->toArray();
        $properties = Property::query()->orderBy('name')->get(['id', 'name']);
        $leaseStatuses = LeaseStatusEnum::values();

        return view('admin.leases.index', compact('lists', 'tbHeaders', 'tenants', 'landlords', 'units', 'properties', 'leaseStatuses'));
    }

    public function create()
    {
        $tenants = $this->tenants();
        $units = Unit::query()->orderBy('code')->get()->toArray();
        $buildings = Building::query()->orderBy('name')->get(['id', 'property_id', 'name', 'code'])->toArray();
        $properties = Property::query()->orderBy('name')->get(['id', 'name'])->toArray();
        $leaseStatuses = LeaseStatusEnum::values();

        return view('admin.leases.create', compact('tenants', 'units', 'buildings', 'properties', 'leaseStatuses'));
    }

    public function store(LeaseRequest $request)
    {
        $lease = $this->service->store($request->validated());
        $this->createFlash();

        return redirect()->route('admin.leases.show', $lease);
    }

    public function show(Lease $lease)
    {
        $lease->load(['tenant', 'unit.property', 'unit.building', 'unit.unitOwners.propertyOwner']);

        return view('admin.leases.show', compact('lease'));
    }

    public function edit(Lease $lease)
    {
        $tenants = $this->tenants();
        $units = Unit::query()->orderBy('code')->get()->toArray();
        $buildings = Building::query()->orderBy('name')->get(['id', 'property_id', 'name', 'code'])->toArray();
        $properties = Property::query()->orderBy('name')->get(['id', 'name'])->toArray();
        $leaseStatuses = LeaseStatusEnum::values();

        return view('admin.leases.edit', compact('lease', 'tenants', 'units', 'buildings', 'properties', 'leaseStatuses'));
    }

    public function update(LeaseRequest $request, Lease $lease)
    {
        $lease = $this->service->update($lease, $request->validated());
        $this->updateFlash();

        return redirect()->route('admin.leases.show', $lease);
    }

    public function destroy(Lease $lease)
    {
        $this->service->destroy($lease);
        $this->destroyFlash();

        return redirect()->route('admin.leases.index');
    }

    private function tenants(): array
    {
        return User::role(Role::$tenant)
            ->when(auth()->user()->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager]), fn ($query) => $query->forProperties(auth()->user()->assignedProperties()->pluck('properties.id')))
            ->orderBy('name')
            ->get(['id', 'name', 'staff_id'])
            ->map(fn (User $tenant) => ['id' => $tenant->id, 'name' => $tenant->name.' ('.$tenant->staff_id.')'])
            ->all();
    }

    private function getListHeaders(): array
    {
        return [
            ['title' => __('default.tenant'), 'is_sort' => true, 'column' => 'tenant.name'],
            ['title' => __('default.property'), 'is_sort' => true, 'column' => 'unit.property.name'],
            ['title' => __('default.unit'), 'is_sort' => true, 'column' => 'unit.code'],
            ['title' => __('default.property_owner'), 'is_sort' => false, 'column' => 'landlord'],
            ['title' => __('default.lease_status'), 'is_sort' => true, 'column' => 'lease_status'],
            ['title' => __('default.start_date'), 'is_sort' => true, 'column' => 'start_date'],
            ['title' => __('default.end_date'), 'is_sort' => true, 'column' => 'end_date'],
            ['title' => __('default.monthly_rent_fee'), 'is_sort' => true, 'column' => 'montly_rent_fee'],
            ['title' => __('default.created_at'), 'is_sort' => true, 'column' => 'created_at'],
        ];
    }
}
