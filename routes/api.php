<?php

use App\Http\Controllers\Api\V1\Auth\LoginController;
use App\Http\Controllers\Api\V1\Auth\OtpController;
use App\Http\Controllers\Api\V1\Auth\RegisterController;
use App\Http\Controllers\Api\V1\LocationController;
use App\Http\Controllers\Api\V1\MembershipCardController;
use App\Http\Controllers\Api\V1\Admin\ApprovalController;
use App\Http\Controllers\Api\V1\Admin\MembershipsController;
use App\Http\Controllers\Api\V1\Admin\ReportsController;
use App\Http\Controllers\Api\V1\Admin\ReferralsController;
use App\Http\Controllers\Api\V1\Admin\RewardsController;
use App\Http\Controllers\Api\V1\Admin\UsersController;
use App\Http\Controllers\Api\V1\Admin\SystemLogsController;
use App\Http\Controllers\Api\V1\Admin\PromotionsController;
use App\Http\Controllers\Api\V1\Admin\AnalyticsController;
use App\Http\Controllers\Api\V1\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Api\V1\Admin\MembershipCardController as AdminCardController;
use App\Http\Controllers\Api\V1\Admin\StatsController;
use App\Http\Controllers\Api\V1\MeController;
use App\Http\Controllers\Api\V1\PaymentController;
use App\Http\Controllers\Api\V1\PrivilegeController;
use App\Http\Controllers\Api\V1\QrController;
use App\Http\Controllers\Api\V1\TransactionController;
use App\Http\Controllers\Api\V1\WebhookController;
use App\Http\Controllers\Api\V1\PromotionController;
use App\Http\Controllers\Api\V1\StoreController;
use App\Http\Controllers\Api\V1\RewardController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\SupportController;
use App\Http\Controllers\Api\V1\Staff\ScanController;
use App\Http\Controllers\Api\V1\Staff\TransactionController as StaffTransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/ping', function () {
    return response()->json(['message' => 'API is working!']);
});

