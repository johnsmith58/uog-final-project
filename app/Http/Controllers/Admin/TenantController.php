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

class TenantController extends Controller
{
    private $repository;

    private $service;

    protected $model = User::class;

    use SessionFlashTrait;

    public function __construct(AdminRepositoryInterface $repository, AdminServiceInterface $service)
    {
        $this->repository = $repository;
        $this->service = $service;

        $this->middleware('can:create_tenant')->only(['store', 'create']);
        $this->middleware('can:update_tenant')->only(['edit', 'update']);
        $this->middleware('can:delete_tenant')->only('destroy');
        $this->middleware('can:view_tenant')->only(['index', 'show']);
    }

    public function index(ListParamRequest $request)
    {
        $this->scopeTenantRepository();
        $lists = $this->repository->getAllByRequest($request);
        $tbHeaders = $this->getListHeaders();
        $properties = Property::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.tenants.index', compact(['lists', 'tbHeaders', 'properties']));
    }

    private function getListHeaders(): array
    {
        return [
            [
                'title' => __('default.id'),
                'is_sort' => true,
                'column' => 'staff_id',
            ],
            [
                'title' => __('default.name'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.property'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.phone_number'),
                'is_sort' => true,
                'column' => 'name',
            ],
            [
                'title' => __('default.email'),
                'is_sort' => true,
                'column' => 'email',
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
                'permission' => 'activate_admin',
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
        $properties = Property::query()->orderBy('name')->get(['id', 'name'])->toArray();

        return view('admin.tenants.create', compact([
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
        ])->get();
    }

    public function store(AdminRequest $request)
    {
        $role = $this->service->store($request->validated());

        Session::flash('alert-success', __('dashboard.create_success', ['attribute' => 'Tenants']));

        return redirect()->route('admin.tenants.show', $role->id);
    }

    public function show(string $id)
    {
        $admin = $this->tenantQuery()->findOrFail($id);

        return view('admin.tenants.show', compact(['admin']));
    }

    public function edit(string $id)
    {
        $admin = $this->tenantQuery()->findOrFail($id);
        $roles = $this->getAllRoles();
        $genders = GenderEnum::values();

        $positions = Position::all()->toArray();
        $departments = Department::all()->toArray();
        $employeeStatus = EmploymentStatusEnum::values();
        $employeeTypes = EmploymentTypeEnum::values();
        $properties = Property::query()->orderBy('name')->get(['id', 'name'])->toArray();

        return view('admin.tenants.edit', compact([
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

    public function update(AdminRequest $request, string $id)
    {
        $admin = $this->tenantQuery()->findOrFail($id);
        $admin = $this->service->update($admin, $request->validated());

        Session::flash('alert-success', __('dashboard.update_success', ['attribute' => 'Tenants']));

        return redirect()->route('admin.tenants.show', $admin->id);
    }

    public function destroy(string $id)
    {
        $admin = $this->tenantQuery()->findOrFail($id);
        $this->service->destroy($admin);

        Session::flash('alert-success', __('dashboard.destroy_success', ['attribute' => 'Tenants']));

        return redirect()->back();
    }

    private function tenantQuery()
    {
        return User::role(Role::$tenant)
            ->when(auth()->user()->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager]), fn ($query) => $query->whereIn('assigned_property_id', auth()->user()->assignedProperties()->pluck('properties.id')));
    }

    private function scopeTenantRepository(): void
    {
        if (auth()->user()->hasAnyRole([Role::$propertyManager, Role::$assistantPropertyManager])) {
            $this->repository->query()->whereIn('assigned_property_id', auth()->user()->assignedProperties()->pluck('properties.id'));
        }
    }
}
