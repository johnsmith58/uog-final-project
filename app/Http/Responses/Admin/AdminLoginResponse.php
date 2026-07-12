<?php

namespace App\Http\Responses\Admin;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class AdminLoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        return  redirect()->intended(route('admin.dashboard'));
    }
}
