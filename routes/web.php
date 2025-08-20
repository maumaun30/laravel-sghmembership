<?php

use App\Http\Controllers\BlankController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('blank', [BlankController::class, 'index']); 


Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | USERS
    |--------------------------------------------------------------------------
    |
    */
    Route::get('users', [UserController::class, 'index']);//->middleware('permission:emails');
    Route::get('users-list', [UserController::class, 'show']);
    Route::post('users-create', [UserController::class, 'create']);//->middleware('permission:emails-create');
    Route::post('users-update', [UserController::class, 'update']);//->middleware('permission:emails-update');
    Route::post('users-delete', [UserController::class, 'destroy']);//->middleware('permission:emails-delete');
    Route::get('users-get', [UserController::class, 'get']);
    Route::get('users-upload', [UserController::class, 'upload']);



 

});

require __DIR__.'/auth.php';


/*
Added tables :

room_types
rooms
guests
bookings
room_availability
*/
