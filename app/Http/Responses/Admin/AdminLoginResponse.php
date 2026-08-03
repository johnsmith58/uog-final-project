<?php

namespace App\Http\Responses\Admin;

use App\Models\Role;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class AdminLoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = $request->user();

        $route = match (true) {
            $user->hasRole(Role::$propertyOwner) => 'owner.dashboard',
            $user->hasRole(Role::$tenant) => 'tenant.dashboard',
            default => 'admin.dashboard',
        };

        return redirect()->route($route);
    }
}
