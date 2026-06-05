<?php

use App\Http\Controllers\BlankController;
use Illuminate\Support\Facades\Artisan;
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
use App\Http\Controllers\ReferralRegistrationController;
use App\Http\Controllers\ApprovalQueueController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\ViewReferralController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CronjobsController;
use App\Http\Controllers\SystemlogsController;
use App\Http\Controllers\TransactionlogsController;
use App\Http\Controllers\SalesreportController;
use App\Http\Controllers\ReferralreportController;
use App\Http\Controllers\WebPaymentController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SuccessPaymentController;
use App\Http\Controllers\MobilePaymentController;
use App\Http\Controllers\Auth\MemberLoginController;
use App\Http\Controllers\Mobile\WelcomeController;
use App\Http\Controllers\Mobile\SigninController;
use App\Http\Controllers\Mobile\HomeController;
use App\Http\Controllers\Mobile\MobileMembershipCardController;
use App\Http\Controllers\Mobile\MobileMembershipCardPrivilegeController;
use App\Http\Controllers\Mobile\PersonalInfoController;
use App\Http\Controllers\Mobile\CardPrivilegeController;
use App\Http\Controllers\Mobile\TransactionHistoryController;
use App\Http\Controllers\Mobile\SignupController;
use App\Http\Controllers\Mobile\TransactionDetailsController;
use App\Http\Controllers\ReceiptImagesController;
use App\Http\Controllers\MyPointsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
        
    if (Auth::check()) {
        return Redirect::to('dashboard');
    }else{
        return view('auth.login');
    }
});

Route::get('/mypoints', function () {
        
    return view('pages.mypoints');
});
Route::get('check-code', [ReferralController::class, 'check_code']);
Route::get('referral-details', [MyPointsController::class, 'index']);

//Website
Route::get('registration', [WebRegistrationController::class, 'index']);
Route::get('selected-card-privileges', [WebRegistrationController::class, 'card_desc']);
Route::post('registration-create', [WebRegistrationController::class, 'create']);

//Referral
Route::get('referral/{data}', [ReferralRegistrationController::class, 'index']);
Route::post('referral-create', [ReferralRegistrationController::class, 'create']);

//No need for authentication on web registration
Route::get('membership-cards-edit', [MembershipCardController::class, 'edit']);

Route::get('wp', [WebPaymentController::class, 'index']);
Route::put('wp-update', [WebPaymentController::class, 'update_status']);
Route::put('checkout', [WebPaymentController::class, 'checkout']);
Route::put('payment', [WebPaymentController::class, 'payment']);

Route::get('get-option-keys', [WebPaymentController::class, 'generateUniqueOptionKeys']);


//LOCATIONS
Route::get('get-provinces', [LocationController::class, 'get_provinces']);
Route::get('get-cities', [LocationController::class, 'get_cities']);

//SUCCESS PAYMENT
Route::get('success-payment', [SuccessPaymentController::class, 'index']);
Route::post('payment/webhook', [SuccessPaymentController::class, 'handlewebhook']);

//Cronjobs
Route::get('cronjobs', [CronjobsController::class, 'inactive_expired_members']);

Route::get('convert-password', [MembershipController::class, 'change_sha1_to_bcrypt']);



Route::get('/clear-permission-cache', function () {
    Artisan::call('cache:forget spatie.permission.cache');

    return 'Spatie permission cache cleared!';
});

Route::get('/clear-cachex', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('optimize:clear');
    return "Cache cleared!";
});

Route::get('/cl', function() {
    Artisan::call('config:cache');
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('view:clear');
    Artisan::call('route:clear');
    exec('rm -f ' . storage_path('logs/.log'));
    exec('rm -f ' . base_path('.log'));
    return "Cache is cleared";
})->name('clear.cache');

Route::get('/clear', function() {
    exec('rm -f ' . storage_path('logs/.log'));
    exec('rm -f ' . base_path('.log'));
    return "Log file deleted";
});

Route::get('/clearcache', function() {
    $exitCode = Artisan::call('cache:clear');
    $exitCode = Artisan::call('config:cache');
    $exitCode = Artisan::call('config:clear');
    return 'DONE'; //Return anything
});

