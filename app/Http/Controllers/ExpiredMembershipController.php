<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promos;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class ExpiredMembershipController extends Controller{ 

    public function index(Request $request){
        
        $this->params['script'] = '<script src="assets/scripts/expiredmembership.event.handlers.js?ver=1.0.0"></script>';
		
        $this->params['cards'] = Promos::active()
                                    ->with('duration:id,duration') 
                                    ->orderBy('id', 'ASC')
                                    ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id']);

        //LOGS
        MyHelper::log_activity('viewed expired membership', 'Expired Membership Panel');

        return view('pages.membership.expired',$this->params);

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

        MyHelper::log_activity('searched in expired membership', $content);
        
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
                                        'b.is_password_changed'
                                    )
                                    ->join('members as b', 'a.member_id', '=', 'b.id')
                                    ->where('a.is_expired', true)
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