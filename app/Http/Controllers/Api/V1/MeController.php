<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\MembersClaimed;
use App\Models\Memberspromo;
use App\Models\Settings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MeController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $member = $request->user();

        $info = DB::table('members as m')
            ->select(
                'm.id', 'm.account_no', 'm.member_fname', 'm.member_mname', 'm.member_lname',
                'm.member_email', 'm.member_contactno', 'm.member_photo',
                'm.member_address', 'm.zip_code', 'm.city_id', 'm.province_id', 'm.country_id',
                'm.member_status_id',
                'c.name as country', 's.name as province', 'ci.name as city'
            )
            ->leftJoin('countries as c',  'm.country_id',  '=', 'c.id')
            ->leftJoin('states as s',     'm.province_id', '=', 's.id')
            ->leftJoin('cities as ci',    'm.city_id',     '=', 'ci.id')
            ->where('m.id', $member->id)
            ->first();

        return response()->json(['data' => $info]);
    }

    public function update(Request $request): JsonResponse
    {
        $request->validate([
            'first_name'  => 'sometimes|string|max:100',
            'last_name'   => 'sometimes|string|max:100',
            'email'       => 'sometimes|email|max:150',
            'phone'       => 'sometimes|string|max:20',
            'address'     => 'sometimes|string|max:255',
            'zip_code'    => 'sometimes|string|max:10',
            'province_id' => 'sometimes|integer',
            'city_id'     => 'sometimes|integer',
            'country_id'  => 'sometimes|integer',
        ]);

        $member = $request->user();

        $member->fill(array_filter([
            'member_fname'     => $request->first_name,
            'member_lname'     => $request->last_name,
            'member_email'     => $request->email,
            'member_contactno' => $request->phone,
            'member_address'   => $request->address,
            'zip_code'         => $request->zip_code,
            'province_id'      => $request->province_id,
            'city_id'          => $request->city_id,
            'country_id'       => $request->country_id,
        ], fn($v) => $v !== null))->save();

        return response()->json(['message' => 'Profile updated.']);
    }

    public function membership(Request $request): JsonResponse
    {
        $member = $request->user();

        $memberships = Memberspromo::with('promo:id,promo_code,promo_image')
            ->where('member_id', $member->id)
            ->orderBy('id', 'desc')
            ->get([
                'id', 'member_id', 'promo_id', 'member_promo_code',
                'member_promo_image', 'member_promo_amount',
                'membership_status_id', 'is_expired', 'is_paid',
                'date_reg', 'date_exp', 'or_number',
            ]);

        return response()->json([
            'data' => $memberships->map(fn($m) => [
                'id'          => $m->id,
                'tier'        => optional($m->promo)->promo_code,
                'image'       => $m->member_promo_image,
                'amount'      => $m->member_promo_amount,
                'status'      => $m->membership_status_id,
                'is_expired'  => (bool) $m->is_expired,
                'is_paid'     => (bool) $m->is_paid,
                'valid_from'  => $m->date_reg,
                'valid_until' => $m->date_exp,
                'or_number'   => $m->or_number,
            ]),
        ]);
    }

    public function points(Request $request): JsonResponse
    {
        $member = $request->user();

        // Points per active membership card
        $pointsByPromo = MembersClaimed::select(
                'members_claimed.member_promo_id',
                'promos.promo_code'
            )
            ->selectRaw('SUM(members_claimed.points_earned) as total_points')
            ->join('members_promo', 'members_promo.id', '=', 'members_claimed.member_promo_id')
            ->join('promos',        'promos.id',        '=', 'members_promo.promo_id')
            ->where('members_claimed.member_id', $member->id)
            ->where('members_promo.is_expired', false)
            ->whereNotNull('members_claimed.member_promo_id')
            ->groupBy('members_claimed.member_promo_id', 'promos.promo_code')
            ->get();

        $totalPoints = $pointsByPromo->sum('total_points');

        // Points-per-peso rate from settings
        $settings    = Settings::first();
        $everySpent  = $settings?->every_spent ?? 100;

        return response()->json([
            'data' => [
                'total_points'  => (int) $totalPoints,
                'every_spent'   => $everySpent,
                'breakdown'     => $pointsByPromo->map(fn($p) => [
                    'member_promo_id' => $p->member_promo_id,
                    'tier'            => $p->promo_code,
                    'points'          => (int) $p->total_points,
                ]),
            ],
        ]);
    }
}
