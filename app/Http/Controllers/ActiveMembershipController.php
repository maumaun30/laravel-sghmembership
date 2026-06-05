<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promos;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Helper\MyHelper;

class ActiveMembershipController extends Controller{ 

    public function index(Request $request){
        
        $this->params['script'] = '<script src="assets/scripts/activemembership.event.handlers.js?ver=1.0.0"></script>';
		
        $this->params['cards'] = Promos::active()
                                    ->with('duration:id,duration') 
                                    ->orderBy('id', 'ASC')
                                    ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id']);

        //LOGS
        MyHelper::log_activity('viewed active membership', 'Active Membership Panel');

        return view('pages.membership.active',$this->params);

    }

    public function show(Request $request){

        $keyword = $request->keyword;
        $card = $request->card_id;


        //LOGS
        if($request->card_id == ''){
            $cards = 'all';
        }else{
            $cardInfo = Promos::where('id', $request->card_id)->first(); 
            $cards = $cardInfo->promo_code;
        }
        

        $content = 'Search for: <br>Card : <b>'.$cards.'</b><br>Keyword : <b>'. $keyword.'</b>';

        MyHelper::log_activity('searched in active membership', $content);

        $response['data'] = DB::table('members_promo as a')
                                    ->select(
                                        'a.id', //member_promo_id
                                        'a.member_id',
                                        'a.is_expired',
                                        'a.member_promo_code',
                                        'a.or_number',
                                        'a.or_image',
                                        'b.account_no',
                                        'b.member_fname',
                                        'b.member_lname',
                                        'b.is_password_changed',
                                        'b.added_by_role_id',
                                        'b.added_by_referral_id',
                                        'b.is_added_by_admin',
                                        'c.referral_fname',
                                        'c.referral_lname',
                                        'd.organization',
                                        DB::raw('(SELECT SUM(points_earned) 
                                          FROM members_claimed 
                                          WHERE members_claimed.member_id = a.member_id) as total_earned_points')
                                    )
                                    ->join('members as b', 'a.member_id', '=', 'b.id')
                                    ->leftJoin('referrals as c', 'b.added_by_referral_id', '=', 'c.id')
                                    ->leftJoin('roles as d', 'b.added_by_role_id', '=', 'd.id')
                                    ->where('a.is_expired', false)
                                    ->where('a.is_paid', true)
                                    ->where('b.member_status_id', 1) 
                                    ->when($card, function($q) use ($card) {
                             
                                        $q->where('a.promo_id', $card);
                                    })
                                    ->where(function($query) use ($keyword) {
                                        $query->where('b.account_no', 'LIKE', "%{$keyword}%")
                                              ->orWhere('b.member_fname', 'LIKE', "%{$keyword}%")
                                              ->orWhere('b.member_lname', 'LIKE', "%{$keyword}%")
                                              ->orWhere(\DB::raw("CONCAT(b.member_fname,' ',b.member_lname)"), 'LIKE', "%{$keyword}%");
                                    })
                                    ->get()
                                    ->map(function ($item) {
                                        $item->encrypted_member_promo_id = Crypt::encrypt($item->id); 
                                        return $item;
                                    });

        return $response;

    }




}



