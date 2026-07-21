<?php

namespace App\Http\Controllers\Admin;

use App\Enums\GenderEnum;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\SessionFlashTrait;
use App\Http\Interfaces\Repositories\Admin\UserRepositoryInterface;
use App\Http\Interfaces\Services\Admin\UserServiceInterface;
use App\Http\Requests\Admin\ListParamRequest;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Exception;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    private $repository, $service;

    protected $model = User::class;
    use SessionFlashTrait;

    public function __construct(UserRepositoryInterface $repository, UserServiceInterface $service)
    {
        $this->repository = $repository;
        $this->service = $service;
        $this->middleware('can:create_user')->only(['store', 'create']);
        $this->middleware('can:update_user')->only(['edit','update']);
        $this->middleware('can:del_user', ['only' => 'destroy']);
        $this->middleware('can:view_user')->only(['index','show']);

    }

    public function index(ListParamRequest $request)
    {
        $users = $this->repository->getAllByRequest($request);
        $tbHeaders = $this->getListHeaders();
        return view('admin.users.index', compact(['users', 'tbHeaders']));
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
                "title" => "Phone",
                "is_sort" => true,
                "column" => "phone_number"
            ],
            [
                "title" => "Email",
                "is_sort" => true,
                "column" => "email"
            ],
            [
                "title" => "DOB",
                "is_sort" => true,
                "column" => "dob"
            ],
            [
                "title" => "Gender",
                "is_sort" => true,
                "column" => "gender"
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
                "permission" => "activate_user"
            ]
        ];
    }

    public function create()
    {
        $genders = GenderEnum::values();
        return view('admin.users.create', compact(['genders']));
    }

    public function store(UserRequest $request)
    {
        $user = $this->service->store($request->validated());

        Session::flash('alert-success', __('dashboard.create_success', ['attribute' => 'staff']));

        return redirect()->route("admin.users.show", $user->id);
    }

    public function show(string $id)
    {
        $user = User::withTrashed()->findOrFail($id);
        return view('admin.users.show', compact(['user']));
    }

    public function edit(User $user)
    {
        $genders = GenderEnum::values();
        return view('admin.users.edit', compact(['genders', 'user']));
    }

    public function update(UserRequest $request, User $user)
    {
        $user = $this->service->update($user, $request->validated());

        Session::flash('alert-success', __('dashboard.update_success', ['attribute' => 'staff']));

        return redirect()->route("admin.users.show", $user->id);
    }

    public function destroy(User $user)
    {
        $this->service->destroy($user);

        $this->destroyFlash();

        return redirect()->back();
    }

    private function handleException(RequestException $e)
    {
        if ($e->hasResponse()) {
            throw new Exception($e->getResponse()->getBody()->getContents());
        }
        throw new Exception($e->getMessage());
    }

}
