<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/// Customer-facing rewards catalog (browse-only). Redemption in the current
/// data model is agent-based (reward_redeemption.referral_id), so member
/// redemption is intentionally not exposed here yet.
class RewardController extends Controller
{
    /// GET /api/v1/rewards/catalog — member-eligible rewards with the
    /// requesting member's current point balance for affordability flags.
    public function catalog(Request $request): JsonResponse
    {
        $rewards = DB::table('rewards')
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->where('is_employee', false) // member-facing only
            ->orderBy('total_points')
            ->get(['id', 'reward', 'total_points']);

        $myPoints = $this->memberPoints($request);

        return response()->json([
            'data' => $rewards->map(fn($r) => [
                'id'            => $r->id,
                'name'          => $r->reward,
                'points'        => (int) $r->total_points,
                'is_affordable' => $myPoints >= (int) $r->total_points,
            ]),
            'my_points' => $myPoints,
        ]);
    }

    /// GET /api/v1/rewards/{id}
    public function show(Request $request, int $id): JsonResponse
    {
        $r = DB::table('rewards')
            ->where('id', $id)
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->first(['id', 'reward', 'total_points']);

        abort_if(! $r, 404, 'Reward not found.');

        $myPoints = $this->memberPoints($request);

        return response()->json([
            'data' => [
                'id'            => $r->id,
                'name'          => $r->reward,
                'points'        => (int) $r->total_points,
                'is_affordable' => $myPoints >= (int) $r->total_points,
                'my_points'     => $myPoints,
            ],
        ]);
    }

    private function memberPoints(Request $request): int
    {
        $member = $request->user();
        if (! $member) return 0;

        return (int) DB::table('members_claimed')
            ->join('members_promo', 'members_promo.id', '=', 'members_claimed.member_promo_id')
            ->where('members_claimed.member_id', $member->id)
            ->where('members_promo.is_expired', false)
            ->sum('members_claimed.points_earned');
    }
}
