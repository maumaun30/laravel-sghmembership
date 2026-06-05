<?php

namespace App\Http\Controllers\Mobile;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use App\Models\Promos;
use App\Models\Country;

class SignupController extends Controller{ 

    public function index(){

        $this->params['script'] = '<script src="assets/scripts/mobileregistration.event.handlers.js?ver=1.0.3"></script>';

        $this->params['cards'] = Promos::active()
                                        ->with('duration:id,duration')
                                        ->where('is_status', true) //active
                                        ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id']);

        $this->params['countries'] = Country::orderBy('name', 'asc')
                                        ->select('id', 'name', 'iso2')
                                        ->get();
                                        

        return view('mobile.membership.signup',$this->params);

    }


}