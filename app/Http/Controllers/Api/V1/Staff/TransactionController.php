<?php

namespace App\Http\Controllers\Api\V1\Staff;

use App\Http\Controllers\Controller;
use App\Models\Memberslop;
use App\Models\Memberspromo;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/// Records in-store transactions (privilege claims) that award points.
/// This is the server side of the merchant scan→amount→confirm flow.
class TransactionController extends Controller
{
    /// POST /api/v1/transactions
    /// { member_id, member_lop_id, amount, receipt_no? }
    /// Header: Idempotency-Key (optional) to make retries safe.
    public function store(Request $request): JsonResponse
    {
        $staff = $request->user();
        abort_unless($staff instanceof User, 403, 'Staff access only.');

        $data = $request->validate([
            'member_id'     => 'required|integer',
            'member_lop_id' => 'required|integer',
            'amount'        => 'required|numeric|min:1',
            'receipt_no'    => 'nullable|string|max:100',
        ]);

        // Idempotency: short-lived replay guard keyed by client UUID.
        $idemKey = $request->header('Idempotency-Key');
        if ($idemKey) {
            $cacheKey = "txn:idem:{$staff->id}:{$idemKey}";
            if ($existingId = Cache::get($cacheKey)) {
                return response()->json(['data' => $this->receipt((int) $existingId), 'idempotent' => true]);
            }
        }

        // Resolve the member's active card.
        $promo = Memberspromo::where('member_id', $data['member_id'])
            ->where('is_paid', true)->where('is_expired', false)
            ->orderByDesc('id')->first();
        abort_unless($promo, 422, 'Member has no active membership card.');

        // Validate the privilege belongs to this card and isn't exhausted.
        $priv = Memberslop::where('id', $data['member_lop_id'])
            ->where('member_promo_id', $promo->id)
            ->first();
        abort_unless($priv, 422, 'Privilege not valid for this member.');

        $claimsCount = DB::table('members_claimed')
            ->where('member_id', $data['member_id'])
            ->where('member_lop_id', $priv->id)
            ->count();

        if ($priv->member_is_once_used && $claimsCount >= 1) {
            return response()->json(['message' => 'This privilege has already been used.'], 422);
        }
        if (! $priv->member_is_once_used && $priv->member_number_of_usage > 0 && $claimsCount >= $priv->member_number_of_usage) {
            return response()->json(['message' => 'Usage limit reached for this privilege.'], 422);
        }

        $everySpent = (int) (Settings::first()?->every_spent ?? 100);
        $points = $everySpent > 0 ? intdiv((int) floor($data['amount']), $everySpent) : 0;

        $id = DB::table('members_claimed')->insertGetId([
            'member_promo_id'    => $promo->id,
            'member_lop_id'      => $priv->id,
            'member_id'          => $data['member_id'],
            'user_id_of_company' => $staff->id,
            'date_claimed'       => now()->toDateTimeString(),
            'receipt_no'         => $data['receipt_no'] ?? null,
            'total_amount'       => $data['amount'],
            'every_spent'        => $everySpent,
            'points_earned'      => $points,
            'created_at'         => now(),
            'updated_at'         => now(),
        ]);

        if ($idemKey) {
            Cache::put("txn:idem:{$staff->id}:{$idemKey}", $id, now()->addHours(6));
        }

        return response()->json(['data' => $this->receipt($id)], 201);
    }

    /// GET /api/v1/transactions/{id}
    public function show(Request $request, int $id): JsonResponse
    {
        abort_unless($request->user() instanceof User, 403, 'Staff access only.');
        return response()->json(['data' => $this->receipt($id)]);
    }

    /// GET /api/v1/staff/today — this staff member's activity for the day.
    public function today(Request $request): JsonResponse
    {
        $staff = $request->user();
        abort_unless($staff instanceof User, 403, 'Staff access only.');

        $base = DB::table('members_claimed')
            ->where('user_id_of_company', $staff->id)
            ->whereDate('date_claimed', now()->toDateString());

        return response()->json([
            'data' => [
                'transactions'  => (clone $base)->count(),
                'gross_amount'  => (float) (clone $base)->sum('total_amount'),
                'points_issued' => (int) (clone $base)->sum('points_earned'),
            ],
        ]);
    }

    private function receipt(int $id): ?array
    {
        $row = DB::table('members_claimed as a')
            ->join('members as m', 'm.id', '=', 'a.member_id')
            ->leftJoin('members_lists_of_privileges as b', 'b.id', '=', 'a.member_lop_id')
            ->leftJoin('users as u', 'u.id', '=', 'a.user_id_of_company')
            ->leftJoin('roles as r', 'r.id', '=', 'u.role_id')
            ->where('a.id', $id)
            ->select(
                'a.id', 'a.total_amount', 'a.points_earned', 'a.every_spent',
                'a.receipt_no', 'a.date_claimed',
                DB::raw("CONCAT(m.member_fname, ' ', m.member_lname) as member_name"),
                'm.account_no',
                'b.member_privilege_name as privilege',
                'r.organization as store',
                DB::raw("CONCAT(u.user_fname, ' ', u.user_lname) as staff_name"),
            )
            ->first();

        return $row ? (array) $row : null;
    }
}
