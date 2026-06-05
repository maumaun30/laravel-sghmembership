<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Referrals;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use App\Helper\MyHelper;

class ReferralController extends Controller{

    public function index(){

        $this->params['script'] = '<script type="text/javascript" src="assets/qr/qrcode.js"></script><script src="assets/scripts/referrals.event.handlers.js?ver=1.0.9"></script>';

        //LOGS
        MyHelper::log_activity('viewed referrals', 'Referrals Panel');

        return view('pages.referral.referrals',$this->params);

    }

    public function search_referral(Request $request){

        $keyword = $request->keyword;

        //LOGS
        $content = 'Search for: <b>'. $keyword.'</b>';

        MyHelper::log_activity('searched in referral', $content);


        $year = now()->year;

        $response['data'] = DB::table('referrals as a')
                                    ->select(
                                        'a.id',
                                        'a.role_id',
                                        'a.is_employee',
                                        'a.referral_code',
                                        'a.referral_fname',
                                        'a.referral_lname',
                                        'a.referral_org',
                                        DB::raw("(SELECT t4.organization 
                                                  FROM roles AS t4 
                                                  WHERE t4.id = a.role_id) AS ref_org"),
                                        DB::raw("(SELECT SUM(t2.points) 
                                                  FROM referral_points AS t2 
                                                  INNER JOIN members AS m2 ON t2.member_id = m2.id 
                                                  WHERE t2.referral_id = a.id 
                                                    AND m2.member_status_id = '1' 
                                                    AND YEAR(t2.created_at) = '{$year}') AS referred_total_points"),
                                        DB::raw("(SELECT SUM(t3.redeem_total_points) 
                                                  FROM reward_redeemption AS t3 
                                                  WHERE t3.is_active = TRUE  
                                                    AND t3.is_deleted = FALSE 
                                                    AND t3.referral_id = a.id 
                                                    AND YEAR(t3.created_at) = '{$year}') AS total_redeemed_points"),
                                        DB::raw("(SELECT SUM(g1.amount) 
                                                  FROM referral_points AS g1 
                                                  INNER JOIN members AS g2 ON g1.member_id = g2.id 
                                                  WHERE g1.referral_id = a.id 
                                                    AND g2.member_status_id = '1') AS total_amount"),
                                        DB::raw("(SELECT SUM(g2.amount) 
                                                  FROM reward_redeemption AS g2 
                                                  WHERE g2.referral_id = a.id) AS total_redeemed_amount")
                                    )
                                    ->where('a.is_active', true)
                                    ->where('a.is_deleted', false)
                                    ->where('a.id', '<>', 34)
                                    ->where(function($query) use ($keyword) {
                                        $query->where('a.referral_code', 'LIKE', "%{$keyword}%")
                                              ->orWhere('a.referral_fname', 'LIKE', "%{$keyword}%")
                                              ->orWhere('a.referral_lname', 'LIKE', "%{$keyword}%")
                                              ->orWhere(\DB::raw("CONCAT(a.referral_fname,' ',a.referral_lname)"), 'LIKE', "%{$keyword}%");
                                    })
                                    ->orderByDesc('a.id')
                                    ->get()
                                    ->map(function ($item) {
                                        $item->encrypted_referral_id = Crypt::encrypt($item->id);
                                        return $item;
                                    });

        return $response;
                                

    }



    public function create(Request $request, Referrals $referral){

        $request->validate([
            'referral_fname' => 'required|string',
            'referral_lname' => 'required|string',
            'referral_org' => 'required|string',
        ],
        ['referral_fname.required' => 'The first name is required.',
        'referral_lname.required' => 'The last name is required.',
        'referral_org.required' => 'The department is required.']);

        if ($request->is_employee == true) {
            //Generate base referral code
            $baseCode = str_replace(' ', '', strtoupper($request->referral_fname) . strtoupper($request->referral_lname));
            $code = $baseCode;
            $counter = 1;

            //Keep checking until code is unique
            while (\App\Models\Referrals::where('referral_code', $code)->exists()) {
                $code = $baseCode . $counter;
                $counter++;
            }

            $referral->referral_code = $code;
            $referral->referral_fname = $request->referral_fname;
            $referral->referral_lname = $request->referral_lname;
            $referral->referral_org  = $request->referral_org;
        } else {
            //Generate base referral code
            $baseCode = str_replace(' ', '', strtoupper($request->referral_fname) . strtoupper($request->referral_lname));
            $code = $baseCode;
            $counter = 1;

            // Check uniqueness
            while (\App\Models\Referrals::where('referral_code', $code)->exists()) {
                $code = $referral_code . $counter;
                $counter++;
            }

            $referral->referral_code = $code;
            $referral->role_id = $request->role_id;
        }

        $referral->save();

        $response['row_added'] = Referrals::where('id', $referral->id)
                                        ->first();

        $response['stat'] = 'success';
        $response['msg'] = 'The referral was successfully created.';

        //LOGS
        MyHelper::log_activity('added a new referral', 'Referral : '.$request->referral_fname.' '.$request->referral_lname);

        return $response;

    }

