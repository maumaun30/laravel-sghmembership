<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UsersController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search  = $request->query('search');
        $perPage = (int) $request->query('per_page', 20);

        $query = User::where('is_deleted', false)
            ->with(['roles:id,name'])
            ->select('id', 'user_fname', 'user_lname', 'user_email', 'user_name', 'is_active', 'created_at');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('user_fname', 'like', "%{$search}%")
                  ->orWhere('user_lname', 'like', "%{$search}%")
                  ->orWhere('user_email', 'like', "%{$search}%")
                  ->orWhere('user_name',  'like', "%{$search}%");
            });
        }

        return response()->json($query->orderBy('user_fname')->paginate($perPage));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,user_email',
            'username'   => 'required|string|unique:users,user_name',
            'password'   => 'required|string|min:8',
            'role'       => 'required|string|exists:roles,name',
        ]);

        $user = User::create([
            'user_fname' => $request->first_name,
            'user_lname' => $request->last_name,
            'user_email' => $request->email,
            'user_name'  => $request->username,
            'password'   => Hash::make($request->password),
            'role_id'    => 0,
            'is_active'  => true,
        ]);

        $user->assignRole($request->role);

        return response()->json(['message' => 'User created.', 'data' => $user->load('roles')], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $user = User::findOrFail($id);

        $request->validate([
            'first_name' => 'sometimes|string|max:100',
            'last_name'  => 'sometimes|string|max:100',
            'email'      => "sometimes|email|unique:users,user_email,{$id}",
            'password'   => 'sometimes|string|min:8',
            'is_active'  => 'sometimes|boolean',
            'role'       => 'sometimes|string|exists:roles,name',
        ]);

        $fill = array_filter([
            'user_fname' => $request->first_name,
            'user_lname' => $request->last_name,
            'user_email' => $request->email,
            'is_active'  => $request->has('is_active') ? $request->boolean('is_active') : null,
        ], fn($v) => $v !== null);

        if ($request->password) {
            $fill['password'] = Hash::make($request->password);
        }

        $user->fill($fill)->save();

        if ($request->role) {
            $user->syncRoles([$request->role]);
        }

        return response()->json(['message' => 'User updated.', 'data' => $user->fresh()->load('roles')]);
    }

    public function destroy(int $id): JsonResponse
    {
        User::where('id', $id)->update(['is_deleted' => true, 'is_active' => false]);
        return response()->json(['message' => 'User deactivated.']);
    }

    public function roles(): JsonResponse
    {
        $adminRoles = ['Superuser', 'Administrator', 'Frontdesk Office', 'Marketing-Head', 'Marketing'];
        $roles = Role::whereIn('name', $adminRoles)->get(['id', 'name']);
        return response()->json(['data' => $roles]);
    }
}
