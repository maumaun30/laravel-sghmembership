<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Members;
use App\Models\Logs;
use App\Models\User;
use App\Models\Promos;
use App\Models\Memberspromo;
use App\Models\TypeOfPrivilege;
use App\Models\Memberstop;
use App\Models\ListsOfPrivileges;
use App\Models\Memberslop;
use App\Models\ListsOfPrivilegesImage;
use App\Models\Memberslopimages;
use App\Models\ReferralPoint;
use App\Models\CardPoints;
use App\Models\Referrals;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Crypt;

class RenewMembershipController extends Controller
{

    public function index(Request $request)
    {

        try {
            $decryptedMemberPromoId = Crypt::decrypt($request->m);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $this->params['script'] = '<script src="assets/scripts/renewmembership.event.handlers.js?ver=1.0.0"></script>';

        $this->params['cards'] = Promos::active()
                                        ->with('duration:id,duration')
                                        ->where('is_status', true) //active
                                        ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id']);



        $memberPromo = Memberspromo::where('id', $decryptedMemberPromoId)->first();

        $getInfo = MembersPromo::where('member_id', $memberPromo->member_id)
                                ->where('is_paid', false)
                                ->orderBy('id', 'desc')
                                ->first();

        $this->params['member_promo_id'] = $request->m;
        $this->params['old_member_promo_id'] = $decryptedMemberPromoId;
        $this->params['new_member_promo_id'] = $getInfo->id ?? $decryptedMemberPromoId; 
        $this->params['encrypted_new_member_promo_id'] = Crypt::encrypt($getInfo->id ?? $decryptedMemberPromoId);

        $this->params['info'] = DB::table('members_promo as a')
                                    ->select(
                                        'a.id', //member_promo_id
                                        'a.member_id',
                                        'a.promo_id',
                                        'a.is_expired',
                                        'a.member_promo_code',
                                        'a.member_promo_amount',
                                        'b.account_no',
                                        'b.member_fname',
                                        'b.member_mname',
                                        'b.member_lname',
                                        'b.member_address',
                                        'b.member_email',
                                        'b.member_contactno',
                                        'b.member_username',
                                        'b.is_password_changed',
                                        'b.added_by_referral_id',
                                        'c.referral_code'
                                    )
                                    ->join('members as b', 'a.member_id', '=', 'b.id')
                                    ->leftJoin('referrals as c', 'b.added_by_referral_id', '=', 'c.id')
                                    ->where('a.id', $getInfo->id ?? $decryptedMemberPromoId) //member_promo_id
                                    ->get()
                                    ->map(function ($item) {
                                        $item->encrypted_member_promo_id = Crypt::encrypt($item->id);
                                        return $item;
                                    });

        //LOGS
        $memPromo = MembersPromo::with('member')
                    ->where('id', $decryptedMemberPromoId)
                    ->orderBy('id', 'desc')
                    ->first();

        $content = 'Member\'s name : '. $memPromo->member->member_fname.' '.$memPromo->member->member_lname.' <br>Card Account Number : '.$memPromo->member->account_no;

        MyHelper::log_activity('viewed renew membership', $content);
                                   
        return view('pages.membership.renew',$this->params);
    }

    public function renew(Request $request, Members $member)
    {
        //Validate input
        $request->validate([
            /*'member_email' => [
                'required',
                'email',
                Rule::unique('members', 'member_email')
                    ->where(fn ($q) => $q->where('is_active', true)
                                        ->where('is_deleted', false)),
            ],*/
            'member_fname'    => 'required',
            'member_lname'    => 'required',
            'member_email'    => 'required',
            'member_contactno'=> 'required',
            'card_id'         => 'required',
            'card_amount'     => 'required',
        ], [
            'member_fname.required'    => 'The first name is required.',
            'member_lname.required'    => 'The last name is required.',
            'member_email.required'    => 'The email is required.',
            'member_contactno.required'=> 'The contact number is required.',
            'card_id.required'         => 'The card is required.',
            'card_amount.required'     => 'The amount is required.',
        ]);

        DB::beginTransaction();
        try {

            //Prepare update data
            $update = [
                'member_fname'    => $request->member_fname,
                'member_mname'    => $request->member_mname,
                'member_lname'    => $request->member_lname,
                'member_address'  => $request->member_address,
                'member_email'    => $request->member_email,
                'member_contactno'=> $request->member_contactno,
                'member_username' => $request->member_username,
            ];

            //Handle password update if provided
            if ($request->memberpassword || $request->c_memberpassword) {
                if ($request->memberpassword !== $request->c_memberpassword) {
                    return ['stat' => 'error', 'msg' => 'Password does not match'];
                }
                $update['password']    = bcrypt($request->memberpassword);
                $update['member_password'] = $request->memberpassword;
            }

            //Update member
            $member::where('id', $request->member_id)->update($update);
            $memberId = $request->member_id;

            /*
            $getMember = Members::select('id', 'added_by_referral_id')
                ->where('id', $memberId)
                ->first();

            $cardpoints = CardPoints::where('promo_id', $request->card_id)->where('description', 'Employee')->first();


            $refpts = new ReferralPoint;
            $refpts->referral_id = $getMember->added_by_referral_id;
            $refpts->member_id = $memberId;
            $refpts->promo_id = $request->card_id;
            $refpts->points = $cardpoints->points;
            $refpts->save();*/


            //Attach promo + privileges
            $encryptedMemberPromoId = $this->assignPromoToMember($memberId, $request->card_id);

            //Log activity
            //$this->logAction(Auth::id(), $memberId, "added a new member");

            //LOGS
            $memInfo = Members::where('id', $request->member_id)->first();

            $content = 'Member\'s name : '. $memInfo->member_fname.' '.$memInfo->member_lname.'<br> Status : Pending';

            MyHelper::log_activity('prepared to renew an expired membership', $content);

            DB::commit();

            return [
                'stat'            => 'success',
                'msg'             => 'Membership updated for renewal — proceed to payment.',
                'member_promo_id' => $encryptedMemberPromoId,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['stat' => 'error', 'msg' => 'Failed to renew member. '.$e->getMessage()];
        }
    }

    /**
     * Assign promo + privileges to a new member
     */
    private function assignPromoToMember($memberId, $promoId)
    {
        $promo = Promos::select(
            'promos.id',
            'promos.promo_code',
            'promos.promo_amount',
            'promos.promo_image',
            'promos.duration_id',
            'durations.duration'
        )
        ->join('durations', 'promos.duration_id', '=', 'durations.id')
        ->where('promos.is_active', true)
        ->where('promos.is_deleted', false)
        ->where('promos.id', $promoId)
        ->firstOrFail();

        //Create member promo
        $memberPromo = Memberspromo::create([
            'member_id'           => $memberId,
            'promo_id'            => $promoId,
            'member_promo_code'   => $promo->promo_code,
            'member_promo_amount' => $promo->promo_amount,
            'member_duration_id'  => $promo->duration_id,
            'member_promo_image'  => $promo->promo_image
        ]);

        $memberPromoId = $memberPromo->id;

        //Add privilege types
        $types = TypeOfPrivilege::where('promo_id', $promoId)
                    ->where('is_active', true)
                    ->where('is_deleted', false)
                    ->get();

        foreach ($types as $top) {
            $memberTop = Memberstop::create([
                'promo_id'                       => $promoId,
                'member_promo_id'                => $memberPromoId,
                'top_id'                         => $top->id,
                'member_type_of_privilege'       => $top->type_of_privilege,
                'member_type_of_privilege_image' => $top->type_of_privilege_image,
                'member_type_of_privilege_desc'  => $top->type_of_privilege_desc,
            ]);

            //Add privileges under this type
            $privileges = ListsOfPrivileges::where('promo_id', $promoId)
                            ->where('top_id', $top->id)
                            ->where('is_active', true)
                            ->where('is_deleted', false)
                            ->get();

            foreach ($privileges as $lop) {
                $memberLop = Memberslop::create([
                    'promo_id'               => $promoId,
                    'top_id'                 => $lop->top_id,
                    'lop_id'                 => $lop->id,
                    'member_promo_id'        => $memberPromoId,
                    'member_top_id'          => $memberTop->id,
                    'member_partner_id'      => $lop->partner_id,
                    'member_privilege_name'  => $lop->privilege_name,
                    'member_lop_description' => $lop->lop_description,
                    'member_is_once_used'    => $lop->is_once_used,
                    'member_number_of_usage' => $lop->number_of_usage,
                ]);

                //Add privilege images
                $images = ListsOfPrivilegesImage::where('promo_id', $promoId)
                            ->where('lop_id', $lop->id)
                            ->get();

                foreach ($images as $lopimg) {
                    Memberslopimages::create([
                        'promo_id'               => $promoId,
                        'top_id'                 => $lop->top_id,
                        'lop_id'                 => $lop->id,
                        'member_promo_id'        => $memberPromoId,
                        'member_top_id'          => $memberTop->id,
                        'member_lop_id'          => $memberLop->id,
                        'member_privilege_photo' => $lopimg->privilege_photo,
                        'member_is_cover_photo'  => $lopimg->is_cover_photo,
                    ]);
                }
            }
        }

        return Crypt::encrypt($memberPromoId);
    }

    /**
     * Write activity logs
     */
    private function logAction($userId, $memberId, $action)
    {
        $user   = User::findOrFail($userId);
        $member = Members::findOrFail($memberId);

        Logs::create([
            'user_id'      => $userId,
            'date_created' => now(),
            'logs'         => "{$user->user_fname} {$user->user_lname} {$action}",
            'content_logs' => "Member's name: {$member->member_fname} {$member->member_lname}",
        ]);
    }



}
