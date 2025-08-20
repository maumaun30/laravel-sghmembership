<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Roles;
use DB;
  
class RoleController extends Controller{


    public function index(){ //Request $request

        $this->params['script'] = '<script src="assets/scripts/role.event.handlers.js?ver=1.0.0"></script>';
        return view('pages.role',$this->params);

    }


    
}