Route::get('/clear-logs', function() {

    $logFile = storage_path('logs/laravel.log');

    if (File::exists($logFile)) {
        File::put($logFile, ''); // Clear the file contents
        return 'Log file cleared!';
    }

    return 'Log file does not exist.';
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('get-sales-report', [DashboardController::class, 'get_chart']);
    Route::get('get-top-referrals', [DashboardController::class, 'get_highest_referrals']);
    Route::get('get-membership-stats', [DashboardController::class, 'get_membership_stats']);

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
    Route::post('receipt-images-upload', [MembershipController::class, 'upload_receipt_images']);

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
    Route::get('get-total-queue', [ApprovalQueueController::class, 'getTotals']); 
    Route::get('firepusher', [ApprovalQueueController::class, 'firepusher']);  
    Route::put('update-paid-approval', [ApprovalQueueController::class, 'update_paid_approval']); 
    Route::get('approval/memberspromo/{memberpromoid}', [ApprovalQueueController::class, 'member_info']);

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

    /*
    |--------------------------------------------------------------------------
    | LOGS
    |--------------------------------------------------------------------------
    */
    Route::get('system-logs', [SystemlogsController::class, 'index']);
    Route::get('system-logs-list', [SystemlogsController::class, 'show']);

    Route::get('transaction-logs', [TransactionlogsController::class, 'index']);
    Route::get('transaction-logs-list', [TransactionlogsController::class, 'show']);

    /*
    |--------------------------------------------------------------------------
    | SALES REPORT
    |--------------------------------------------------------------------------
    */
    Route::get('sales-report', [SalesreportController::class, 'index']);
    Route::get('load-sales-report', [SalesreportController::class, 'show']);
    Route::get('generate-excel-sales', [SalesreportController::class, 'exportExcel']);

    /*
    |--------------------------------------------------------------------------
    | REFERRAL REPORT
    |--------------------------------------------------------------------------
    */
    Route::get('referral-report', [ReferralreportController::class, 'index']);
    Route::get('load-referral-report', [ReferralreportController::class, 'show']);
    Route::get('generate-excel-referral', [ReferralreportController::class, 'exportExcel']);


    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    //Template for reference only
    Route::get('/blank', function () { return view('layouts.blank'); })->name('blank.view');
    Route::get('/blank-controller', [BlankController::class, 'index'])->name('blank.controller');


    Route::get('view-receipt', [ReceiptImagesController::class, 'index']);

});

/*
|--------------------------------------------------------------------------
| MOBILE (MEMBER OR NON-MEMBER)
|--------------------------------------------------------------------------
*/
Route::get('welcome', [WelcomeController::class, 'index']);
Route::get('m-auth', [SigninController::class, 'index'])->name('member.login');

Route::get('/m-dashboard', [HomeController::class, 'index']);
Route::get('m-membership-cards', [MobileMembershipCardController::class, 'index']);
Route::get('m-privileges/{promoid}', [MobileMembershipCardPrivilegeController::class, 'index']);
Route::get('signup', [SignupController::class, 'index']);
Route::get('mp', [MobilePaymentController::class, 'index']);



Route::prefix('member')->group(function () {

    Route::post('/login', [App\Http\Controllers\Auth\MemberLoginController::class, 'login'])->name('member.login.submit');
    //Route::post('/logout', [App\Http\Controllers\Auth\MemberLoginController::class, 'logout'])->name('member.logout');
    Route::post('/logout', [MemberLoginController::class, 'logout'])
    ->middleware('auth:member')
    ->name('member.logout');

    Route::middleware('web', 'auth:member')->group(function () {

        Route::get('/m-dashboard', [HomeController::class, 'index'])->name('member.m-dashboard');
        Route::get('/m-personal-info/{memberid}', [PersonalInfoController::class, 'index']);
        Route::get('/card-privileges/{memberpromoid}', [CardPrivilegeController::class, 'index']);
        Route::get('/transaction-history/{memberid}', [TransactionHistoryController::class, 'index']);
        Route::get('/transaction-details/{claimedid}', [TransactionDetailsController::class, 'index']);
        //Route::get('xxxxx', [MembershipCardController::class, 'test']);
    });



});

require __DIR__.'/auth.php';


/*
php artisan cache:clear - Flush the application cache

php artisan config:cache - Create a cache file for faster configuration loading. This is for configuration cache. This command will clear the configuration cache before it creates. More details

php artisan config:clear - Remove the configuration cache file


php artisan optimize:clear
*/
