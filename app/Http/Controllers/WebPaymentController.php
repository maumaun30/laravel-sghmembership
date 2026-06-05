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
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Crypt;
use App\Events\MyEvent;
use App\Services\MemberService;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class WebPaymentController extends Controller{ 


    protected $memberService;

    public function __construct(MemberService $memberService)
    {
        $this->memberService = $memberService;
    }

    public function index(Request $request){

    	$this->params['script'] = '<script src="assets/scripts/webpayment.event.handlers.js?ver=1.6.1"></script>';

        $this->params['optionskeys'] = $this->generateUniqueOptionKeys();

        $this->params['member_promo_id'] = $request->m;
        
        
        try {
            $decryptedMemberPromoId = Crypt::decrypt($request->m);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }
        
        $this->params['memberPromoInfo'] = Memberspromo::where('id', $decryptedMemberPromoId)->first(); 
        
       	return view('webpayment',$this->params);

    }

    public function update_status(Members $member, Request $request){

        try {
            $decryptedMemberPromoId = Crypt::decrypt($request->member_promo_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $memberPromoInfo = Memberspromo::where('id', $decryptedMemberPromoId)->first(); 

        $update = [
            'member_status_id' => 5,
        ];

        $member::where('id', $memberPromoInfo->member_id)->update($update);


        //Pusher
        $total = $this->memberService->getTotalsPusher();
        event(new MyEvent($total));

        $response['stat'] = 'success';

        return $response;
    }


    public function generateUniqueOptionKeys(){

        $curl = curl_init();
    
        curl_setopt_array($curl, array(
            CURLOPT_URL => env('ALT_PAY_URL').'/options',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Authorization: '.env('ALT_PAY_BEARER_TOKEN'),
                'Content-Type: application/json'
            ) ,
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        
        $data = json_decode($response, true);

        return $data;

    }

    public function generateUniqueMerchantReferenceId($length = 21){

        do {
            $code = strtoupper(Str::random($length));
        } while (Memberspromo::where('merchant_reference_id', $code)->exists());

        return $code;
    }


    public function checkout(Request $request){
        
        $merchant_reference_id = $this->generateUniqueMerchantReferenceId();
        

        try {
            $decryptedMemberPromoId = Crypt::decrypt($request->member_promo_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
            return false;
        }

        $memberPromoInfo = Memberspromo::where('id', $decryptedMemberPromoId)->first(); 

        $memberInfo = DB::table('members as a')
                        ->select(
                            'a.*',
                            'b.name as country_name',
                            'b.iso2 as country_code',
                            'c.name as province_name',
                            'd.name as city_name'
                        )
                        ->leftJoin('countries as b', 'a.country_id', '=', 'b.id')
                        ->leftJoin('states as c', 'a.province_id', '=', 'c.id')
                        ->leftJoin('cities as d', 'a.city_id', '=', 'd.id')
                        ->where('a.id', $memberPromoInfo->member_id)
                        ->first();

        
        $promoInfo = Promos::where('id', $memberPromoInfo->promo_id)->first(); 



        $description = 'Payment for ' . $promoInfo->promo_code;


        $payloadData = [
            "data" => [
                "customer" => [
                    "first_name" => $memberInfo->member_fname,
                    "last_name" => $memberInfo->member_lname,
                    "billing_address" => [
                        "line1" => $memberInfo->member_address,
                        "line2" => "",
                        "city_municipality" => $memberInfo->city_name,
                        "zip" => $memberInfo->zip_code,
                        "state_province_region" => $memberInfo->province_name,
                        "country_code" => $memberInfo->country_code
                    ],
                    "shipping_address" => [
                        "line1" => $memberInfo->member_address,
                        "line2" => "",
                        "city_municipality" => $memberInfo->city_name,
                        "zip" => $memberInfo->zip_code,
                        "state_province_region" => $memberInfo->province_name,
                        "country_code" => $memberInfo->country_code
                    ],
                    "contact" => [
                        "email" => $memberInfo->member_email,
                        "mobile" => $memberInfo->member_contactno
                    ]
                ],
                "payment" => [
                    "description" => $description,
                    "amount" => $memberPromoInfo->member_promo_amount,
                    "currency" => 'PHP',
                    "option" => $request->optionkey, 
                    "merchant_reference_id" => $merchant_reference_id,
                    "other_references" => [$decryptedMemberPromoId, "membership"] //ENCRYPTED
                ],
                "route" => [
                    "callback_url" => url('/')."/success-payment?m=".$request->member_promo_id,
                    "notify_user" => true
                ],
                "3d_secure" => [
                    "device" => [
                        "timezone" => $request->timezone,
                        "browser_color_depth" => $request->browser_color_depth,
                        "browser_language" => $request->browser_language,
                        "browser_screen_height" =>  $request->browser_screen_height,
                        "browser_screen_width" => $request->browser_screen_width,
                        "os" => $request->os,
                        "browser_accept_header" => $request->header('Accept'),
                        "user_agent" => $request->user_agent,
                        "browser_javascript_enabled" => $request->browser_javascript_enabled,
                        "browser_java_enabled" => $request->browser_java_enabled,
                        "accept_content" => $request->accept_content
                    ]
                ],
                "time_offset" => "+08:00"
            ]
        ];


        $jwt = JWT::encode($payloadData, env('ALT_PAY_SECRET_KEY'), 'HS256');


        $curl = curl_init();

        curl_setopt_array($curl, array(
           CURLOPT_URL => env('ALT_PAY_URL').'/checkout',
           CURLOPT_RETURNTRANSFER => true,
           CURLOPT_ENCODING => '',
           CURLOPT_MAXREDIRS => 10,
           CURLOPT_TIMEOUT => 0,
           CURLOPT_FOLLOWLOCATION => true,
           CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
           CURLOPT_CUSTOMREQUEST => 'POST',
           CURLOPT_POSTFIELDS => '{
              "payload":"'.$jwt.'"}',
           CURLOPT_HTTPHEADER => array(
                'Authorization: '.env('ALT_PAY_BEARER_TOKEN'), 
                'Content-Type: application/json'
           ) ,
        ));
        
        $response = curl_exec($curl);
        

        curl_close($curl);
        


        $info_decoded = json_decode($response, true);
        
        if($info_decoded['status'] == 200){
            
            $transactionId = $info_decoded['data']['transaction_id'];
            $timestamp = $info_decoded['timestamp'];
    
            Memberspromo::where('id', $decryptedMemberPromoId)->update([
                'payment_method' => $request->paymentbrand,
                'merchant_reference_id' => $merchant_reference_id,
                'transaction_reference_id' => $transactionId
            ]);
    
    
            return response()->json([
                'stat' => 'success',
                'payload' => $jwt,
                'payment_method' => $request->paymentbrand,
                'total' => number_format($memberPromoInfo->member_promo_amount,2),
                'merchant_reference_id' => $merchant_reference_id,
                'info' => json_decode($response, true),
            ]);
            
            
        }else if($info_decoded['status'] == 422){
            
            $status_description = $info_decoded['messages'];
            
            return response()->json([
                'stat' => 'error',
                'messages' => $status_description,
                'info' => json_decode($response, true),
            ]);
            
        }else{
            
            return $response;
            
        }


    }


    public function payment(Request $request){


        $request->validate([
            'card_number'    => 'required',
            'card_holder'    => 'required',
            'card_expiry'    => 'required',
            'card_cvv'=> 'required',
        ], [
            'card_number.required'    => 'The card number is required.',
            'card_holder.required'    => 'The card holder is required.',
            'card_expiry.required'    => 'The card expiry is required.',
            'card_cvv.required'=> 'The card cvv is required.',
        ]);

        $merchant_reference_id = $this->generateUniqueMerchantReferenceId();
        
        $cardexpiry = explode("/", $request->card_expiry);

        try {
            $decryptedMemberPromoId = Crypt::decrypt($request->member_promo_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
            return false;
        }

        $memberPromoInfo = Memberspromo::where('id', $decryptedMemberPromoId)->first(); 

        $memberInfo = DB::table('members as a')
                        ->select(
                            'a.*',
                            'b.name as country_name',
                            'b.iso2 as country_code',
                            'c.name as province_name',
                            'd.name as city_name'
                        )
                        ->leftJoin('countries as b', 'a.country_id', '=', 'b.id')
                        ->leftJoin('states as c', 'a.province_id', '=', 'c.id')
                        ->leftJoin('cities as d', 'a.city_id', '=', 'd.id')
                        ->where('a.id', $memberPromoInfo->member_id)
                        ->first();

        
        $promoInfo = Promos::where('id', $memberPromoInfo->promo_id)->first(); 


        $description = 'Payment for ' . $promoInfo->promo_code;


        $payloadData = [

            "data" => [
                "credit_card" => [
                    "card_holder_name" => $request->card_holder,
                    "number" => str_replace(' ', '', $request->card_number),
                    "expiration_month" => $cardexpiry[0],
                    "expiration_year" => $cardexpiry[1],
                    "cvv" => $request->card_cvv
                ],
                "customer" => [
                    "first_name" => $memberInfo->member_fname,
                    "last_name" => $memberInfo->member_lname,
                    "billing_address" => [
                        "line1" => $memberInfo->member_address,
                        "line2" => "",
                        "city_municipality" => $memberInfo->city_name,
                        "zip" => $memberInfo->zip_code,
                        "state_province_region" => $memberInfo->province_name,
                        "country_code" => $memberInfo->country_code
                    ],
                    "shipping_address" => [
                        "line1" => $memberInfo->member_address,
                        "line2" => "",
                        "city_municipality" => $memberInfo->city_name,
                        "zip" => $memberInfo->zip_code,
                        "state_province_region" => $memberInfo->province_name,
                        "country_code" => $memberInfo->country_code
                    ],
                    "contact" => [
                        "email" => $memberInfo->member_email,
                        "mobile" => $memberInfo->member_contactno
                    ]
                ],
                "payment" => [
                    "description" => $description,
                    "amount" => $memberPromoInfo->member_promo_amount,
                    "currency" => 'PHP',
                    "option" => $request->optionkey, 
                    "merchant_reference_id" => $merchant_reference_id,
                    "other_references" => [$decryptedMemberPromoId,"membership"] //ENCRYPTED
                ],
                "route" => [
                    "callback_url" => url('/')."/success-payment?m=".$request->member_promo_id,
                    "notify_user" => true
                ],
                "3d_secure" => [
                    "device" => [
                        "timezone" => $request->timezone,
                        "browser_color_depth" => $request->browser_color_depth,
                        "browser_language" => $request->browser_language,
                        "browser_screen_height" =>  $request->browser_screen_height,
                        "browser_screen_width" => $request->browser_screen_width,
                        "os" => $request->os,
                        "browser_accept_header" => $request->header('Accept'),
                        "user_agent" => $request->user_agent,
                        "browser_javascript_enabled" => $request->browser_javascript_enabled,
                        "browser_java_enabled" => $request->browser_java_enabled,
                        "accept_content" => $request->accept_content
                    ]
                ],
                "time_offset" => "+08:00"
            ]
        ];


        $jwt = JWT::encode($payloadData, env('ALT_PAY_SECRET_KEY'), 'HS256');

        $curl = curl_init();

        curl_setopt_array($curl, array(
           CURLOPT_URL => env('ALT_PAY_URL').'/payment',
           CURLOPT_RETURNTRANSFER => true,
           CURLOPT_ENCODING => '',
           CURLOPT_MAXREDIRS => 10,
           CURLOPT_TIMEOUT => 0,
           CURLOPT_FOLLOWLOCATION => true,
           CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
           CURLOPT_CUSTOMREQUEST => 'POST',
           CURLOPT_POSTFIELDS => '{
              "payload":"'.$jwt.'"}',
           CURLOPT_HTTPHEADER => array(
              'Content-Type: application/json',
              'Authorization: '.env('ALT_PAY_BEARER_TOKEN')
           ) ,
        ));
        
        $response = curl_exec($curl);
        
        curl_close($curl);
        
 
        $info_decoded = json_decode($response, true);
        
        
        if($info_decoded['status'] == 200){
            
            $transactionId = $info_decoded['data']['transaction_id'];
            $status_description = $info_decoded['data']['status_description'];
            $status = $info_decoded['status'];
            $timestamp = $info_decoded['timestamp'];
    
            Memberspromo::where('id', $decryptedMemberPromoId)->update([
                'payment_method' => $request->paymentbrand,
                'merchant_reference_id' => $merchant_reference_id,
                'transaction_reference_id' => $transactionId,
                'payload' => $payloadData,
            ]);
    
            return response()->json([
                'stat' => 'success',
                'payload' => $jwt,
                'mproid' => $decryptedMemberPromoId,
                'info' => json_decode($response, true),
            ]);
            
        }else if($info_decoded['status'] == 422){
            
            $status_description = $info_decoded['messages'];
            
            return response()->json([
                'stat' => 'error',
                'messages' => $status_description,
                'info' => json_decode($response, true),
            ]);
            
        }else{
            
            return $response;
            
        }

    }

}