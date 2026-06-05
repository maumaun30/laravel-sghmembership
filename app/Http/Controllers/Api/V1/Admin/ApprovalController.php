<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Events\MyEvent;
use App\Helper\MyHelper;
use App\Http\Controllers\Controller;
use App\Mail\SendLoginCredentials;
use App\Models\Members;
use App\Models\Memberspromo;
use App\Models\ReferralPoint;
use App\Services\MemberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ApprovalController extends Controller
{
    public function __construct(private MemberService $memberService) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => [
                'referrals' => $this->fetchQueue(statusId: 5, type: 'referral'),
                'websites'  => $this->fetchQueue(statusId: 5, type: 'website'),
                'mobiles'   => $this->fetchQueue(statusId: 3, type: 'mobile'),
                'paids'     => $this->fetchQueue(statusId: 8, type: 'paid'),
            ],
        ]);
    }

    public function totals(): JsonResponse
    {
        return response()->json([
            'data' => ['total' => $this->memberService->getTotalsPusher()],
        ]);
    }

    public function markPaid(Request $request, int $id): JsonResponse
    {
        try {
            $memberPromoId = Crypt::decrypt($id);
        } catch (\Exception) {
            // Accept plain int IDs from admin portal (not encrypted)
            $memberPromoId = $id;
        }

        $memberPromo = Memberspromo::findOrFail($memberPromoId);
        $member      = Members::findOrFail($memberPromo->member_id);

        Members::where('id', $member->id)->update(['member_status_id' => 1]);

        if ($member->added_by_referral_id) {
            ReferralPoint::where('member_id', $member->id)
                ->update(['date_reg' => now()->toDateTimeString()]);
        }

        Mail::to($member->member_email)
            ->send(new SendLoginCredentials(
                $member,
                public_path('assets/files/terms_and_conditions.pdf')
            ));

        MyHelper::log_activity('approved a paid member', "Member: {$member->member_fname} {$member->member_lname}");

        // Broadcast updated totals to the admin approval queue page
        event(new MyEvent($this->memberService->getTotalsPusher()));

        return response()->json(['message' => 'Member approved and credentials sent.']);
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->validate(['member_id' => 'required|integer']);

        $member = Members::findOrFail($request->member_id);

        Members::where('id', $member->id)->update(['is_deleted' => true]);

        MyHelper::log_activity('removed a pending member', "Member: {$member->member_fname} {$member->member_lname}");

        return response()->json(['message' => 'Member removed from queue.']);
    }

    public function memberInfo(int $memberPromoId): JsonResponse
    {
        $memberPromo = Memberspromo::with('member')
            ->where('id', $memberPromoId)
            ->firstOrFail();

        return response()->json(['data' => $memberPromo]);
    }

    // ------------------------------------------------------------------

    private function fetchQueue(int $statusId, string $type): array
    {
        $query = Members::select(
            'members.id',
            'members.account_no',
            'members.member_fname',
            'members.member_lname',
            'members_promo.id as member_promo_id',
            'members_promo.member_promo_code',
            'members_promo.payment_method',
            'members_promo.merchant_reference_id',
            'members_promo.transaction_reference_id',
            'members_promo.created_at'
        )
        ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
        ->where('members.member_status_id', $statusId)
        ->where('members.is_active', true)
        ->where('members.is_deleted', false)
        ->orderBy('members_promo.created_at', 'desc');

        if ($type === 'referral' || $type === 'paid') {
            $query->addSelect(
                'referrals.referral_code',
                'referrals.referral_fname',
                'referrals.referral_lname'
            )
            ->join('referrals', 'members.added_by_referral_id', '=', 'referrals.id')
            ->where('members.added_by_referral_id', '!=', 34);
        }

        if ($type === 'website') {
            $query->where('members.added_by_referral_id', 34);
        }

        if ($type === 'mobile') {
            $query->where('members.is_added_by_admin', false);
        }

        return $query->get()
            ->map(fn($item) => array_merge($item->toArray(), [
                'encrypted_member_promo_id' => Crypt::encrypt($item->member_promo_id),
            ]))
            ->toArray();
    }
}
