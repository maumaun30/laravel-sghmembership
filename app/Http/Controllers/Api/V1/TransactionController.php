<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $member = $request->user();
        $perPage = min((int) $request->query('per_page', 20), 100);

        $claims = DB::table('members_claimed as a')
            ->select(
                'a.id',
                'a.member_lop_id',
                'a.points_earned',
                'a.total_amount',
                'a.date_claimed',
                'b.member_privilege_name',
                'b.member_lop_description',
                'd.organization as store_name',
                'd.role_photo as store_photo',
                'e.member_privilege_photo as cover_image'
            )
            ->join('members_lists_of_privileges as b',  'a.member_lop_id', '=', 'b.id')
            ->join('users as c',                        'a.user_id_of_company', '=', 'c.id')
            ->join('roles as d',                        'c.role_id', '=', 'd.id')
            ->leftJoin('members_lists_of_privileges_images as e', function ($join) {
                $join->on('a.member_lop_id', '=', 'e.member_lop_id')
                     ->where('e.member_is_cover_photo', true);
            })
            ->where('a.member_id', $member->id)
            ->orderByDesc('a.id')
            ->paginate($perPage);

        return response()->json([
            'data'  => $claims->items(),
            'meta'  => [
                'current_page' => $claims->currentPage(),
                'last_page'    => $claims->lastPage(),
                'per_page'     => $claims->perPage(),
                'total'        => $claims->total(),
            ],
        ]);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $member = $request->user();

        $claim = DB::table('members_claimed as a')
            ->select(
                'a.id',
                'a.member_lop_id',
                'a.points_earned',
                'a.total_amount',
                'a.every_spent',
                'a.receipt_no',
                'a.date_claimed',
                'a.remarks',
                'b.member_privilege_name',
                'b.member_lop_description',
                'd.organization as store_name',
                'd.role_photo as store_photo',
                'e.member_privilege_photo as cover_image'
            )
            ->join('members_lists_of_privileges as b',  'a.member_lop_id', '=', 'b.id')
            ->join('users as c',                        'a.user_id_of_company', '=', 'c.id')
            ->join('roles as d',                        'c.role_id', '=', 'd.id')
            ->leftJoin('members_lists_of_privileges_images as e', function ($join) {
                $join->on('a.member_lop_id', '=', 'e.member_lop_id')
                     ->where('e.member_is_cover_photo', true);
            })
            ->where('a.id', $id)
            ->where('a.member_id', $member->id)
            ->first();

        if (! $claim) {
            return response()->json(['message' => 'Transaction not found.'], 404);
        }

        return response()->json(['data' => $claim]);
    }
}
