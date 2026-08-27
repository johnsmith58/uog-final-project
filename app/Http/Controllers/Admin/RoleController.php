<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\SessionFlashTrait;
use App\Http\Interfaces\Repositories\Admin\RoleRepositoryInterface;
use App\Http\Interfaces\Services\Admin\RoleServiceInterface;
use App\Http\Requests\Admin\ListParamRequest;
use App\Http\Requests\Admin\RoleRequest;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class RoleController extends Controller
{
    private $repository, $service;

    protected $model = Role::class;
    use SessionFlashTrait;

    public function __construct(RoleRepositoryInterface $repository, RoleServiceInterface $service)
    {
        $this->repository = $repository;
        $this->service = $service;

        $this->middleware('can:create_role')->only(['store', 'create']);
        $this->middleware('can:update_role')->only(['edit', 'update']);
        $this->middleware('can:del_role', ['only' => 'destroy']);
        $this->middleware('can:view_role')->only(['index', 'show']);
    }

    public function index(ListParamRequest $request)
    {
        $roles = Role::query()->whereIn('name', Role::defaultRoles())->with('permissions')->withCount('users')->orderBy('name')->get();

        $permissions = Permission::query()->orderBy('name')->get();
        $permissionGroups = $permissions->groupBy(fn (Permission $permission) => str($permission->name)->afterLast('_')->replace('_', ' ')->title()->toString());

        return view('admin.roles.index', compact('roles', 'permissions', 'permissionGroups'));
    }

    private function getListHeaders(): array
    {
        return [
            [
                "title" => "Name",
                "is_sort" => true,
                "column" => "name"
            ],
            [
                "title" => "Created at",
                "is_sort" => true,
                "column" => "created_at"
            ]
        ];
    }

    public function create()
    {
        $groupedPermissions = $this->getGroupByPermission(null);
        return view('admin.roles.create', compact('groupedPermissions'));
    }

    private function getGroupByPermission(?Role $role)
    {
        if(!$role){
            $permissions = Permission::all();
        }else{
            $permissions = $role->permissions;
        }

        return $permissions->mapToGroups(function ($item) {
            $parts = explode('_', $item->name);
            $type = implode('_', array_slice($parts, 1));
            return [$type => $item->name];
        });
    }

    public function store(RoleRequest $request)
    {
        $role = $this->service->store($request->validated());

        $this->createFlash();

        // return redirect()->route("admin.roles.show", $role->id);

        return redirect()->back();
    }

    public function show(Role $role)
    {
        $groupedPermissions = $this->getGroupByPermission($role);
        return view('admin.roles.show', compact(['role','groupedPermissions']));
    }

    public function edit(Role $role)
    {
        $groupedPermissions = $this->getGroupByPermission(null);
        return view('admin.roles.edit', compact(['groupedPermissions', 'role']));
    }

    public function update(RoleRequest $request, Role $role)
    {
        $role = $this->service->update($role, $request->validated());

        $this->updateFlash();

        // return redirect()->route("admin.roles.show", $role->id);

        return redirect()->back();
    }

    public function togglePermission(Request $request, Role $role, Permission $permission)
    {
        $request->validate(['granted' => ['required', 'boolean']]);

        if ($request->boolean('granted')) {
            $role->givePermissionTo($permission);
        } else {
            $role->revokePermissionTo($permission);
        }

        return response()->json(['message' => 'Role permission updated.']);
    }

    public function destroy(Role $role)
    {
        $this->service->destroy($role);

        $this->destroyFlash();

        return redirect()->back();
    }
}