    public function update(Request $request, Referrals $referral){

        $year = now()->year;

        $request->validate([
            'referral_fname' => 'required|string',
            'referral_lname' => 'required|string',
            'referral_org' => 'required|string',
        ],
        ['referral_fname.required' => 'The first name is required.',
        'referral_lname.required' => 'The last name is required.',
        'referral_org.required' => 'The department is required.']);
        
        if($request->is_employee == true){
            $update = [
                'is_employee' => $request->is_employee,
                'referral_code' => $request->referral_code,
                'referral_fname' => $request->referral_fname,
                'referral_lname' => $request->referral_lname,
                'referral_org' => $request->referral_org,

            ];         
        }else{
            $update = [
                'is_employee' => $request->is_employee,
                'referral_code' => $request->referral_code,
                'role_id' => $request->role_id,
            ];
            
        }

        $referral::where('id', $request->referral_id)->update($update);

        
        $response['stat']        = 'success';
        $response['msg']         = 'The referral was successfully updated.';
        $response['row_updated']   = DB::table('referrals as a')
                                    ->select(
                                        'a.id',
                                        'a.role_id',
                                        'a.is_employee',
                                        'a.referral_code',
                                        'a.referral_fname',
                                        'a.referral_lname',
                                        'a.referral_org',
                                        DB::raw("(SELECT t4.organization 
                                                  FROM roles AS t4 
                                                  WHERE t4.id = a.role_id) AS ref_org"),
                                        DB::raw("(SELECT SUM(t2.points) 
                                                  FROM referral_points AS t2 
                                                  INNER JOIN members AS m2 ON t2.member_id = m2.id 
                                                  WHERE t2.referral_id = a.id 
                                                    AND m2.member_status_id = '1' 
                                                    AND YEAR(t2.created_at) = '{$year}') AS referred_total_points"),
                                        DB::raw("(SELECT SUM(t3.redeem_total_points) 
                                                  FROM reward_redeemption AS t3 
                                                  WHERE t3.is_active = TRUE  
                                                    AND t3.is_deleted = FALSE 
                                                    AND t3.referral_id = a.id 
                                                    AND YEAR(t3.created_at) = '{$year}') AS total_redeemed_points"),
                                        DB::raw("(SELECT SUM(g1.amount) 
                                                  FROM referral_points AS g1 
                                                  INNER JOIN members AS g2 ON g1.member_id = g2.id 
                                                  WHERE g1.referral_id = a.id 
                                                    AND g2.member_status_id = '1') AS total_amount"),
                                        DB::raw("(SELECT SUM(g2.amount) 
                                                  FROM reward_redeemption AS g2 
                                                  WHERE g2.referral_id = a.id) AS total_redeemed_amount")
                                    )
                                    ->where('a.is_active', true)
                                    ->where('a.is_deleted', false)
                                    ->where('a.id', '<>', 34)
                                    ->where('a.id', '=', $request->referral_id)

                                    ->orderByDesc('a.id')
                                    ->first();

        //LOGS
        MyHelper::log_activity('updated a referral', 'Referral : '.$request->referral_fname.' '.$request->referral_lname);

        return $response;

    } 

    public function destroy(Request $request, Referrals $referral){

        $update = [
            'is_deleted' => true 
        ];

        $referral::where('id', $request->referral_id)->update($update);

        $response['stat']        = 'success';
        $response['msg']         = 'The referral was successfully deleted!';


        //LOGS
        $referralInfo = Referrals::where('id', $request->referral_id)->first();

        MyHelper::log_activity('removed a referral', 'Referral : '.$referralInfo->referral_fname.' '.$referralInfo->referral_lname);

        return $response;

    }
    
    public function check_code(Request $request){

        $exists = Referrals::where('referral_code', $request->referral_code)->exists();

        if ($exists) {
            // Referral code found
            $response['stat'] = 'success';

        } else {
            // Referral code does not exist
            $response['stat'] = 'error';
            $response['msg'] = 'Invalid referral code.';
        }

        return $response;
    }


}