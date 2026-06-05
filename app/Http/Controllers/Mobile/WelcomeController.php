<?php

namespace App\Http\Controllers\Mobile;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class WelcomeController extends Controller{ 

    public function index(){

        $this->params['script'] = '';

        if (Auth::guard('member')->check()) {
	        return Redirect::to('m-dashboard');
	    }


        return view('mobile.membership.welcome',$this->params);

    }



}