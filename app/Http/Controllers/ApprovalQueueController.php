<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Members;
use App\Models\Memberspromo;
use App\Models\ReferralPoint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Helper\MyHelper;
use App\Events\MyEvent;
use App\Mail\SendLoginCredentials;
use Illuminate\Support\Facades\Mail;

class ApprovalQueueController extends Controller{ 

    public function index(){

    	/*
			1 Active
			2 Inactive
			3 For Approval (Admin or F.O)
			4 For Approval (Partner)
			5 For Approval (Referral)
			6 For Approval (Partner-No Promo)
			7
			8
    	*/
        
        $this->params['script'] = '<script src="assets/scripts/queue.event.handlers.js?ver=1.0.3"></script>';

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
		                                        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id); 
		                                        return $item;
		                                    });
        	
    	$this->params['websites'] = Members::select(
									        'members.id',
									        'members.account_no',
									        'members.member_fname',
									        'members.member_lname',
									        'members_promo.id as member_promo_id',
									        'members_promo.member_promo_code',
									        'members_promo.payment_method',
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
	                                        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id); 
	                                        return $item;
	                                    });

		$this->params['mobiles'] = Members::select(
									        'members.id',
									        'members.account_no',
									        'members.member_fname',
									        'members.member_lname',
									        'members_promo.id as member_promo_id',
									        'members_promo.member_promo_code',
									        'members_promo.payment_method',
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
	                                        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id); 
	                                        return $item;
	                                    });

	    $this->params['paids'] = Members::select(
										        'members.id',
										        'members.account_no',
										        'members.member_fname',
										        'members.member_lname',
										        'members.added_by_referral_id',
										        'referrals.referral_code',
										        'referrals.referral_fname',
										        'referrals.referral_lname',
										        'members_promo.id as member_promo_id',
										        'members_promo.member_promo_code',
										        'members_promo.payment_method',
												'members_promo.merchant_reference_id',
												'members_promo.transaction_reference_id',
										        'members_promo.created_at',
										        DB::raw('(SELECT COUNT(*) 
								                  FROM members 
								                  INNER JOIN referrals ON members.added_by_referral_id = referrals.id 
								                  INNER JOIN members_promo ON members.id = members_promo.member_id 
								                  WHERE members.member_status_id = 8 
								                    AND members.is_active = true 
								                    AND members.is_deleted = false) as total_count')
										    )
										    ->join('referrals', 'members.added_by_referral_id', '=', 'referrals.id')
										    ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
										    ->where('members.member_status_id', 8) //For Approval (Paid)
										    ->where('members.is_active', true)
										    ->where('members.is_deleted', false)
										   // ->where('members.added_by_referral_id', '!=', 34)//34 = Referral MIS DEPARTMENT NAMED UNDER WEBSITE
										    ->orderBy('members_promo.created_at', 'desc')
										    ->get()
										    ->map(function ($item) {
		                                        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id); 
		                                        return $item;
		                                    });


	    //LOGS
        MyHelper::log_activity('viewed approval queue', 'Approval Queue Panel');

        return view('pages.member.approval',$this->params);

    }

    public function destroy(Request $request, Members $member)
    {
        
        $update = [
            'is_deleted' => true 
        ];

        $member::where('id', $request->member_id)->update($update);

        //LOGS
        $memInfo = Members::where('id', $request->member_id)->first();

        $content = 'Member\'s name : '. $memInfo->member_fname.' '.$memInfo->member_lname;

        MyHelper::log_activity('remove a pending member', $content);

        return response()->json([
        	'member_id' => $request->member_id,
            'stat'  => 'success',
            'msg'   => 'The member has been successfully deleted!.'
        ]);
    }


    public function update_paid_approval(Request $request, Members $member)
    {
        
        try {
            $decryptedMemberPromoId = Crypt::decrypt($request->member_promo_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $memberPromoInfo = Memberspromo::where('id', $decryptedMemberPromoId)->first(); 

        $update = [
            'member_status_id' => 1,//ACTIVE
        ];

        $member::where('id', $memberPromoInfo->member_id)->update($update);
        
        $memInfo = Members::where('id', $memberPromoInfo->member_id)->first();


        if ($memInfo && $memInfo->added_by_referral_id !== null) {
            ReferralPoint::where('member_id', $memberPromoInfo->member_id)
                ->update([
                    'date_reg' => now()->toDateTimeString(),
                ]);
        }

        Mail::to($memInfo->member_email)
                    //->cc('')
                    ->send(
                        new SendLoginCredentials(
                            $memInfo,
                            public_path('assets/files/terms_and_conditions.pdf')
                        )
                    );
            

        //LOGS
        

        $content = 'Member\'s name : '. $memInfo->member_fname.' '.$memInfo->member_lname;

        MyHelper::log_activity('approved a paid member', $content);

        return response()->json([
        	'member_id' => $memberPromoInfo->member_id,
            'stat'  => 'success',
            'msg'   => 'The member has been successfully approved!.'
        ]);
    }


    public function firepusher(){

        event(new MyEvent($this->getTotalsPusher())); 
    
        return "Event fired!";
    }


    public function getTotals(){

    	$referrals = Members::select(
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
		        DB::raw('(SELECT COALESCE(COUNT(*), 0)
		                  FROM members 
		                  INNER JOIN referrals ON members.added_by_referral_id = referrals.id 
		                  INNER JOIN members_promo ON members.id = members_promo.member_id 
		                  WHERE members.member_status_id = 5 
		                    AND members.is_active = true 
		                    AND members.is_deleted = false) as total_count')
		    )
		    ->join('referrals', 'members.added_by_referral_id', '=', 'referrals.id')
		    ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
		    ->where('members.member_status_id', 5)
		    ->where('members.is_active', true)
		    ->where('members.is_deleted', false)
		    ->where('members.added_by_referral_id', '!=', 34)
		    ->orderBy('members_promo.created_at', 'desc')
		    ->get()
		    ->map(function ($item) {
		        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id);
		        return $item;
		    });

		$websites = Members::select(
		        'members.id',
		        'members.account_no',
		        'members.member_fname',
		        'members.member_lname',
		        'members_promo.id as member_promo_id',
		        'members_promo.member_promo_code',
		        'members_promo.created_at',
		        DB::raw('(SELECT COALESCE(COUNT(*), 0)
		                  FROM members 
		                  INNER JOIN members_promo ON members.id = members_promo.member_id 
		                  WHERE members.member_status_id = 5 
		                    AND members.added_by_referral_id = 34
		                    AND members.is_active = true 
		                    AND members.is_deleted = false) as total_count')
		    )
		    ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
		    ->where('members.member_status_id', 5)
		    ->where('members.is_active', true)
		    ->where('members.is_deleted', false)
		    ->where('members.added_by_referral_id', '=', 34)
		    ->orderBy('members_promo.created_at', 'desc')
		    ->get()
		    ->map(function ($item) {
		        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id);
		        return $item;
		    });

		$mobiles = Members::select(
		        'members.id',
		        'members.account_no',
		        'members.member_fname',
		        'members.member_lname',
		        'members_promo.id as member_promo_id',
		        'members_promo.member_promo_code',
		        'members_promo.created_at',
		        DB::raw('(SELECT COALESCE(COUNT(*), 0)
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
		        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id);
		        return $item;
		    });

		 $paids = Members::select(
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
		                  WHERE members.member_status_id = 8 
		                    AND members.is_active = true 
		                    AND members.is_deleted = false) as total_count')
				    )
				    ->join('referrals', 'members.added_by_referral_id', '=', 'referrals.id')
				    ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
				    ->where('members.member_status_id', 8) //For Approval (Paid)
				    ->where('members.is_active', true)
				    ->where('members.is_deleted', false)
				    ->where('members.added_by_referral_id', '!=', 34)//34 = Referral MIS DEPARTMENT NAMED UNDER WEBSITE
				    ->orderBy('members_promo.created_at', 'desc')
				    ->get()
				    ->map(function ($item) {
                        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id); // add new field
                        return $item;
                    });

		//Combine total_count
		$totalCount = ($referrals[0]->total_count ?? 0) + ($websites[0]->total_count ?? 0) + ($mobiles[0]->total_count ?? 0) + ($paids[0]->total_count ?? 0);

		//$this->params['referrals'] = $referrals;
		//$this->params['websites'] = $websites;
		//$this->params['mobiles'] = $mobiles;
		//$this->params['total_count'] = $totalCount;

		return response()->json([
        	'totalcount' => $totalCount,
            'stat'  => 'success'
        ]);

    }

    public function member_info($memberpromoid){

    	$response = MembersPromo::with('member')
                        ->where('id', $memberpromoid)
                        ->orderBy('id', 'desc')
                        ->first();

		return $response;
    }


    


}