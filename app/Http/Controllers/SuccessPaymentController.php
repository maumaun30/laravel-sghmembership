<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cache;
use App\Models\Memberspromo;
use App\Models\Members;
use Carbon\Carbon;

class SuccessPaymentController extends Controller{ 
    

    public function index(Request $request){

        $this->params['script'] = '';
        
        try {
            $decryptedMemberPromoId = Crypt::decrypt($request->m);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
            return false;
        }
        
        $this->params['memberInfo'] = Memberspromo::where('id', $decryptedMemberPromoId)->first(); 

        return view('success_payment',$this->params);

    }
    
    public function handlewebhook(Request $request){

        //received request
        $payload = $request->input('payload');
        
        if (!$payload) {
            return response()->json(['error' => 'No payload found'], 400);
        }   


        try {
            
            // Decode using HS256
            $decoded = JWT::decode($payload, new Key(env('ALT_PAY_SECRET_KEY'), 'HS256'));

            
            if($decoded->data->result->status_code == "OK.00.00"){
                
                 
                $paymentFor = $decoded->data->payment->other_references[1];
                $memberPromoIdOrBookingId = $decoded->data->payment->other_references[0];
                
                if($paymentFor == 'membership'){


                    $promonewmember = Memberspromo::select(
                                    'members_promo.id',
                                    'members_promo.member_id',
                                    'members_promo.member_promo_code',
                                    'members_promo.member_promo_amount',
                                    'members_promo.member_promo_image',
                                    'members_promo.member_duration_id',
                                    'durations.duration'
                                )
                                ->join('durations', 'members_promo.member_duration_id', '=', 'durations.id')
                                ->where('members_promo.id', $memberPromoIdOrBookingId)
                                ->first();

                    $update = [
                        'membership_status_id' => 1,//NEW
                        'date_reg' => now()->toDateString(),
                        'date_exp' => \Carbon\Carbon::now()->add(\Carbon\CarbonInterval::createFromDateString($promonewmember->duration))->toDateString(),
                        'is_paid' => true, 
                        'payment_date' => Carbon::now(),
                    ];
                    
                    Memberspromo::where('id', $memberPromoIdOrBookingId)->update($update);
                    
                    
                    $update_mem = [
                        'member_status_id' => 8,
                    ];
                    
                    Members::where('id', $promonewmember->member_id)->update($update_mem);

                }else{


                    //FOR BOOKING






                }
                
                
            }else{
                
                return response()->json(['error' => 'Transaction Unsuccessful'], 400);
                
            }
         
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid payload', 'message' => $e->getMessage()], 400); 
        }
  
    }

}