<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Members;
use App\Models\Referrals;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller
{
    public function overview(): JsonResponse
    {
        $total   = Members::where('is_active', true)->where('is_deleted', false)->count();
        $active  = DB::table('members')->where('member_status_id', 1)->where('is_active', true)->where('is_deleted', false)->count();
        $expired = DB::table('members_promo')->where('is_expired', true)->where('is_paid', true)->count();

        $pointsIssued = DB::table('members_claimed')
            ->whereMonth('date_claimed', now()->month)
            ->whereYear('date_claimed', now()->year)
            ->sum('points_earned');

        $redemptions = DB::table('reward_redeemption')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return response()->json(['data' => [
            'members_total'          => $total,
            'members_active'         => $active,
            'members_expired'        => $expired,
            'points_issued_period'   => (int) $pointsIssued,
            'redemptions_period'     => $redemptions,
        ]]);
    }

    public function sales(Request $request): JsonResponse
    {
        $range = $request->query('range', '30d');

        $from = match ($range) {
            '7d'  => now()->subDays(7),
            '90d' => now()->subDays(90),
            'ytd' => now()->startOfYear(),
            default => now()->subDays(30),
        };

        $rows = DB::table('members_promo')
            ->selectRaw('DATE(payment_date) as date, COALESCE(SUM(member_promo_amount), 0) as amount')
            ->where('is_paid', true)
            ->whereDate('payment_date', '>=', $from->toDateString())
            ->groupByRaw('DATE(payment_date)')
            ->orderBy('date')
            ->get();

        return response()->json(['data' => $rows]);
    }

    public function membership(): JsonResponse
    {
        $rows = DB::table('promos as p')
            ->join('members_promo as mp', 'mp.promo_id', '=', 'p.id')
            ->select('p.promo_code as tier', DB::raw('COUNT(mp.id) as count'))
            ->where('p.is_active', true)
            ->where('p.is_deleted', false)
            ->where('mp.membership_status_id', 1)
            ->where('mp.is_paid', true)
            ->groupBy('p.id', 'p.promo_code')
            ->orderBy('p.id')
            ->get();

        return response()->json(['data' => $rows]);
    }

    public function topReferrals(): JsonResponse
    {
        $year  = now()->year;
        $month = now()->month;

        $rows = Referrals::where('is_active', true)
            ->where('is_deleted', false)
            ->whereNull('role_id')
            ->where('id', '<>', 34)
            ->select(
                'id',
                'referral_fname',
                'referral_lname',
                DB::raw("CONCAT(referral_fname, ' ', referral_lname) as name"),
                DB::raw("(SELECT COALESCE(COUNT(*), 0) FROM referral_points rp
                          INNER JOIN members m ON rp.member_id = m.id
                          WHERE rp.referral_id = referrals.id AND m.member_status_id = 1
                          AND YEAR(rp.created_at) = {$year}) as count"),
                DB::raw("(SELECT COALESCE(SUM(rp2.points), 0) FROM referral_points rp2
                          INNER JOIN members m2 ON rp2.member_id = m2.id
                          WHERE rp2.referral_id = referrals.id AND m2.member_status_id = 1
                          AND YEAR(rp2.created_at) = {$year}) as points")
            )
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return response()->json(['data' => $rows]);
    }
}
