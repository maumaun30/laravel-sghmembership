<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request)
    {
        // Check if the route uses the "member" guard
        if ($request->is('member/*')) {
            return route('member.login'); //redirect to /m-auth
        }

        // Default redirect for normal users
        //return route('member/m-dashboard'); // or '/login'
    }
}
