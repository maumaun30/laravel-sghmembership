<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\MembersClaimed;
use App\Models\Memberslop;
use App\Models\Memberspromo;
use Firebase\JWT\JWT;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PrivilegeController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $member = $request->user();

        // Get the active (non-expired) membership promo IDs for this member
        $activePromoIds = Memberspromo::where('member_id', $member->id)
            ->where('is_expired', false)
            ->where('is_paid', true)
            ->pluck('id');

        $privileges = Memberslop::with([
            'typeOfMemberPrivilege:id,member_top_id,member_type_of_privilege,member_type_of_privilege_image',
            'coverMemberImage',
            'claims' => fn($q) => $q->where('member_id', $member->id),
        ])
        ->select([
            'id',
            'member_promo_id',
            'member_top_id',
            'member_privilege_name',
            'member_lop_description',
            'member_is_once_used',
            'member_number_of_usage',
        ])
        ->whereIn('member_promo_id', $activePromoIds)
        ->orderBy('member_top_id', 'asc')
        ->get();

        return response()->json([
            'data' => $privileges->map(fn($p) => [
                'id'              => $p->id,
                'name'            => $p->member_privilege_name,
                'description'     => $p->member_lop_description,
                'type'            => optional($p->typeOfMemberPrivilege)->member_type_of_privilege,
                'type_image'      => optional($p->typeOfMemberPrivilege)->member_type_of_privilege_image,
                'cover_image'     => optional($p->coverMemberImage)->member_privilege_photo,
                'is_once_used'    => (bool) $p->member_is_once_used,
                'number_of_usage' => $p->member_number_of_usage,
                'times_claimed'   => $p->claims->count(),
                'is_exhausted'    => $p->member_is_once_used && $p->claims->count() >= 1,
            ]),
        ]);
    }

    public function claim(Request $request, int $id): JsonResponse
    {
        $member = $request->user();

        $privilege = Memberslop::with(['claims' => fn($q) => $q->where('member_id', $member->id)])
            ->where('id', $id)
            ->whereHas('memberPromo', fn($q) => $q->where('member_id', $member->id)
                ->where('is_expired', false)
                ->where('is_paid', true))
            ->first();

        if (! $privilege) {
            return response()->json(['message' => 'Privilege not found or not active.'], 404);
        }

        if ($privilege->member_is_once_used && $privilege->claims->count() >= 1) {
            return response()->json(['message' => 'This privilege has already been used.'], 422);
        }

        if (! $privilege->member_is_once_used && $privilege->claims->count() >= $privilege->member_number_of_usage) {
            return response()->json(['message' => 'Usage limit reached for this privilege.'], 422);
        }

        // Issue a short-lived claim token (staff scans this to record the transaction)
        $now   = time();
        $token = JWT::encode([
            'member_id'    => $member->id,
            'privilege_id' => $privilege->id,
            'member_name'  => trim("{$member->member_fname} {$member->member_lname}"),
            'account_no'   => $member->account_no,
            'iat'          => $now,
            'exp'          => $now + 300, // 5 minutes for staff to scan
        ], env('APP_KEY'), 'HS256');

        return response()->json([
            'data' => [
                'claim_token'     => $token,
                'expires_in'      => 300,
                'privilege_name'  => $privilege->member_privilege_name,
                'member_name'     => trim("{$member->member_fname} {$member->member_lname}"),
                'account_no'      => $member->account_no,
            ],
        ]);
    }
}
