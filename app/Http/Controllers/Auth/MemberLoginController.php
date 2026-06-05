<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberLoginController extends Controller
{



    protected $redirectTo = '/member/m-dashboard'; //m-dashboard

    protected function redirectTo()
    {
        return '/m-auth';
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        
        if (Auth::guard('member')->attempt([
            'member_username' => $credentials['username'],
            'password' => $credentials['password'], 
        ])) {
            $request->session()->regenerate();
            //return redirect()->intended('/m-dashboard');
            return redirect()->intended(route('member.m-dashboard'));
        }

        return back()->withErrors([
            'username' => 'Invalid username or password.',
        ]);
    }


    public function logout(Request $request)
    {
        Auth::guard('member')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/m-auth');
    }
}
