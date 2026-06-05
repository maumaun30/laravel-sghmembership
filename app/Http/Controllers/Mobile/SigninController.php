<?php

namespace App\Http\Controllers\Mobile;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class SigninController extends Controller{ 

    public function index(){

        $this->params['script'] = '';

        // Check if member is already logged in
        if (Auth::guard('member')->check()) {
            return Redirect::to('m-dashboard');
        }

        return view('mobile.membership.login',$this->params);

    }


}