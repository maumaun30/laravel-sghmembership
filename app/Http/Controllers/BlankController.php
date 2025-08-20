<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\Validation\Rule;

class BlankController extends Controller{ 

    public function index(){

        $this->params['script'] = '';

       return view('admin.blank',$this->params);

    }



}