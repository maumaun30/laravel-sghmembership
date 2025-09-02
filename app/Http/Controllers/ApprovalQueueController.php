<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Members;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class ApprovalQueueController extends Controller{ 

    public function index(){

    	/*
			1 Active
			2 Inactive
			3 For Approval (Admin or F.O)
			4 For Approval (Partner)
			5 For Approval (Referral)
			6 For Approval (Partner-No Promo)

    	*/
        
        $this->params['script'] = '<script src="assets/scripts/queue.event.handlers.js?ver=1.0.0"></script>';

        $this->params['referrals'] = Members::select(
										        'members.id',
										        'members.account_no',
										        'members.member_fname',
										        'members.member_lname',
										        'referrals.referral_code',
										        'referrals.referral_fname',
										        'referrals.referral_lname',
										        'members_promo.id as member_promo_id',
										        'members_promo.member_promo_code',
										        'members_promo.created_at',
										        DB::raw('(SELECT COUNT(*) 
								                  FROM members 
								                  INNER JOIN referrals ON members.added_by_referral_id = referrals.id 
								                  INNER JOIN members_promo ON members.id = members_promo.member_id 
								                  WHERE members.member_status_id = 5 
								                    AND members.is_active = true 
								                    AND members.is_deleted = false) as total_count')
										    )
										    ->join('referrals', 'members.added_by_referral_id', '=', 'referrals.id')
										    ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
										    ->where('members.member_status_id', 5) //For Approval (Referral)
										    ->where('members.is_active', true)
										    ->where('members.is_deleted', false)
										    ->where('members.added_by_referral_id', '!=', 34)//34 = Referral MIS DEPARTMENT NAMED UNDER WEBSITE
										    ->orderBy('members_promo.created_at', 'desc')
										    ->get()
										    ->map(function ($item) {
		                                        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id); // add new field
		                                        return $item;
		                                    });
        	
    	$this->params['websites'] = Members::select(
									        'members.id',
									        'members.account_no',
									        'members.member_fname',
									        'members.member_lname',
									        'members_promo.id as member_promo_id',
									        'members_promo.member_promo_code',
									        'members_promo.created_at',
									        DB::raw('(SELECT COUNT(*) 
								                  FROM members 
								                  INNER JOIN members_promo ON members.id = members_promo.member_id 
								                  WHERE members.member_status_id = 5 
								                  	AND members.added_by_referral_id = 34
								                    AND members.is_active = true 
								                    AND members.is_deleted = false) as total_count')
									    )
									    ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
									    ->where('members.member_status_id', 5) //For Approval (Referral)
									    ->where('members.is_active', true)
									    ->where('members.is_deleted', false)
									    ->where('members.added_by_referral_id', '=', 34)
									    ->orderBy('members_promo.created_at', 'desc')
									    ->get()
									    ->map(function ($item) {
	                                        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id); // add new field
	                                        return $item;
	                                    });

		$this->params['mobiles'] = Members::select(
									        'members.id',
									        'members.account_no',
									        'members.member_fname',
									        'members.member_lname',
									        'members_promo.id as member_promo_id',
									        'members_promo.member_promo_code',
									        'members_promo.created_at',

									        DB::raw('(SELECT COUNT(*) 
								                  FROM members 
								                  INNER JOIN members_promo ON members.id = members_promo.member_id 
								                  WHERE members.member_status_id = 3 
								                  	AND members.is_added_by_admin = false
								                    AND members.is_active = true 
								                    AND members.is_deleted = false) as total_count')
									    )
									    ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
									    ->where('members.member_status_id', 3) 
									    ->where('members.is_added_by_admin', false)
									    ->where('members.is_active', true)
									    ->where('members.is_deleted', false)
									    ->orderBy('members_promo.created_at', 'desc')
									    ->get()
									    ->map(function ($item) {
	                                        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id); // add new field
	                                        return $item;
	                                    });

        return view('pages.member.approval',$this->params);

    }

    public function destroy(Request $request, Members $member)
    {
        
        $update = [
            'is_deleted' => true 
        ];

        $member::where('id', $request->member_id)->update($update);

        return response()->json([
        	'member_id' => $request->member_id,
            'stat'  => 'success',
            'msg'   => 'The member has been successfully deleted!.'
        ]);
    }


}