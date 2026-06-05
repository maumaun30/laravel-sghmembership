<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        /************************************* LOGS *****************************************************/
        $syslogs = new \App\Models\Logs;
        $user_id = auth()->id();


        $user = \App\Models\User::find($user_id);
        $user_flname = $user->user_fname . ' ' . $user->user_lname;

        $content = 'Logged-In <br> IP Address : ' . $request->getClientIp()
            . '<br> Browser : ' . $request->header('User-Agent');

        $syslogs->user_id = $user_id;
        $syslogs->date_created = now();
        $syslogs->logs = $user_flname . " logged-in";
        $syslogs->content_logs = $content;

        $syslogs->save();
        /**************************************** LOGS **************************************************/


        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
