<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MaintenanceRequestStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateMaintenanceRequestRequest;
use App\Models\MaintenanceRequest;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MaintenanceRequestController extends Controller
{
    public function index()
    {
        $selectedStatus = request('status');
        $perPage = (int) request('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50], true) ? $perPage : 10;
        $selectedPropertyId = request('property_id');
        $baseQuery = MaintenanceRequest::query()->with(['requestUser', 'assignedUser', 'unit.property', 'maintenanceRequestCategory'])
            ->when($selectedPropertyId, fn ($query) => $query->whereHas('unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)));
        $requests = (clone $baseQuery)
            ->when($selectedStatus, fn ($query) => $query->where('status', $selectedStatus))
            ->latest('request_date')
            ->paginate($perPage)
            ->withQueryString();

        $counts = collect(MaintenanceRequestStatusEnum::cases())
            ->mapWithKeys(fn (MaintenanceRequestStatusEnum $status) => [
                $status->value => (clone $baseQuery)->where('status', $status)->count(),
            ]);

        $staffMembers = User::query()
            ->whereHas('roles', fn ($query) => $query->whereNotIn('name', [Role::$tenant, Role::$propertyOwner]))
            ->when(auth()->user()->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager]), fn ($query) => $query->whereHas('assignedProperties', fn ($propertyQuery) => $propertyQuery->whereIn('properties.id', auth()->user()->assignedProperties()->pluck('properties.id'))))
            ->orderBy('name')
            ->get(['id', 'name', 'staff_id']);
        $properties = Property::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.maintenance-requests.index', compact('requests', 'counts', 'staffMembers', 'properties', 'selectedStatus', 'selectedPropertyId', 'perPage'));
    }

    public function update(UpdateMaintenanceRequestRequest $request, MaintenanceRequest $maintenanceRequest)
    {
        DB::transaction(function () use ($request, $maintenanceRequest): void {
            $data = $request->validated();
            $data['completed_date'] = $data['status'] === MaintenanceRequestStatusEnum::COMPLETED->value
                ? ($maintenanceRequest->completed_date ?? now())
                : null;

            $maintenanceRequest->update($data);
        });

        return redirect()->route('admin.maintenance-requests.index', request()->query())
            ->with('alert-success', __('dashboard.update_success', ['attribute' => 'Maintenance Request']));
    }
}
