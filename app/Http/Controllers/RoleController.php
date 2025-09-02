<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\Roles;
use DB;
use Illuminate\Validation\Rule;
  
class RoleController extends Controller{

    public function index(){ //Request $request

        $this->params['script'] = '<script src="assets/scripts/role.event.handlers.js?ver=1.0.0"></script>';
        return view('pages.role',$this->params);

    }

    public function show(){

        $role = Roles::select('id', 'name', 'organization', 'is_received_notif', 'role_photo')
				    ->where('is_active', true)
				    ->where('is_deleted', false)
				    ->orderBy('id', 'asc')
				    ->get();

        $response['data']  = $role;

        return $response;

    }    

    public function create(Request $request){

        $r = new Roles;

        $request->validate([
            'name' => 'required|string|unique:roles'
        ],['name.required' => 'The role field is required.']);

        $role = Role::create(['name' => $request->input('name'),]);

        $response['row_added'] = Role::select('id', 'name', 'organization', 'is_received_notif', 'role_photo')
							    ->where('is_active', true)
							    ->where('is_deleted', false)
							    ->where('id', $role->id)
							    ->orderBy('id', 'asc')
							    ->first();

        $response['stat'] = 'success';
        $response['msg'] = 'Role successfully created!';

        return $response;

    }

    public function update(Request $request){

        $r = new Roles;

        $request->validate([
            'name' => [
                'required',
                Rule::unique('roles') // make sure table name matches DB
                    ->where(fn ($query) => $query->where('name', $request->name))
                    ->ignore($request->role_id, 'id') // ignore by primary key
            ],

        ]);


        $update = [
            'name' => $request->input('name'),
        ];

        Roles::where('id', $request->role_id)->update($update);

        $response['stat']        = 'success';
        $response['msg']         = 'Role succesfully updated!';
        $response['row_updated']   = Role::select('id', 'name', 'organization', 'is_received_notif', 'role_photo')
										    ->where('is_active', true)
										    ->where('is_deleted', false)
										    ->where('id', $request->role_id)
										    ->orderBy('id', 'asc')
										    ->first();
        return $response;   

    }    

    public function destroy(Request $request){

        Roles::where('id', $request->role_id)->delete();

        $response['stat']        = 'success';
        $response['msg']         = 'Role succesfully deleted!';

        return $response;

    }

    public function permissions(Request $request){

        $id = $request->role_id;
        $data['role_id']=$id;

        $role = Role::find($id);
        $permission = Permission::get();

        $rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
            ->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
            ->all();

        return view('preview.permissions',compact('role','permission','rolePermissions'),$data);

    }

    public function store(Request $request){


        $role = Role::find($request->role_id);

        //convert string array to integer array 
        $TaxIds=array_map(function ($v) {return (int)$v;},$request->input('permission'));

        $role->syncPermissions($TaxIds);

        $response['stat']        = 'success';
        $response['msg']         = 'Role succesfully saved!';

        return $response;

    }


    
}