// ------------------------------------------------------------
// API v1
// ------------------------------------------------------------
Route::prefix('v1')->group(function () {

    // --- Public ---
    Route::post('auth/otp/request',   [OtpController::class,        'request']);
    Route::post('auth/otp/verify',    [OtpController::class,        'verify']);
    Route::post('auth/login',         [LoginController::class,      'login']);
    Route::post('auth/register',      [RegisterController::class,   'store']);
    Route::get('membership-cards',    [MembershipCardController::class, 'index']);
    Route::get('membership-cards/{id}', [MembershipCardController::class, 'show']);
    Route::get('locations/provinces',  [LocationController::class,      'provinces']);
    Route::get('locations/cities',     [LocationController::class,      'cities']);
    Route::get('payments/options',     [PaymentController::class,       'options']);
    Route::post('payments/webhook',    [WebhookController::class,       'handle']);

    // Customer browse surfaces (public)
    Route::get('promotions/feed',      [PromotionController::class,     'feed']);
    Route::get('promotions/{id}',      [PromotionController::class,     'show']);
    Route::get('stores',               [StoreController::class,         'index']);
    Route::get('stores/{id}',          [StoreController::class,         'show']);
    Route::get('rewards/catalog',      [RewardController::class,        'catalog']);
    Route::get('rewards/{id}',         [RewardController::class,        'show']);
    Route::get('support/faqs',         [SupportController::class,       'faqs']);

    // --- Authenticated (Sanctum token or SPA cookie) ---
    Route::middleware('auth:sanctum')->group(function () {
        Route::delete('auth/logout', [LoginController::class, 'logout']);

        Route::post('payments/checkout',              [PaymentController::class, 'checkout']);
        Route::get('payments/{memberPromoId}/status', [PaymentController::class, 'status']);

        // me/*
        Route::get('me',              [MeController::class, 'show']);
        Route::patch('me',            [MeController::class, 'update']);
        Route::get('me/membership',   [MeController::class, 'membership']);
        Route::get('me/points',       [MeController::class, 'points']);
        Route::get('me/qr/token',                    [QrController::class,      'token']);
        Route::get('me/transactions',                [TransactionController::class, 'index']);
        Route::get('me/transactions/{id}',           [TransactionController::class, 'show']);
        Route::get('me/privileges',                  [PrivilegeController::class,   'index']);
        Route::post('me/privileges/{id}/claim',      [PrivilegeController::class,   'claim']);
        Route::get('me/notifications',               [NotificationController::class, 'index']);

        // --- Staff / Merchant: in-store scan + transaction loop ---
        Route::post('scan/lookup',          [ScanController::class,             'lookup']);
        Route::get('scan/members',          [ScanController::class,             'search']);
        Route::get('scan/members/{id}',     [ScanController::class,             'member']);
        Route::post('transactions',         [StaffTransactionController::class, 'store']);
        Route::get('transactions/{id}',     [StaffTransactionController::class, 'show']);
        Route::get('staff/today',           [StaffTransactionController::class, 'today']);

        // Admin / Staff — matches Spatie roles in the demo dataset
        Route::middleware('role:Superuser|Administrator|Frontdesk Office|Marketing-Head')->prefix('admin')->group(function () {
            // Analytics
            Route::get('analytics/member-growth',           [AnalyticsController::class,  'memberGrowth']);
            Route::get('analytics/memberships-by-tier',     [AnalyticsController::class,  'membershipsByTier']);
            Route::get('analytics/top-privileges',          [AnalyticsController::class,  'topPrivileges']);
            Route::get('analytics/member-status',           [AnalyticsController::class,  'memberStatus']);
            Route::get('analytics/referral-trend',          [AnalyticsController::class,  'referralTrend']);

            // Stats / dashboard
            Route::get('stats/overview',               [StatsController::class,        'overview']);
            Route::get('stats/sales',                  [StatsController::class,        'sales']);
            Route::get('stats/membership',             [StatsController::class,        'membership']);
            Route::get('stats/top-referrals',          [StatsController::class,        'topReferrals']);

            // Members
            Route::get('members/counts',                    [AdminMemberController::class, 'counts']);
            Route::get('members/tiers',                     [AdminMemberController::class, 'tiers']);
            Route::get('members',                           [AdminMemberController::class, 'index']);
            Route::post('members',                          [AdminMemberController::class, 'store']);
            Route::get('members/{id}',                      [AdminMemberController::class, 'show']);
            Route::put('members/{id}',                      [AdminMemberController::class, 'update']);
            Route::get('members/{id}/transactions',         [AdminMemberController::class, 'transactions']);
            Route::get('members/{id}/receipts',             [AdminMemberController::class, 'receipts']);

            // Membership cards
            Route::get('cards/durations',                   [AdminCardController::class, 'durations']);
            Route::get('cards',                             [AdminCardController::class, 'index']);
            Route::post('cards',                            [AdminCardController::class, 'store']);
            Route::get('cards/{id}',                        [AdminCardController::class, 'show']);
            Route::put('cards/{id}',                        [AdminCardController::class, 'update']);
            Route::delete('cards/{id}',                     [AdminCardController::class, 'destroy']);
            Route::post('cards/{id}/upload',                [AdminCardController::class, 'upload']);

            // Memberships
            Route::get('memberships/counts',                [MembershipsController::class, 'counts']);
            Route::get('memberships',                       [MembershipsController::class, 'index']);
            Route::post('memberships/{id}/renew',           [MembershipsController::class, 'renew']);

            // Reports
            Route::get('reports/sales',                     [ReportsController::class, 'sales']);
            Route::get('reports/referrals',                 [ReportsController::class, 'referrals']);

            // Referral agents
            Route::get('referrals',                         [ReferralsController::class,  'index']);
            Route::post('referrals',                        [ReferralsController::class,  'store']);
            Route::put('referrals/{id}',                    [ReferralsController::class,  'update']);
            Route::delete('referrals/{id}',                 [ReferralsController::class,  'destroy']);

            // Rewards catalog
            Route::get('rewards',                           [RewardsController::class,    'index']);
            Route::post('rewards',                          [RewardsController::class,    'store']);
            Route::put('rewards/{id}',                      [RewardsController::class,    'update']);
            Route::delete('rewards/{id}',                   [RewardsController::class,    'destroy']);
            Route::put('rewards/settings',                  [RewardsController::class,    'updateSettings']);

            // Staff users
            Route::get('users',                             [UsersController::class,      'index']);
            Route::post('users',                            [UsersController::class,      'store']);
            Route::put('users/{id}',                        [UsersController::class,      'update']);
            Route::delete('users/{id}',                     [UsersController::class,      'destroy']);
            Route::get('users/roles',                       [UsersController::class,      'roles']);

            // System logs
            Route::get('system-logs',                       [SystemLogsController::class, 'index']);

            // Promotions — sliders + email blasts
            Route::get('promotions/sliders',                [PromotionsController::class, 'sliders']);
            Route::post('promotions/sliders',               [PromotionsController::class, 'storeSlider']);
            Route::put('promotions/sliders/{id}',           [PromotionsController::class, 'updateSlider']);
            Route::delete('promotions/sliders/{id}',        [PromotionsController::class, 'destroySlider']);
            Route::post('promotions/sliders/{id}/upload',   [PromotionsController::class, 'uploadSlider']);
            Route::get('promotions/email-blasts',           [PromotionsController::class, 'emailBlasts']);
            Route::post('promotions/email-blasts',          [PromotionsController::class, 'storeEmailBlast']);
            Route::put('promotions/email-blasts/{id}',      [PromotionsController::class, 'updateEmailBlast']);
            Route::delete('promotions/email-blasts/{id}',   [PromotionsController::class, 'destroyEmailBlast']);

            // Approvals
            Route::get('approvals',                    [ApprovalController::class,     'index']);
            Route::get('approvals/totals',             [ApprovalController::class,     'totals']);
            Route::put('approvals/{id}/paid',          [ApprovalController::class,     'markPaid']);
            Route::delete('approvals',                 [ApprovalController::class,     'destroy']);
            Route::get('approvals/{memberPromoId}/member', [ApprovalController::class, 'memberInfo']);
        });
    });

});
