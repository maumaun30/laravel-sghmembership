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
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserController extends Controller{

    public function index(){

        $this->params['roles'] = Role::orderBy('name', 'asc')
                                ->select('id', 'name')
                                ->get();

        $this->params['departments'] = Department::select('id', 'department_name')
									    ->where('is_active', true)
									    ->where('is_deleted', false)
									    ->orderBy('id', 'asc')
									    ->get();

        $this->params['script'] = '<script src="assets/scripts/user.event.handlers.js?ver=1.0.0"></script>';
        return view('pages.user',$this->params);

    }

    public function show(){

        $response['data'] = User::select(
					        'users.id',
					        'users.role_id',
					        'users.user_fname',
					        'users.user_lname',
					        'users.user_email',
					        'users.user_name',
					        'users.password',
					        'users.department_id',
					        'users.position_id',
					        'users.user_photo',
					        'departments.department_name',
					        'positions.position_name',
					        'roles.name as role_name',
					        'roles.organization'
					    )
					    ->leftJoin('departments', 'users.department_id', '=', 'departments.id')
					    ->leftJoin('positions', 'users.position_id', '=', 'positions.id')
					    ->join('roles', 'users.role_id', '=', 'roles.id')
					    ->where('users.is_active', true)
					    ->where('users.is_deleted', false)
					    ->orderBy('users.id', 'asc')
					    ->get();

        return $response;

    }    


    public function create(Request $request, User $user){

        $request->validate([
            'roles' => 'required|integer',
            'user_fname' => 'required|string',
            'user_lname' => 'required|string',
            'department_id' => 'required|integer',
        ],
        [
            'roles.required' => 'The role field is required.',
            'user_fname.required' => 'The first name field is required.',
            'user_lname.required' => 'The last name is required.',
            'department_id.required' => 'The department field is required.',
        ]);

        $user->user_fname = $request->user_fname;
        $user->user_lname = $request->user_lname;
        $user->user_email = $request->user_email;
        $user->department_id = $request->department_id;
        $user->position_id = $request->position_id;
        $user->role_id = $request->roles;
        $user->user_photo = $request->user_photo;
        $user->user_name = strtolower($request->user_fname).strtolower($request->user_lname);
        $user->user_pword = 'bw12345';        
        $user->password = bcrypt('bw12345');

        $user->save();

        $user->assignRole(intval($request->input('roles')));

        $response['row_added'] = User::select(
									        'users.id',
									        'users.role_id',
									        'users.user_fname',
									        'users.user_lname',
									        'users.user_email',
									        'users.user_name',
									        'users.password',
									        'users.department_id',
									        'users.position_id',
									        'users.user_photo',
									        'departments.department_name',
									        'positions.position_name',
									        'roles.name as role_name',
									        'roles.organization'
									    )
									    ->leftJoin('departments', 'users.department_id', '=', 'departments.id')
									    ->leftJoin('positions', 'users.position_id', '=', 'positions.id')
									    ->join('roles', 'users.role_id', '=', 'roles.id')
									    ->where('users.is_active', true)
									    ->where('users.is_deleted', false)
									    ->where('users.id', $user->id)
									    ->orderBy('users.id', 'asc')
                                        ->first();

        $response['stat'] = 'success';
        $response['msg'] = 'The user was successfully created.';

        return $response;

    }

    public function update(Request $request, User $user){

        $request->validate([
            'user_name' => [
                'required',
                Rule::unique('users') 
                    ->where(fn ($query) => $query->where('user_name', $request->user_name))
                    ->ignore($request->user_id, 'id') 
            ],
            'roles' => 'required|integer',
            'user_fname' => 'required|string',
            'user_lname' => 'required|string',
            'department_id' => 'required|integer',

        ],
        [
            'user_name.required' => 'The username field is required.',
            'roles.required' => 'The role field is required.',
            'user_fname.required' => 'The first name field is required.',
            'user_lname.required' => 'The last name is required.',
            'department_id.required' => 'The department field is required.',
        ]);

        $id = $request->user_id;

        if($request->password == $request->c_password){

            if($request->password == ''){

                $update = [
                    'user_fname' => $request->user_fname,
                    'user_lname' => $request->user_lname,
                    'user_email' => $request->user_email,
                    'user_photo' => $request->user_photo,
                    'department_id' => $request->department_id,
                    'position_id' => $request->position_id,
                    'role_id' => $request->roles,
                    'user_name' => $request->user_name,

                ]; 

            }else{

                $update = [
                    'user_fname' => $request->user_fname,
                    'user_lname' => $request->user_lname,
                    'user_email' => $request->user_email,
                    'user_photo' => $request->user_photo,
                    'department_id' => $request->department_id,
                    'position_id' => $request->position_id,
                    'role_id' => $request->roles,
                    'user_name' => $request->user_name,
                    'user_pword' => $request->password,
                    'password' => bcrypt($request->password),
                ];                
            }  

        }else{

            $response['stat']        = 'error';
            $response['msg']         = 'Password does not matched';

            return $response;  
            return false;          
        }


        $user::where('id', $request->user_id)->update($update);

        
        DB::table('model_has_roles')->where('model_id',$request->user_id)->delete();


        $modelhasroles = new Model_has_role;
        $modelhasroles->role_id = $request->roles;        
        $modelhasroles->model_type = 'App\Models\User';
        $modelhasroles->model_id = $request->user_id;
        $modelhasroles->save();

        $response['stat']        = 'success';
        $response['msg']         = 'The user was successfully updated.';
        $response['row_updated']   = User::select(
									        'users.id',
									        'users.role_id',
									        'users.user_fname',
									        'users.user_lname',
									        'users.user_email',
									        'users.user_name',
									        'users.password',
									        'users.department_id',
									        'users.position_id',
									        'users.user_photo',
									        'departments.department_name',
									        'positions.position_name',
									        'roles.name as role_name',
									        'roles.organization'
									    )
									    ->leftJoin('departments', 'users.department_id', '=', 'departments.id')
									    ->leftJoin('positions', 'users.position_id', '=', 'positions.id')
									    ->join('roles', 'users.role_id', '=', 'roles.id')
									    ->where('users.is_active', true)
									    ->where('users.is_deleted', false)
									    ->where('users.id', $request->user_id)
									    ->orderBy('users.id', 'asc')
                                        ->first();

        return $response;

    } 


    public function get(Request $request){

        $user = User::find($request->user_id);

        $roles = Role::pluck('name','name')->all();

        $response['userRoleId'] = $user->roles->pluck('id')->all();
        $response['userRoleName'] = $user->roles->pluck('name')->all();

        return $response;

    }

    public function destroy(Request $request, User $user){

        $update = [
            'is_deleted' => true 
        ];

        $user::where('id', $request->user_id)->update($update);

        $response['stat']        = 'success';
        $response['msg']         = 'The user was successfully deleted!';

        return $response;

    }



}