<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /** Monthly member signups for the last N months */
    public function memberGrowth(Request $request): JsonResponse
    {
        $months = (int) $request->query('months', 12);

        $rows = DB::table('members')
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as signups")
            ->where('is_deleted', false)
            ->whereNotNull('created_at')
            ->where('created_at', '>=', now()->subMonths($months)->startOfMonth())
            ->groupByRaw("DATE_FORMAT(created_at, '%Y-%m')")
            ->orderBy('month')
            ->get();

        return response()->json(['data' => $rows]);
    }

    /** Monthly new memberships by card tier (last N months) */
    public function membershipsByTier(Request $request): JsonResponse
    {
        $months = (int) $request->query('months', 12);

        $rows = DB::table('members_promo as mp')
            ->join('promos as p', 'p.id', '=', 'mp.promo_id')
            ->selectRaw("DATE_FORMAT(mp.payment_date, '%Y-%m') as month, p.promo_code as tier, COUNT(*) as count")
            ->where('mp.is_paid', true)
            ->whereNotNull('mp.payment_date')
            ->where('mp.payment_date', '>=', now()->subMonths($months)->startOfMonth())
            ->groupByRaw("DATE_FORMAT(mp.payment_date, '%Y-%m'), p.id, p.promo_code")
            ->orderBy('month')
            ->get();

        // Pivot into { month, Tier1: n, Tier2: n, ... }
        $tiers = $rows->pluck('tier')->unique()->values();
        $byMonth = $rows->groupBy('month')->map(function ($group) use ($tiers) {
            $entry = ['month' => $group->first()->month];
            foreach ($tiers as $tier) {
                $entry[$tier] = $group->firstWhere('tier', $tier)?->count ?? 0;
            }
            return $entry;
        })->values();

        return response()->json(['data' => $byMonth, 'tiers' => $tiers]);
    }

    /** Top privileges claimed across all members */
    public function topPrivileges(): JsonResponse
    {
        $rows = DB::table('members_claimed')
            ->selectRaw('member_privilege_name as name, COUNT(*) as claims')
            ->groupBy('member_privilege_name')
            ->orderByDesc('claims')
            ->limit(10)
            ->get();

        return response()->json(['data' => $rows]);
    }

    /** Member status distribution snapshot — groups raw status IDs into clean labels */
    public function memberStatus(): JsonResponse
    {
        $raw = DB::table('members')
            ->selectRaw('member_status_id, COUNT(*) as count')
            ->where('is_deleted', false)
            ->groupBy('member_status_id')
            ->get()
            ->keyBy('member_status_id');

        $grouped = [
            'Active'       => ($raw[1]->count  ?? 0),
            'Pending'      => ($raw[3]->count  ?? 0) + ($raw[7]->count ?? 0),
            'Pending Pay'  => ($raw[5]->count  ?? 0),
            'For Approval' => ($raw[4]->count  ?? 0) + ($raw[6]->count ?? 0) + ($raw[8]->count ?? 0),
            'Inactive'     => ($raw[2]->count  ?? 0),
        ];

        $result = collect($grouped)
            ->filter(fn($v) => $v > 0)
            ->map(fn($v, $k) => ['status' => $k, 'count' => $v])
            ->values();

        return response()->json(['data' => $result]);
    }

    /** Monthly referral activity */
    public function referralTrend(Request $request): JsonResponse
    {
        $months = (int) $request->query('months', 12);

        $rows = DB::table('referral_points as rp')
            ->join('members as m', 'm.id', '=', 'rp.member_id')
            ->selectRaw("DATE_FORMAT(rp.created_at, '%Y-%m') as month, COUNT(*) as referrals")
            ->where('m.member_status_id', 1)
            ->where('rp.created_at', '>=', now()->subMonths($months)->startOfMonth())
            ->groupByRaw("DATE_FORMAT(rp.created_at, '%Y-%m')")
            ->orderBy('month')
            ->get();

        return response()->json(['data' => $rows]);
    }
}
