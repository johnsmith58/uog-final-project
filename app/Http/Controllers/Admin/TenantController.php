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
use App\Models\Admin;
use App\Models\Department;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class TenantController extends Controller
{
    private $repository, $service;

    protected $model = User::class;
    use SessionFlashTrait;

    public function __construct(AdminRepositoryInterface $repository, AdminServiceInterface $service)
    {
        $this->repository = $repository;
        $this->service = $service;

        $this->middleware('can:create_admin')->only(['store', 'create']);
        $this->middleware('can:update_admin')->only(['edit','update']);
        $this->middleware('can:del_admin', ['only' => 'destroy']);
        $this->middleware('can:view_admin')->only(['index','show']);
    }

    public function index(ListParamRequest $request)
    {
        $lists = $this->repository->getAllByRequest($request);
        $tbHeaders = $this->getListHeaders();
        return view('admin.tenants.index', compact(['lists', 'tbHeaders']));
    }

    private function getListHeaders(): array
    {
        return [
            [
                "title" => __('default.id'),
                "is_sort" => true,
                "column" => "staff_id"
            ],
            [
                "title" => __('default.name'),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __('default.unit'),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __('default.phone_number'),
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => __('default.email'),
                "is_sort" => true,
                "column" => "email"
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
                "permission" => "activate_admin"
            ]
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

        return view('admin.tenants.create', compact([
            'roles',
            'genders',
            'positions',
            'departments',
            'employeeStatus',
            'employeeTypes'
        ]));
    }

    private function getAllRoles()
    {
        return Role::whereNotIn('name', [
            Role::$tenant, Role::$propertyOwner
        ])->get();
    }

    public function store(AdminRequest $request)
    {
        $role = $this->service->store($request->validated());

        Session::flash('alert-success', __('dashboard.create_success', ['attribute' => 'Tenants']));

        return redirect()->route("admin.tenants.show", $role->id);
    }

    public function show(string $id)
    {
        $admin = User::find($id);
        return view('admin.tenants.show', compact(['admin']));
    }

    public function edit(string $id)
    {
        $admin = User::find($id);
        $roles = $this->getAllRoles();
        $genders = GenderEnum::values();

        $positions = Position::all()->toArray();
        $departments = Department::all()->toArray();
        $employeeStatus = EmploymentStatusEnum::values();
        $employeeTypes = EmploymentTypeEnum::values();

        return view('admin.tenants.edit', compact([
            'admin',
            'roles',
            'genders',
            'positions',
            'departments',
            'employeeStatus',
            'employeeTypes'
        ]));
    }

    public function update(AdminRequest $request, string $id)
    {
        $admin = User::find($id);
        $admin = $this->service->update($admin, $request->validated());

        Session::flash('alert-success', __('dashboard.update_success', ['attribute' => 'Tenants']));

        return redirect()->route("admin.tenants.show", $admin->id);
    }

    public function destroy(string $id)
    {
        $admin = User::find($id);
        $this->service->destroy($admin);

        Session::flash('alert-success', __('dashboard.destroy_success', ['attribute' => 'Tenants']));

        return redirect()->back();
    }
}
