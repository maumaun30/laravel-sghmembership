<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Memberslop;
use App\Models\Memberspromo;
use App\Models\Members;
use App\Models\Promos;
use App\Models\ReferralPoint;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Mail\SendLoginCredentials;
use Illuminate\Support\Facades\Mail;

class ViewMemberController extends Controller{ 


    public function index(Request $request){
        
    	try {
            $decryptedMemberPromoId = Crypt::decrypt($request->m);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $this->params['script'] = '<script src="assets/scripts/viewmember.event.handlers.js?ver=1.0.0"></script>';

        $this->params['encryptedMemberPromoId'] = $request->m;
        $this->params['descriptions'] = Memberslop::with([
									        'memberPromo' => fn($q) => $q->with([
									            'member:id,account_no,member_fname,member_lname,member_address,member_email,member_contactno' // only select needed columns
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

    	//return $decryptedMemberPromoId;
    	//return false;
        return view('pages.member.view',$this->params);

    }

    public function update_payment(Request $request){


        //return "send email";
        //return false;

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

	    	// Generate unique account number
	        do {
	            $accountNo = sprintf('%09d', MyHelper::getRandomNumbers(9));
	            $exists = Members::where('account_no', $accountNo)->exists();
	        } while ($exists);


	        $update_member = [
	            'account_no' => $accountNo,
                'member_status_id' => 1, //active
	        ];

	        Members::where('id', $memberPromo->member_id)->update($update_member);

	        // Get selected promo details
            $promonewmember = Memberspromo::select(
                            'members_promo.id',
                            'members_promo.member_promo_code',
                            'members_promo.member_promo_amount',
                            'members_promo.member_promo_image',
                            'members_promo.member_duration_id',
                            'durations.duration'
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
                'payment_date' => now()->toDateString(),
                'is_paid' => true,
                'payment_method' => $request->payment_method,
	        ];

	        Memberspromo::where('id', $decryptedMemberPromoId)->update($update_member_promo);

            

            //APPROVAL QUEUE (REFERRAL)
            $member = Members::select('id', 'added_by_referral_id')
                ->where('id', $memberPromo->member_id)
                ->first();

            if ($member && $member->added_by_referral_id !== null) {
                ReferralPoint::where('member_id', $memberPromo->member_id)
                    ->update([
                        'date_reg' => now()->toDateTimeString(),
                    ]);
            }


            //LOGS
            $card = Promos::where('id', $memberPromo->promo_id)->first();
            $memInfo = Members::where('id', $memberPromo->member_id)->first();

            $content = 'Member\'s name : '. $memInfo->member_fname.' '.$memInfo->member_lname.' <br>Membership Card : '.$card->promo_code.' <br>Payment Status : Paid';

            MyHelper::log_activity('completed the transaction', $content);

            /* WORKING REMOVE COMMENTS */
            Mail::to($memInfo->member_email)
                    //->cc('')
                    ->send(
                        new SendLoginCredentials(
                            $memInfo,
                            public_path('assets/files/terms_and_conditions.pdf')
                        )
                    );
            


	        DB::commit();

            return [
                'member_promo_id' => $request->member_promo_id,
                'stat'      => 'success',
                'msg'       => 'The payment has been successfully completed.',
            ];

        } catch (Exception $e) {

            DB::rollBack();

            return [
                'stat' => 'error',
                'msg'  => 'Failed to update payment. '.$e->getMessage()
            ];
        }

    }

    public function upload(Request $request)
    {
        $allowed = ['png', 'jpg', 'jpeg', 'bmp'];
        $directory = 'assets/images/or_no/';

        if ($request->hasFile('file_upload_attachment')) {
            $files = $request->file('file_upload_attachment');

            foreach ($files as $file) {
                $extension = strtolower($file->getClientOriginalExtension());

                // validate extension
                if (!in_array($extension, $allowed)) {
                    return response()->json([
                        'title' => 'Error!',
                        'stat'  => 'error',
                        'msg'   => 'Invalid file type.'
                    ], 400);
                }


                $serverFileName = uniqid() . '.' . $extension;

                $file->move(public_path($directory), $serverFileName);

                $filePath = $directory . $serverFileName;

                return response()->json([
                    'title' => 'Success!',
                    'stat'  => 'success',
                    'msg'   => 'Image successfully uploaded.',
                    'path'  => $filePath 
                ]);
            }
        }

        return response()->json([
            'title' => 'Error!',
            'stat'  => 'error',
            'msg'   => 'No image uploaded.'
        ], 400);
    }


}