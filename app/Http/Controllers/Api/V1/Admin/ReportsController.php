<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Referrals;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function sales(Request $request): JsonResponse
    {
        $from = $request->query('from') ? \Carbon\Carbon::parse($request->query('from')) : now()->startOfMonth();
        $to   = $request->query('to')   ? \Carbon\Carbon::parse($request->query('to'))   : now()->endOfMonth();

        $rows = DB::table('members_promo as mp')
            ->join('promos as p', 'p.id', '=', 'mp.promo_id')
            ->join('members as m', 'm.id', '=', 'mp.member_id')
            ->select(
                'mp.id',
                'mp.or_number',
                'm.account_no',
                DB::raw("CONCAT(m.member_fname, ' ', m.member_lname) as member_name"),
                'm.member_email',
                'p.promo_code as card_name',
                'mp.member_promo_amount as amount',
                'mp.payment_date',
                'mp.payment_method',
            )
            ->where('mp.is_paid', true)
            ->whereNotNull('mp.payment_date')
            ->whereBetween('mp.payment_date', [$from->toDateString(), $to->toDateString()])
            ->orderBy('mp.payment_date', 'desc')
            ->get();

        $summary = [
            'total_transactions' => $rows->count(),
            'total_revenue'      => $rows->sum('amount'),
            'by_card'            => $rows->groupBy('card_name')->map(fn($g) => [
                'count'   => $g->count(),
                'revenue' => $g->sum('amount'),
            ]),
        ];

        return response()->json(['data' => $rows, 'summary' => $summary]);
    }

    public function referrals(Request $request): JsonResponse
    {
        $from = $request->query('from') ? \Carbon\Carbon::parse($request->query('from')) : now()->startOfMonth();
        $to   = $request->query('to')   ? \Carbon\Carbon::parse($request->query('to'))   : now()->endOfMonth();
        $year = $from->year;

        $agents = Referrals::where('is_active', true)
            ->where('is_deleted', false)
            ->whereNull('role_id')
            ->where('id', '<>', 34)
            ->select(
                'id',
                'referral_code',
                'referral_fname',
                'referral_lname',
                'referral_org',
                DB::raw("CONCAT(referral_fname, ' ', referral_lname) as name"),
                DB::raw("(SELECT COUNT(*) FROM referral_points rp
                          JOIN members m ON rp.member_id = m.id
                          WHERE rp.referral_id = referrals.id AND m.member_status_id = 1
                          AND DATE(rp.created_at) BETWEEN '{$from->toDateString()}' AND '{$to->toDateString()}') as referrals_count"),
                DB::raw("(SELECT COALESCE(SUM(rp2.points), 0) FROM referral_points rp2
                          JOIN members m2 ON rp2.member_id = m2.id
                          WHERE rp2.referral_id = referrals.id AND m2.member_status_id = 1
                          AND DATE(rp2.created_at) BETWEEN '{$from->toDateString()}' AND '{$to->toDateString()}') as points_earned"),
                DB::raw("(SELECT COALESCE(SUM(rp3.amount), 0) FROM referral_points rp3
                          JOIN members m3 ON rp3.member_id = m3.id
                          WHERE rp3.referral_id = referrals.id AND m3.member_status_id = 1
                          AND DATE(rp3.created_at) BETWEEN '{$from->toDateString()}' AND '{$to->toDateString()}') as amount_generated"),
            )
            ->having('referrals_count', '>', 0)
            ->orderByDesc('referrals_count')
            ->get();

        return response()->json([
            'data'    => $agents,
            'summary' => [
                'total_agents'   => $agents->count(),
                'total_referrals'=> $agents->sum('referrals_count'),
                'total_points'   => $agents->sum('points_earned'),
            ],
        ]);
    }
}
