<?php

namespace App\Http\Controllers\Api\V1\Staff;

use App\Http\Controllers\Controller;
use App\Models\Members;
use App\Models\Memberspromo;
use App\Models\Memberslop;
use App\Models\Settings;
use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/// Staff/merchant QR scanning. Decodes a customer's rotating membership token
/// or a 5-minute privilege-claim token, validates it server-side, and returns
/// the member context needed to record a transaction.
class ScanController extends Controller
{
    /// POST /api/v1/scan/lookup { qr_payload }
    public function lookup(Request $request): JsonResponse
    {
        abort_unless($request->user() instanceof User, 403, 'Staff access only.');

        $request->validate(['qr_payload' => 'required|string']);

        // Decode + verify the signed token (same secret/alg as QrController).
        try {
            $decoded = (array) JWT::decode(
                $request->qr_payload,
                new Key(config('app.key'), 'HS256'),
            );
        } catch (\Firebase\JWT\ExpiredException) {
            return response()->json(['message' => 'This code has expired. Ask the member to refresh.'], 422);
        } catch (\Throwable) {
            return response()->json(['message' => 'Invalid QR code.'], 422);
        }

        $memberId = $decoded['member_id'] ?? null;
        abort_unless($memberId, 422, 'Invalid QR code.');

        $member = Members::where('id', $memberId)->where('is_active', true)->where('is_deleted', false)->first();
        abort_unless($member, 404, 'Member not found.');

        // A claim token pins a specific privilege; a membership token lets staff pick.
        $claimPrivilegeId = $decoded['privilege_id'] ?? null;

        return response()->json(['data' => $this->buildContext($member, $claimPrivilegeId)]);
    }

    /// GET /api/v1/scan/members?search= — manual fallback when a QR won't scan.
    /// Matches name, account number, contact number, or email.
    public function search(Request $request): JsonResponse
    {
        abort_unless($request->user() instanceof User, 403, 'Staff access only.');

        $term = trim((string) $request->query('search', ''));
        if (strlen($term) < 2) {
            return response()->json(['data' => []]);
        }

        $like = '%' . $term . '%';
        $members = Members::query()
            ->where('is_active', true)
            ->where('is_deleted', false)
            ->where(function ($q) use ($like) {
                $q->whereRaw("CONCAT(member_fname, ' ', member_lname) LIKE ?", [$like])
                    ->orWhere('account_no', 'like', $like)
                    ->orWhere('member_contactno', 'like', $like)
                    ->orWhere('member_email', 'like', $like);
            })
            ->orderBy('member_fname')
            ->limit(25)
            ->get();

        $rows = $members->map(function (Members $m) {
            $promo = $this->activePromo($m->id);
            return [
                'id'         => $m->id,
                'name'       => trim("{$m->member_fname} {$m->member_lname}"),
                'account_no' => $m->account_no,
                'contact_no' => $m->member_contactno,
                'tier'       => $promo ? optional($promo->promo)->promo_code : null,
                'points'     => $this->memberPoints($m->id),
                'has_card'   => (bool) $promo,
            ];
        });

        return response()->json(['data' => $rows]);
    }

    /// GET /api/v1/scan/members/{id} — full transaction context for a member
    /// chosen from the manual lookup list (same shape as a membership scan).
    public function member(Request $request, int $id): JsonResponse
    {
        abort_unless($request->user() instanceof User, 403, 'Staff access only.');

        $member = Members::where('id', $id)->where('is_active', true)->where('is_deleted', false)->first();
        abort_unless($member, 404, 'Member not found.');

        return response()->json(['data' => $this->buildContext($member)]);
    }

    /// Shared payload builder for both QR scans and manual lookups.
    private function buildContext(Members $member, ?int $claimPrivilegeId = null): array
    {
        $promo = $this->activePromo($member->id);

        $payload = [
            'member' => [
                'id'              => $member->id,
                'name'            => trim("{$member->member_fname} {$member->member_lname}"),
                'account_no'      => $member->account_no,
                'tier'            => $promo ? optional($promo->promo)->promo_code : null,
                'points'          => $this->memberPoints($member->id),
                'member_promo_id' => $promo?->id,
                'every_spent'     => (int) (Settings::first()?->every_spent ?? 100),
            ],
        ];

        if ($claimPrivilegeId !== null) {
            $priv = Memberslop::find($claimPrivilegeId);
            $payload['type'] = 'claim';
            $payload['privilege'] = $priv ? [
                'id'   => $priv->id,
                'name' => $priv->member_privilege_name,
            ] : null;
        } else {
            $payload['type'] = 'member';
            $payload['privileges'] = $promo
                ? Memberslop::where('member_promo_id', $promo->id)
                    ->orderBy('member_top_id')
                    ->get(['id', 'member_privilege_name as name'])
                : [];
        }

        return $payload;
    }

    private function activePromo(int $memberId): ?Memberspromo
    {
        return Memberspromo::where('member_id', $memberId)
            ->where('is_paid', true)
            ->where('is_expired', false)
            ->orderByDesc('id')
            ->first();
    }

    private function memberPoints(int $memberId): int
    {
        return (int) DB::table('members_claimed')
            ->join('members_promo', 'members_promo.id', '=', 'members_claimed.member_promo_id')
            ->where('members_claimed.member_id', $memberId)
            ->where('members_promo.is_expired', false)
            ->sum('members_claimed.points_earned');
    }
}
