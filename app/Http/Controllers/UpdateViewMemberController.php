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
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Crypt;

class UpdateViewMemberController extends Controller{ 


    public function index(Request $request){
        
    	try {
            $decryptedMemberPromoId = Crypt::decrypt($request->m);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $this->params['script'] = '<script src="assets/scripts/updateviewmember.event.handlers.js?ver=1.0.0"></script>';

        $this->params['encryptedMemberPromoId'] = $request->m;
        $this->params['descriptions'] = Memberslop::with([
									        'memberPromo' => fn($q) => $q->with([
									            'member:id,account_no,member_fname,member_lname,member_address,member_email,member_contactno'
									        ]),
									        'typeOfMemberPrivilege',
									        'coverMemberImage',
									        'access.role',
									    ])
	
									    ->where('member_promo_id', $decryptedMemberPromoId)
									    ->orderBy('member_top_id', 'asc')
									    ->get([
									        'id',
									        'member_promo_id',
									        'member_top_id',
									        'member_privilege_name',
									        'member_partner_id',
									        'member_lop_description',
									        'member_is_once_used',
									        'member_number_of_usage',
									    ]);

		//LOGS
        $memPromo = MembersPromo::with('member')
                    ->where('id', $decryptedMemberPromoId)
                    ->orderBy('id', 'desc')
                    ->first();

        $content = 'Member\'s name : '. $memPromo->member->member_fname.' '.$memPromo->member->member_lname;

        MyHelper::log_activity('viewed member\'s summary', $content);


        return view('pages.member.updateview',$this->params);

    }

    public function update_payment(Request $request){


    	try {
            $decryptedMemberPromoId = Crypt::decrypt($request->member_promo_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $request->validate([
		    'or_number' => 'required|string',
		    'or_image' => [
		        'required',
		        'string',
		        function ($attribute, $value, $fail) {
		            if ($value === 'assets/images/default/default-img.jpg') {
		                $fail('Please upload an image.');
		            }
		        },
		    ],
		], [
		    'or_image.required' => 'Please upload an image.',
		    //'or_image.image' => 'The file must be an image.',
		    //'or_image.mimes' => 'Allowed image types: jpeg, png, jpg, gif, webp.',
		    //'or_image.max' => 'Image size should not exceed 2MB.',
		    'or_number.required' => 'The receipt number is required.',
		]);

        $memberPromo = Memberspromo::where('id', $decryptedMemberPromoId)->first();

    	DB::beginTransaction();

        try {


	        do {
	            $accountNo = sprintf('%09d', MyHelper::getRandomNumbers(9));
	            $exists = Members::where('account_no', $accountNo)->exists();
	        } while ($exists);

	        $accountNoValue = $request->account_no == '' || $request->account_no == null ? $accountNo : $request->account_no; //($request->filled('account_no') && $request->account_no != $accountNo) ? $request->account_no : '';
	        
	        $update_member = [
	            'account_no' => $accountNoValue,
	            'member_status_id' => 1,//Active
	        ];

	        Members::where('id', $memberPromo->member_id)->update($update_member);

	        // Get selected promo details
            $promonewmember = Memberspromo::select(
                            'members_promo.id',
                            'members_promo.member_promo_code',
                            'members_promo.member_promo_amount',
                            'members_promo.member_promo_image',
                            'members_promo.member_duration_id',
                            'durations.duration',
                            'members_promo.promo_id',
                        )
                        ->join('durations', 'members_promo.member_duration_id', '=', 'durations.id')
                        ->where('members_promo.id', $decryptedMemberPromoId)
                        ->first();

	        $update_member_promo = [
	            'or_number' => $request->or_number,
	            'or_image' => $request->or_image,
	            'membership_status_id' => 1,//NEW
	            'date_reg' => now()->toDateString(),
	            'date_exp' => \Carbon\Carbon::now()->add(\Carbon\CarbonInterval::createFromDateString($promonewmember->duration))->toDateString(), //now()->addDays($promonewmember->duration)->toDateString(),
	            'is_paid' => true,
	            'payment_date' => now()->toDateString(),
	            'payment_method' => $request->payment_method,
	        ];

	        Memberspromo::where('id', $decryptedMemberPromoId)->update($update_member_promo);



	        $getMember = Members::select('id', 'added_by_referral_id')
                ->where('id', $memberPromo->member_id)
                ->first();

            $cardpoints = CardPoints::where('promo_id', $promonewmember->promo_id)->where('description', 'Employee')->first();

            //RENEW (WITH REFERRAL) PLUS POINTS
            $refpts = new ReferralPoint;
            $refpts->referral_id = $getMember->added_by_referral_id;
            $refpts->member_id = $memberPromo->member_id;
            $refpts->promo_id = $promonewmember->promo_id;
            $refpts->points = $cardpoints->points;
            $refpts->date_reg = now()->toDateTimeString();
            $refpts->save();

            /*
            if ($getMember && $getMember->added_by_referral_id !== null) {
                ReferralPoint::where('member_id', $memberPromo->member_id)
                    ->update([
                        'date_reg' => now()->toDateTimeString(),
                    ]);
            }*/


	        //LOGS
	        $memPromo = MembersPromo::with('member')
	                    ->where('id', $decryptedMemberPromoId)
	                    ->orderBy('id', 'desc')
	                    ->first();

	        $content = 'Member\'s name : '. $memPromo->member->member_fname.' '.$memPromo->member->member_lname.' <br>Card Account Number : '.$memPromo->member->account_no.' <br>Payment Status : Paid';

	        MyHelper::log_activity('completed the transaction', $content);

	        DB::commit();

            return [
            	'member_promo_id' => $request->member_promo_id,
                'stat'      => 'success',
                'msg'       => 'The payment has been successfully updated.',
            ];

        } catch (Exception $e) {

            DB::rollBack();

            return [
                'stat' => 'error',
                'msg'  => 'Failed to update payment. '.$e->getMessage()
            ];
        }

    }

}