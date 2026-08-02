<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MaintenanceRequestStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateMaintenanceRequestRequest;
use App\Models\MaintenanceRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class MaintenanceRequestController extends Controller
{
    public function index()
    {
        $selectedStatus = request('status');
        $perPage = (int) request('per_page', 12);
        $perPage = in_array($perPage, [12, 24, 48], true) ? $perPage : 12;
        $baseQuery = MaintenanceRequest::query()->with(['requestUser', 'assignedUser', 'unit', 'maintenanceRequestCategory']);
        $requests = (clone $baseQuery)
            ->when($selectedStatus, fn ($query) => $query->where('status', $selectedStatus))
            ->latest('request_date')
            ->paginate($perPage)
            ->withQueryString();

        $counts = collect(MaintenanceRequestStatusEnum::cases())
            ->mapWithKeys(fn (MaintenanceRequestStatusEnum $status) => [
                $status->value => MaintenanceRequest::query()->where('status', $status)->count(),
            ]);

        $staffMembers = User::query()
            ->whereHas('roles', fn ($query) => $query->whereNotIn('name', [Role::$tenant, Role::$propertyOwner]))
            ->orderBy('name')
            ->get(['id', 'name', 'staff_id']);

        return view('admin.maintenance-requests.index', compact('requests', 'counts', 'staffMembers', 'selectedStatus', 'perPage'));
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
