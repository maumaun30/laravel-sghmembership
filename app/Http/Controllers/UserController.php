<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Roles;
use App\Models\Department;
use App\Models\Model_has_role;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Http\Requests\UserRequest;
use DB;
use Hash;

class UserController extends Controller{

    public function index(){

        $this->params['script'] = '<script src="assets/scripts/user.event.handlers.js?ver=1.0.0"></script>';
        return view('pages.user',$this->params);

    }


}