<?php

use App\Http\Controllers\BlankController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});


Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | ROLES
    |--------------------------------------------------------------------------
    |
    */
    Route::get('roles', [RoleController::class, 'index']);
    Route::get('roles-list', [RoleController::class, 'show']);//->middleware('permission:role-list');
    Route::post('roles-create', [RoleController::class, 'create']);//->middleware('permission:role-create');
    Route::post('roles-update', [RoleController::class, 'update']);//->middleware('permission:role-update');
    Route::post('roles-delete', [RoleController::class, 'destroy']);//->middleware('permission:role-delete');
    Route::get('roles-permissions', [RoleController::class, 'permissions']);
    Route::post('roles-store', [RoleController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | USERS
    |--------------------------------------------------------------------------
    */
    Route::get('users', [UserController::class, 'index']);
    Route::get('users-list', [UserController::class, 'show']);
    Route::post('users-create', [UserController::class, 'create']);
    Route::post('users-update', [UserController::class, 'update']);
    Route::post('users-delete', [UserController::class, 'destroy']);
    Route::get('users-get', [UserController::class, 'get']);
    Route::get('users-upload', [UserController::class, 'upload']);

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    //Template for reference only
    Route::get('/blank', function () { return view('layouts.blank'); })->name('blank.view');
    Route::get('/blank-controller', [BlankController::class, 'index'])->name('blank.controller');
});

require __DIR__.'/auth.php';
