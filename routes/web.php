<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

// Public blank page route (no authentication required)
Route::get('/blank', function () { return view('layouts.blank'); })->name('blank');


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


    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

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
