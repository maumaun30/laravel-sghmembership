<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Helper\MyHelper;
use App\Http\Controllers\Controller;
use App\Models\Members;
use App\Models\Receipt;
use App\Services\MemberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MemberController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = DB::table('members as m')
            ->select(
                'm.id', 'm.account_no', 'm.member_fname', 'm.member_lname',
                'm.member_email', 'm.member_contactno', 'm.member_status_id',
                'm.created_at as joined_on',
                'p.promo_code as tier',
                DB::raw('COALESCE(SUM(mc.points_earned), 0) as total_points'),
                DB::raw('MAX(mc.date_claimed) as last_txn_at')
            )
            ->leftJoin('members_promo as mp', function ($j) {
                $j->on('mp.member_id', '=', 'm.id')
                  ->where('mp.membership_status_id', 1)
                  ->where('mp.is_paid', true);
            })
            ->leftJoin('promos as p',        'p.id',  '=', 'mp.promo_id')
            ->leftJoin('members_claimed as mc', 'mc.member_id', '=', 'm.id')
            ->where('m.is_active', true)
            ->where('m.is_deleted', false)
            ->groupBy(
                'm.id', 'm.account_no', 'm.member_fname', 'm.member_lname',
                'm.member_email', 'm.member_contactno', 'm.member_status_id',
                'm.created_at', 'p.promo_code'
            );

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('m.member_fname', 'like', "%{$search}%")
                  ->orWhere('m.member_lname', 'like', "%{$search}%")
                  ->orWhere('m.member_email', 'like', "%{$search}%")
                  ->orWhere('m.member_contactno', 'like', "%{$search}%")
                  ->orWhere('m.account_no', 'like', "%{$search}%");
            });
        }

        if ($tier = $request->query('tier')) {
            $query->where('p.promo_code', $tier);
        }

        if ($status = $request->query('status')) {
            match ($status) {
                'active'       => $query->where('m.member_status_id', 1),
                'pending'      => $query->whereIn('m.member_status_id', [3, 5]),
                'for_approval' => $query->whereIn('m.member_status_id', [4, 6, 8]),
                default        => null,
            };
        }

        $perPage = min((int) $request->query('per_page', 20), 100);
        $results = $query->orderByDesc('m.created_at')->paginate($perPage);

        return response()->json([
            'data' => $results->items(),
            'meta' => [
                'current_page' => $results->currentPage(),
                'last_page'    => $results->lastPage(),
                'per_page'     => $results->perPage(),
                'total'        => $results->total(),
            ],
        ]);
    }

    public function counts(): JsonResponse
    {
        $base = DB::table('members')->where('is_active', true)->where('is_deleted', false);

        return response()->json(['data' => [
            'total'       => (clone $base)->count(),
            'active'      => (clone $base)->where('member_status_id', 1)->count(),
            'pending'     => (clone $base)->whereIn('member_status_id', [3, 5])->count(),
            'for_approval'=> (clone $base)->whereIn('member_status_id', [4, 6, 8])->count(),
        ]]);
    }

    public function tiers(): JsonResponse
    {
        $tiers = DB::table('promos')->where('is_active', true)->where('is_deleted', false)
            ->orderBy('id')->pluck('promo_code');
        return response()->json(['data' => $tiers]);
    }

    public function show(int $id): JsonResponse
    {
        $member = DB::table('members as m')
            ->select(
                'm.*',
                'c.name as country_name', 'c.iso2 as country_code',
                's.name as province_name', 'ci.name as city_name'
            )
            ->leftJoin('countries as c',  'm.country_id',  '=', 'c.id')
            ->leftJoin('states as s',     'm.province_id', '=', 's.id')
            ->leftJoin('cities as ci',    'm.city_id',     '=', 'ci.id')
            ->where('m.id', $id)
            ->where('m.is_active', true)
            ->where('m.is_deleted', false)
            ->first();

        abort_if(! $member, 404, 'Member not found.');

        $memberships = DB::table('members_promo as mp')
            ->select('mp.*', 'p.promo_code', 'p.promo_image')
            ->leftJoin('promos as p', 'p.id', '=', 'mp.promo_id')
            ->where('mp.member_id', $id)
            ->orderByDesc('mp.id')
            ->get();

        return response()->json(['data' => array_merge(
            (array) $member,
            ['memberships' => $memberships]
        )]);
    }

    public function transactions(int $id): JsonResponse
    {
        $claims = DB::table('members_claimed as a')
            ->select(
                'a.id', 'a.points_earned', 'a.total_amount', 'a.date_claimed', 'a.receipt_no',
                'b.member_privilege_name',
                'd.organization as store_name', 'd.role_photo as store_photo'
            )
            ->join('members_lists_of_privileges as b', 'a.member_lop_id', '=', 'b.id')
            ->join('users as c',  'a.user_id_of_company', '=', 'c.id')
            ->join('roles as d',  'c.role_id', '=', 'd.id')
            ->where('a.member_id', $id)
            ->orderByDesc('a.id')
            ->get();

        return response()->json(['data' => $claims]);
    }

    public function receipts(int $id): JsonResponse
    {
        $receipts = DB::table('receipt_images as r')
            ->join('members_claimed as mc', 'mc.id', '=', 'r.claimed_id')
            ->select('r.id', 'r.receipt_image', 'r.claimed_id', 'mc.date_claimed', 'mc.total_amount')
            ->where('mc.member_id', $id)
            ->orderByDesc('mc.id')
            ->get();

        return response()->json(['data' => $receipts]);
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'first_name'   => 'required|string|max:100',
            'last_name'    => 'required|string|max:100',
            'email'        => 'required|email|max:150',
            'phone'        => 'required|string|max:20',
            'address'      => 'required|string|max:255',
            'province_id'  => 'required|integer',
            'city_id'      => 'required|integer',
            'country_id'   => 'required|integer',
            'zip_code'     => 'required|string|max:10',
            'card_id'      => 'required|integer',
        ]);

        DB::beginTransaction();
        try {
            $pass = MyHelper::getRandomString(6);

            $member = Members::create([
                'member_username'   => strtoupper(str_replace(' ', '', $request->first_name . $request->last_name)),
                'password'          => bcrypt($pass),
                'member_password'   => $pass,
                'member_fname'      => $request->first_name,
                'member_mname'      => $request->input('middle_name', ''),
                'member_lname'      => $request->last_name,
                'member_email'      => $request->email,
                'member_contactno'  => $request->phone,
                'member_address'    => $request->address,
                'province_id'       => $request->province_id,
                'city_id'           => $request->city_id,
                'country_id'        => $request->country_id,
                'zip_code'          => $request->zip_code,
                'member_photo'      => 'assets/images/default/default-user.png',
                'member_status_id'  => 8, // paid/for approval — admin must approve
                'is_added_by_admin' => true,
                'added_by_referral_id' => 34,
            ]);

            $memberService = app(MemberService::class);
            $encryptedMemberPromoId = $memberService->assignPromoToMember($member->id, $request->card_id);

            DB::commit();

            return response()->json([
                'message'         => 'Member created successfully.',
                'member_id'       => $member->id,
                'member_promo_id' => $encryptedMemberPromoId,
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to create member.', 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $member = Members::findOrFail($id);

        $request->validate([
            'first_name'  => 'sometimes|string|max:100',
            'last_name'   => 'sometimes|string|max:100',
            'email'       => 'sometimes|email|max:150',
            'phone'       => 'sometimes|string|max:20',
            'address'     => 'sometimes|string|max:255',
            'province_id' => 'sometimes|integer',
            'city_id'     => 'sometimes|integer',
            'country_id'  => 'sometimes|integer',
            'zip_code'    => 'sometimes|string|max:10',
        ]);

        $member->fill(array_filter([
            'member_fname'     => $request->first_name,
            'member_lname'     => $request->last_name,
            'member_email'     => $request->email,
            'member_contactno' => $request->phone,
            'member_address'   => $request->address,
            'province_id'      => $request->province_id,
            'city_id'          => $request->city_id,
            'country_id'       => $request->country_id,
            'zip_code'         => $request->zip_code,
        ], fn($v) => $v !== null))->save();

        return response()->json(['message' => 'Member updated.']);
    }
}
