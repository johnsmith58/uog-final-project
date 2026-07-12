<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\SessionFlashTrait;
use App\Http\Interfaces\Repositories\Admin\AdminRepositoryInterface;
use App\Http\Interfaces\Services\Admin\AdminServiceInterface;
use App\Http\Requests\Admin\AdminRequest;
use App\Http\Requests\Admin\ListParamRequest;
use App\Models\Admin;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    private $repository, $service;

    protected $model = Admin::class;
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
        return view('admin.admins.index', compact(['lists', 'tbHeaders']));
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
                "title" => "Email",
                "is_sort" => true,
                "column" => "email"
            ],
            [
                "title" => "Role",
                "is_sort" => false
            ],
            [
                "title" => "Created at",
                "is_sort" => true,
                "column" => "created_at"
            ],
            [
                "title" => "Status",
                "is_sort" => false
            ],
            [
                "title" => "Activate",
                "is_sort" => false,
                "permission" => "activate_admin"
            ]
        ];
    }

    public function create()
    {
        $roles = $this->getAllRoles();

        return view('admin.admins.create', compact('roles'));
    }

    private function getAllRoles()
    {
        return Role::all();
    }

    public function store(AdminRequest $request)
    {
        $role = $this->service->store($request->validated());

        $this->createFlash();

        return redirect()->route("admin.admins.show", $role->id);
    }

    public function show(Admin $admin)
    {
        return view('admin.admins.show', compact(['admin']));
    }

    public function edit(Admin $admin)
    {
        $roles = $this->getAllRoles();
        return view('admin.admins.edit', compact(['roles', 'admin']));
    }

    public function update(AdminRequest $request, Admin $admin)
    {
        $admin = $this->service->update($admin, $request->validated());

        $this->updateFlash();

        return redirect()->route("admin.admins.show", $admin->id);
    }

    public function destroy(Admin $admin)
    {
        $this->service->destroy($admin);

        $this->destroyFlash();

        return redirect()->back();
    }
}
