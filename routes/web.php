<?php

use App\Http\Controllers\BlankController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PrivilegeTypeController;
use App\Http\Controllers\MembershipCardController;
use App\Http\Controllers\NewMemberController;
use App\Http\Controllers\ViewMemberController;
use App\Http\Controllers\MemberDirectoryController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\ActiveMembershipController;
use App\Http\Controllers\EditMemberController;
use App\Http\Controllers\UpdateViewMemberController;
use App\Http\Controllers\ExpiredMembershipController;
use App\Http\Controllers\RenewMembershipController;
use App\Http\Controllers\WebRegistrationController;
use App\Http\Controllers\ApprovalQueueController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\ViewReferralController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CronjobsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('registration', [WebRegistrationController::class, 'index']);
Route::get('selected-card-privileges', [WebRegistrationController::class, 'card_desc']);

Route::get('cronjobs', [CronjobsController::class, 'inactive_expired_members']);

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

    /*
    |--------------------------------------------------------------------------
    | MEMBERSHIP CARDS
    |--------------------------------------------------------------------------
    */
    Route::get('membership-cards', [MembershipCardController::class, 'index']);
    Route::get('membership-cards-list', [MembershipCardController::class, 'show']);
    Route::post('membership-cards-create', [MembershipCardController::class, 'create']);
    Route::put('membership-cards-update', [MembershipCardController::class, 'update']);
    Route::post('membership-cards-upload', [MembershipCardController::class, 'upload']);
    Route::get('membership-cards-edit', [MembershipCardController::class, 'edit']);
    Route::delete('membership-cards-delete', [MembershipCardController::class, 'destroy']);
    Route::get('membership-cards-get-desc', [MembershipCardController::class, 'get_card_desc']);

    Route::post('privilege-images-upload', [MembershipCardController::class, 'upload_privilege_images']);
    Route::get('privilege-get-images', [MembershipCardController::class, 'getImages']);
    Route::post('privilege-create', [MembershipCardController::class, 'create_privilege']);
    Route::get('privilege-edit', [MembershipCardController::class, 'edit_privilege']);
    Route::put('privilege-update', [MembershipCardController::class, 'update_privilege']);
    Route::delete('privilege-delete', [MembershipCardController::class, 'destroy_privilege']);
    Route::get('privilege-selected-access', [MembershipCardController::class, 'selected_access']);
    Route::get('roles-not-in-selected', [MembershipCardController::class, 'get_roles_not_in_selected']);

    /*
    |--------------------------------------------------------------------------
    | PRIVILEGE TYPES
    |--------------------------------------------------------------------------
    */
    Route::get('privilege-types', [PrivilegeTypeController::class, 'index']);
    Route::get('privilege-types-list', [PrivilegeTypeController::class, 'show']);
    Route::post('privilege-types-upload', [PrivilegeTypeController::class, 'upload']);
    Route::post('privilege-types-create', [PrivilegeTypeController::class, 'create']);
    Route::put('privilege-types-update', [PrivilegeTypeController::class, 'update']);
    Route::delete('privilege-types-delete', [PrivilegeTypeController::class, 'destroy']);
    Route::get('privilege-types-get', [PrivilegeTypeController::class, 'get_types']);

    /*
    |--------------------------------------------------------------------------
    | NEW MEMBER
    |--------------------------------------------------------------------------
    */
    Route::get('new-member', [NewMemberController::class, 'index']);
    Route::get('card-desc', [NewMemberController::class, 'card_desc']);
    Route::post('create-new-member', [NewMemberController::class, 'create']);

    /*
    |--------------------------------------------------------------------------
    | EDIT MEMBER
    |--------------------------------------------------------------------------
    */
    Route::get('edit-member', [EditMemberController::class, 'index']);
    Route::post('update-existing-member', [EditMemberController::class, 'update']);

    /*
    |--------------------------------------------------------------------------
    | VIEW MEMBER
    |--------------------------------------------------------------------------
    */
    Route::get('view-member', [ViewMemberController::class, 'index']);
    Route::post('payment-update', [ViewMemberController::class, 'update_payment']);
    Route::post('upload-receipt', [ViewMemberController::class, 'upload']);

    /*
    |--------------------------------------------------------------------------
    | EDIT VIEW MEMBER
    |--------------------------------------------------------------------------
    */
    Route::get('edit-view-member', [UpdateViewMemberController::class, 'index']);
    Route::post('edit-payment-update', [UpdateViewMemberController::class, 'update_payment']);

    /*
    |--------------------------------------------------------------------------
    | MEMBER DIRECTORY
    |--------------------------------------------------------------------------
    */
    Route::get('member-directory', [MemberDirectoryController::class, 'index']);
    Route::get('search-directory', [MemberDirectoryController::class, 'search_directory']);

    /*
    |--------------------------------------------------------------------------
    | MEMBERSHIP
    |--------------------------------------------------------------------------
    */
    Route::get('membership', [MembershipController::class, 'index']);
    Route::post('claim-privilege', [MembershipController::class, 'claim_privilege']);
    Route::get('membership-privileges', [MembershipController::class, 'show_membership_privileges']);

    /*
    |--------------------------------------------------------------------------
    | ACTIVE MEMBERSHIP
    |--------------------------------------------------------------------------
    */
    Route::get('active-membership', [ActiveMembershipController::class, 'index']);
    Route::get('active-membership-list', [ActiveMembershipController::class, 'show']);

    /*
    |--------------------------------------------------------------------------
    | EXPIRED MEMBERSHIP
    |--------------------------------------------------------------------------
    */
    Route::get('expired-membership', [ExpiredMembershipController::class, 'index']);
    Route::get('expired-membership-list', [ExpiredMembershipController::class, 'show']);

    /*
    |--------------------------------------------------------------------------
    | RENEW MEMBERSHIP
    |--------------------------------------------------------------------------
    */
    Route::get('renew-membership', [RenewMembershipController::class, 'index']);
    Route::post('renew-membership-create', [RenewMembershipController::class, 'renew']);

    /*
    |--------------------------------------------------------------------------
    | APPROVAL QUEUE
    |--------------------------------------------------------------------------
    */
    Route::get('approval-queue', [ApprovalQueueController::class, 'index']);
    Route::delete('delete-queue', [ApprovalQueueController::class, 'destroy']);    

    /*
    |--------------------------------------------------------------------------
    | REWARDS
    |--------------------------------------------------------------------------
    */
    Route::get('rewards', [RewardController::class, 'index']);
    Route::get('rewards-list', [RewardController::class, 'show']);
    Route::post('rewards-create', [RewardController::class, 'create']);
    Route::put('rewards-update', [RewardController::class, 'update']);
    Route::delete('rewards-delete', [RewardController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | REFERRALS
    |--------------------------------------------------------------------------
    */
    Route::get('referrals', [ReferralController::class, 'index']);
    Route::get('search-referral', [ReferralController::class, 'search_referral']);
    Route::post('referrals-create', [ReferralController::class, 'create']);
    Route::put('referrals-update', [ReferralController::class, 'update']);
    Route::delete('referrals-delete', [ReferralController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | VIEW REFERRALS
    |--------------------------------------------------------------------------
    */
    Route::get('view-referral', [ViewReferralController::class, 'index']);
    Route::post('upload-gc-images', [ViewReferralController::class, 'upload_gc_images']);    
    Route::post('create-gc-images', [ViewReferralController::class, 'create_redeem']);
    Route::get('redeem-get-images', [ViewReferralController::class, 'getGcImages']);
    Route::put('update-gc-images', [ViewReferralController::class, 'update_redeem']);







    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    //Template for reference only
    Route::get('/blank', function () { return view('layouts.blank'); })->name('blank.view');
    Route::get('/blank-controller', [BlankController::class, 'index'])->name('blank.controller');
});

require __DIR__.'/auth.php';
