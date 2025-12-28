<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $home = $request->user()->isAdmin() ? '/admin/dashboard' : '/';

        return redirect()->intended($home);
    }
}
