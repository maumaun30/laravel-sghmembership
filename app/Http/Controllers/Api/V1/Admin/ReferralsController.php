<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Referrals;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReferralsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search  = $request->query('search');
        $perPage = (int) $request->query('per_page', 20);

        $query = Referrals::where('is_deleted', false)
            ->whereNull('role_id')
            ->where('id', '<>', 34)
            ->select(
                'id', 'referral_fname', 'referral_lname', 'referral_code',
                'referral_org', 'is_employee', 'is_active',
                DB::raw("(SELECT COUNT(*) FROM referral_points rp JOIN members m ON rp.member_id = m.id
                          WHERE rp.referral_id = referrals.id AND m.member_status_id = 1) as total_referrals"),
                DB::raw("(SELECT COALESCE(SUM(rp2.points),0) FROM referral_points rp2 JOIN members m2 ON rp2.member_id = m2.id
                          WHERE rp2.referral_id = referrals.id AND m2.member_status_id = 1) as total_points"),
            );

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('referral_fname', 'like', "%{$search}%")
                  ->orWhere('referral_lname', 'like', "%{$search}%")
                  ->orWhere('referral_code',  'like', "%{$search}%")
                  ->orWhere('referral_org',   'like', "%{$search}%");
            });
        }

        return response()->json($query->orderByDesc('total_referrals')->paginate($perPage));
    }

    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'org'         => 'nullable|string|max:200',
            'is_employee' => 'boolean',
        ]);

        $code = strtoupper(preg_replace('/\s+/', '', $request->first_name . $request->last_name));

        $agent = Referrals::create([
            'referral_fname' => $request->first_name,
            'referral_lname' => $request->last_name,
            'referral_code'  => $code,
            'referral_org'   => $request->org,
            'is_employee'    => $request->boolean('is_employee', false),
            'is_active'      => true,
        ]);

        return response()->json(['message' => 'Referral agent created.', 'data' => $agent], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $agent = Referrals::findOrFail($id);

        $request->validate([
            'first_name'  => 'sometimes|string|max:100',
            'last_name'   => 'sometimes|string|max:100',
            'org'         => 'nullable|string|max:200',
            'is_active'   => 'sometimes|boolean',
            'is_employee' => 'sometimes|boolean',
        ]);

        $agent->fill(array_filter([
            'referral_fname' => $request->first_name,
            'referral_lname' => $request->last_name,
            'referral_org'   => $request->org,
            'is_active'      => $request->has('is_active') ? $request->boolean('is_active') : null,
            'is_employee'    => $request->has('is_employee') ? $request->boolean('is_employee') : null,
        ], fn($v) => $v !== null))->save();

        return response()->json(['message' => 'Agent updated.', 'data' => $agent->fresh()]);
    }

    public function destroy(int $id): JsonResponse
    {
        Referrals::where('id', $id)->update(['is_deleted' => true]);
        return response()->json(['message' => 'Agent removed.']);
    }
}
