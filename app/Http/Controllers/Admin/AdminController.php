<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EmploymentStatusEnum;
use App\Enums\EmploymentTypeEnum;
use App\Enums\GenderEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\SessionFlashTrait;
use App\Http\Interfaces\Repositories\Admin\AdminRepositoryInterface;
use App\Http\Interfaces\Services\Admin\AdminServiceInterface;
use App\Http\Requests\Admin\AdminRequest;
use App\Http\Requests\Admin\ListParamRequest;
use App\Models\Department;
use App\Models\Position;
use App\Models\Property;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    private $repository;

    private $service;

    protected $model = User::class;

    use SessionFlashTrait;

    public function __construct(AdminRepositoryInterface $repository, AdminServiceInterface $service)
    {
        $this->repository = $repository;
        $this->service = $service;

        $this->middleware('can:create_staff')->only(['store', 'create']);
        $this->middleware('can:update_staff')->only(['edit', 'update']);
        $this->middleware('can:delete_staff')->only('destroy');
        $this->middleware('can:view_staff')->only(['index', 'show']);
    }

    public function index(ListParamRequest $request)
    {
        $this->scopeStaffRepository();
        $lists = $this->repository->getAllByRequest($request, ['roles', 'assignedProperties']);
        $tbHeaders = $this->getListHeaders();
        $properties = Property::query()->orderBy('name')->get(['id', 'name']);
        $staff = User::query()
            ->whereDoesntHave('roles', fn ($query) => $query->whereIn('name', [Role::$tenant, Role::$propertyOwner]))
            ->when($this->isPropertyStaff(), fn ($query) => $query->whereHas('assignedProperties', fn ($propertyQuery) => $propertyQuery->whereIn('properties.id', auth()->user()->assignedProperties()->pluck('properties.id'))))
            ->with('roles')
            ->get();
        $staffStats = [
            'total' => $staff->count(),
            'active' => $staff->filter(fn (User $user) => $user->is_active && $user->employment_status === EmploymentStatusEnum::ACTIVE)->count(),
            'on_leave' => $staff->where('employment_status', EmploymentStatusEnum::ON_LEAVE)->count(),
            'inactive' => $staff->filter(fn (User $user) => ! $user->is_active || in_array($user->employment_status, [EmploymentStatusEnum::SUSPENDED, EmploymentStatusEnum::RESIGNED, EmploymentStatusEnum::TERMINATED], true))->count(),
        ];
        $roleStats = $staff->flatMap(fn (User $user) => $user->roles)->groupBy('name')->map(function ($roles) use ($staff) {
            $roleName = $roles->first()->name;
            $users = $staff->filter(fn (User $user) => $user->hasRole($roleName));

            return ['name' => $roleName, 'total' => $users->count(), 'active' => $users->filter(fn (User $user) => $user->is_active && $user->employment_status === EmploymentStatusEnum::ACTIVE)->count()];
        })->sortKeys()->values();

        return view('admin.admins.index', compact(['lists', 'tbHeaders', 'staffStats', 'roleStats', 'properties']));
    }

    private function getListHeaders(): array
    {
        return [
            [
                'title' => __('default.staff_id'),
                'is_sort' => true,
                'column' => 'staff_id',
            ],
            [
                'title' => __('default.name'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.email'),
                'is_sort' => true,
                'column' => 'email',
            ],
            [
                'title' => __('ui.assigned_properties'),
                'is_sort' => false,
            ],
            [
                'title' => __('default.role'),
                'is_sort' => false,
            ],
            [
                'title' => __('default.created_at'),
                'is_sort' => true,
                'column' => 'created_at',
            ],
            [
                'title' => __('default.status'),
                'is_sort' => false,
            ],
            [
                'title' => __('default.activate'),
                'is_sort' => false,
                'permission' => 'update_staff',
            ],
        ];
    }

    public function create()
    {
        $roles = $this->getAllRoles();
        $genders = GenderEnum::values();

        $positions = Position::all()->toArray();
        $departments = Department::all()->toArray();
        $employeeStatus = EmploymentStatusEnum::values();
        $employeeTypes = EmploymentTypeEnum::values();
        $properties = Property::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.admins.create', compact([
            'roles',
            'genders',
            'positions',
            'departments',
            'employeeStatus',
            'employeeTypes',
            'properties',
        ]));
    }

    private function getAllRoles()
    {
        return Role::whereNotIn('name', [
            Role::$tenant, Role::$propertyOwner,
        ])->when($this->isPropertyStaff(), fn ($query) => $query->whereNotIn('name', [Role::$systemAdmin, Role::$propertyManager]))->get();
    }

    public function store(AdminRequest $request)
    {
        $role = $this->service->store($request->validated());

        Session::flash('alert-success', __('dashboard.create_success', ['attribute' => 'Staff']));

        return redirect()->route('admin.admins.show', $role->id);
    }

    public function show(User $admin)
    {
        $this->authorizeStaffAccess($admin);
        $admin->load('assignedProperties');

        return view('admin.admins.show', compact(['admin']));
    }

    public function edit(User $admin)
    {
        $this->authorizeStaffAccess($admin);
        $roles = $this->getAllRoles();
        $genders = GenderEnum::values();

        $positions = Position::all()->toArray();
        $departments = Department::all()->toArray();
        $employeeStatus = EmploymentStatusEnum::values();
        $employeeTypes = EmploymentTypeEnum::values();
        $properties = Property::query()->orderBy('name')->get(['id', 'name']);
        $admin->load('assignedProperties');

        return view('admin.admins.edit', compact([
            'admin',
            'roles',
            'genders',
            'positions',
            'departments',
            'employeeStatus',
            'employeeTypes',
            'properties',
        ]));
    }

    public function update(AdminRequest $request, User $admin)
    {
        $this->authorizeStaffAccess($admin);
        $admin = $this->service->update($admin, $request->validated());

        Session::flash('alert-success', __('dashboard.update_success', ['attribute' => 'Staff']));

        return redirect()->route('admin.admins.show', $admin->id);
    }

    public function destroy(User $admin)
    {
        $this->authorizeStaffAccess($admin);
        $this->service->destroy($admin);

        Session::flash('alert-success', __('dashboard.destroy_success', ['attribute' => 'Staff']));

        return redirect()->back();
    }

    private function isPropertyStaff(): bool
    {
        return auth()->user()->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager]);
    }

    private function scopeStaffRepository(): void
    {
        if ($this->isPropertyStaff()) {
            $this->repository->query()->whereHas('assignedProperties', fn ($query) => $query->whereIn('properties.id', auth()->user()->assignedProperties()->pluck('properties.id')));
        }
    }

    private function authorizeStaffAccess(User $staff): void
    {
        if ($this->isPropertyStaff()) {
            abort_unless($staff->assignedProperties()->whereIn('properties.id', auth()->user()->assignedProperties()->pluck('properties.id'))->exists(), 404);
        }
    }
}
