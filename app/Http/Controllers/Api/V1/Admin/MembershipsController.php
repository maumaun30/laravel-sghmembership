<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Memberspromo;
use App\Services\MemberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MembershipsController extends Controller
{
    public function __construct(private MemberService $memberService) {}

    public function counts(): JsonResponse
    {
        $base = DB::table('members_promo as mp')
            ->join('members as m', 'm.id', '=', 'mp.member_id')
            ->where('mp.is_paid', true)
            ->where('m.is_deleted', false);

        $active  = (clone $base)->where('mp.is_expired', false)->count();
        $expired = (clone $base)->where('mp.is_expired', true)->count();

        $expiring30 = (clone $base)
            ->where('mp.is_expired', false)
            ->whereDate('mp.date_exp', '<=', now()->addDays(30))
            ->count();

        $expiring90 = (clone $base)
            ->where('mp.is_expired', false)
            ->whereDate('mp.date_exp', '<=', now()->addDays(90))
            ->count();

        return response()->json(['data' => compact('active', 'expired', 'expiring30', 'expiring90')]);
    }

    public function index(Request $request): JsonResponse
    {
        $status  = $request->query('status', 'active'); // active | expired
        $search  = $request->query('search');
        $tier    = $request->query('tier');
        $expiring = $request->query('expiring'); // 30 | 90
        $perPage = min((int) $request->query('per_page', 20), 100);

        $query = DB::table('members_promo as mp')
            ->join('members as m', 'm.id', '=', 'mp.member_id')
            ->join('promos as p',  'p.id', '=', 'mp.promo_id')
            ->select(
                'mp.id', 'mp.member_id',
                'm.member_fname', 'm.member_lname', 'm.account_no',
                'm.member_email', 'm.member_contactno',
                'p.promo_code', 'p.id as promo_id',
                'mp.member_promo_amount',
                'mp.date_reg', 'mp.date_exp',
                'mp.is_paid', 'mp.is_expired',
                'mp.or_number', 'mp.payment_date',
            )
            ->where('mp.is_paid', true)
            ->where('m.is_deleted', false);

        if ($status === 'expired') {
            $query->where('mp.is_expired', true);
        } else {
            $query->where('mp.is_expired', false);
        }

        if ($tier) {
            $query->where('p.promo_code', $tier);
        }

        if ($expiring && $status === 'active') {
            $query->whereDate('mp.date_exp', '<=', now()->addDays((int) $expiring));
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('m.member_fname', 'like', "%{$search}%")
                  ->orWhere('m.member_lname', 'like', "%{$search}%")
                  ->orWhere('m.account_no',  'like', "%{$search}%")
                  ->orWhere('m.member_email', 'like', "%{$search}%")
                  ->orWhere('mp.or_number',  'like', "%{$search}%");
            });
        }

        $query->orderBy('mp.date_exp', $status === 'expired' ? 'desc' : 'asc');

        return response()->json($query->paginate($perPage));
    }

    public function renew(Request $request, int $id): JsonResponse
    {
        $request->validate(['card_id' => 'required|integer|exists:promos,id']);

        $existing = Memberspromo::findOrFail($id);

        $orNumber = $this->memberService->assignPromoToMember($existing->member_id, $request->card_id);

        return response()->json(['message' => 'Membership renewed.', 'or_number' => $orNumber]);
    }
}
