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
use App\Models\MembersClaimed;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Crypt;

class EditMemberController extends Controller
{

    public function index(Request $request)
    {

        try {
            $decryptedMemberPromoId = Crypt::decrypt($request->m);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }


        $this->params['member_promo_id'] = $request->m;

        $this->params['script'] = '<script src="assets/scripts/editmember.event.handlers.js?ver=1.0.0"></script>';

        $this->params['cards'] = Promos::active()
                                        ->with('duration:id,duration')
                                        ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id']);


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
                                        'b.is_password_changed'
                                    )
                                    ->join('members as b', 'a.member_id', '=', 'b.id')
                                    ->where('a.id', $decryptedMemberPromoId)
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

        $content = 'Member\'s name : '. $memPromo->member->member_fname.' '.$memPromo->member->member_lname;

        MyHelper::log_activity('viewed edit member', $content);

                                   
        return view('pages.member.edit',$this->params);
    }

   public function update(Request $request, Members $member)
    {
        //Validate request
        $request->validate([
            'member_email' => [
                'required',
                'email',
                Rule::unique('members', 'member_email')
                    ->where(fn ($q) => $q->where('is_active', true)
                                        ->where('is_deleted', false))
                    ->ignore($request->member_id, 'id') 
            ],
            'member_fname'   => 'required',
            'member_lname'   => 'required',
            'member_email'   => 'required',
            'member_contactno' => 'required',
            'card_id'        => 'required',
            'card_amount'    => 'required',
        ], [
            'member_fname.required'   => 'The first name is required.',
            'member_lname.required'   => 'The last name is required.',
            'member_email.required'   => 'The email is required.',
            'member_contactno.required' => 'The contact number is required.',
            'card_id.required'        => 'The card is required.',
            'card_amount.required'    => 'The amount is required.',
        ]);

        //Decrypt promo ID
        try {
            $decryptedMemberPromoId = Crypt::decrypt($request->member_promo_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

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
            $member_id = $request->member_id;

            //Get current promo
            $memberPromoInfo = MembersPromo::find($decryptedMemberPromoId);

            $is_it_new = 'no';

            if ($memberPromoInfo && $memberPromoInfo->promo_id != $request->card_id) {

                // Get all privileges under this promo
                $memberPrivileges = Memberslop::where('member_promo_id', $decryptedMemberPromoId)
                                    ->pluck('id'); 

                // Check if at least one of those privileges has been claimed
                $hasClaimed = MembersClaimed::whereIn('member_lop_id', $memberPrivileges)->exists();

                if ($hasClaimed) {
                    // Already claimed, stop here
                    return [
                        'stat' => 'error',
                        'msg'  => 'This member has already claimed a privilege with this membership card.',
                    ];
                }

                // Update promo if different
                $this->updateMemberPromo($decryptedMemberPromoId, $member_id, $request->card_id);

                $is_it_new = 'yes';
            }

            if($memberPromoInfo->is_paid == false){

                $is_it_new = 'unpaid';
            }


            //Log changes
            //$this->logUpdate($member_id);

            //LOGS
            $memPromo = MembersPromo::with('member')
                        ->where('id', $decryptedMemberPromoId)
                        ->orderBy('id', 'desc')
                        ->first();

            $content = 'Member\'s name : '. $memPromo->member->member_fname.' '.$memPromo->member->member_lname;

            MyHelper::log_activity('updated member\'s info', $content);

            DB::commit();

            return [
                'stat'            => 'success',
                'msg'             => 'The member has been successfully updated.',
                'member_promo_id' => $request->member_promo_id,
                'newordonothing'  => $is_it_new,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['stat' => 'error', 'msg' => 'Failed to update member. '.$e->getMessage()];
        }
    }

    /**
     * Update Member Promo and Privileges
     */
    private function updateMemberPromo($memberPromoId, $memberId, $cardId)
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
        ->where('promos.id', $cardId)
        ->firstOrFail();

        //Update member promo
        MembersPromo::where('id', $memberPromoId)->update([
            'member_id'           => $memberId,
            'promo_id'            => $cardId,
            'member_promo_code'   => $promo->promo_code,
            'member_promo_amount' => $promo->promo_amount,
            'member_duration_id'  => $promo->duration_id,
            'member_promo_image'  => $promo->promo_image,
            'membership_status_id'    => 3, //Pending Payment
            'date_reg'            => null,
            'date_exp'            => null,
            'or_number'           => null,
            'or_image'            => null,
            'is_paid'             => false, 
            'payment_date'        => null,
            'payment_method'      => null,
        ]);

        //Reset related records
        Memberstop::where('member_promo_id', $memberPromoId)->delete();
        Memberslop::where('member_promo_id', $memberPromoId)->delete();
        Memberslopimages::where('member_promo_id', $memberPromoId)->delete();

        //Add new privileges
        $types = TypeOfPrivilege::where('promo_id', $cardId)
                    ->where('is_active', true)
                    ->where('is_deleted', false)
                    ->get();

        foreach ($types as $top) {
            $memberTop = Memberstop::create([
                'promo_id'                       => $cardId,
                'member_promo_id'                => $memberPromoId,
                'top_id'                         => $top->id,
                'member_type_of_privilege'       => $top->type_of_privilege,
                'member_type_of_privilege_image' => $top->type_of_privilege_image,
                'member_type_of_privilege_desc'  => $top->type_of_privilege_desc,
            ]);

            $privileges = ListsOfPrivileges::where('promo_id', $cardId)
                            ->where('top_id', $top->id)
                            ->where('is_active', true)
                            ->where('is_deleted', false)
                            ->get();

            foreach ($privileges as $lop) {
                $memberLop = Memberslop::create([
                    'promo_id'                => $cardId,
                    'top_id'                  => $lop->top_id,
                    'lop_id'                  => $lop->id,
                    'member_promo_id'         => $memberPromoId,
                    'member_top_id'           => $memberTop->id,
                    'member_partner_id'       => $lop->partner_id,
                    'member_privilege_name'   => $lop->privilege_name,
                    'member_lop_description'  => $lop->lop_description,
                    'member_is_once_used'     => $lop->is_once_used,
                    'member_number_of_usage'  => $lop->number_of_usage,
                ]);

                $images = ListsOfPrivilegesImage::where('promo_id', $cardId)
                            ->where('lop_id', $lop->id)
                            ->get();

                foreach ($images as $lopimg) {
                    Memberslopimages::create([
                        'promo_id'               => $cardId,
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
    }

    /**
     * Log update activity
     */
    private function logUpdate($memberId)
    {
        $user = Auth::user();
        $member = Members::findOrFail($memberId);

        Logs::create([
            'user_id'      => $user->id,
            'date_created' => now(),
            'logs'         => "{$user->user_fname} {$user->user_lname} updated a member's record",
            'content_logs' => "Member's name: {$member->member_fname} {$member->member_lname}",
        ]);
    }



}
