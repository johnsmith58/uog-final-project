<?php

namespace App\Http\Controllers\Admin;

use App\Enums\GenderEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserProfileRequest;
use App\Http\Interfaces\Services\Admin\AdminServiceInterface;
use Illuminate\Support\Facades\Session;

class UserProfileController extends Controller
{

    private AdminServiceInterface $service;

    public function __construct(AdminServiceInterface $service)
    {
        $this->service = $service;
    }

    public function loginUser(string $authId)
    {
        $data = auth()->user();
        return view('admin.user-profile.show', compact(['data']));
    }

    public function editLoginUser(string $authId)
    {
        $data = auth()->user();

        return view('admin.user-profile.edit', [
            'data' => $data,
            'genders' => GenderEnum::values(),
        ]);
    }

    public function updateLoginUser(UserProfileRequest $request, string $authId)
    {
        $admin = $request->user();
        $admin = $this->service->updateLoginUser($admin, $request->validated());

        if (! $admin) {
            return back()->withInput()->with(['com-errors' => "Your old password doesn't match"]);
        }

        Session::flash('alert-success', __('dashboard.update_success', ['attribute' => 'Profile File']));

        return redirect()->route('admin.auth.user', $admin->id);
    }
}
