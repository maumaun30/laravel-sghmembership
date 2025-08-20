<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller{ 


    public function index(){
        

        $this->params['script'] = '';
        
        return view('pages.dashboard',$this->params);

    }


}