<?php

namespace App\Http\Controllers\Mobile;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Memberspromo;
use App\Models\MembersClaimed;

class HomeController extends Controller{ 

    public function index(){

        $this->params['script'] = '';

        // Check if member is already logged in
        if (Auth::guard('member')->check()) {

            $member = Auth::guard('member')->user();

            $this->params['membershipcards'] = MembersPromo::with('member')
                                        ->where('member_id', $member->id)
                                        ->orderBy('id', 'desc')
                                        ->get();


           $this->params['pointsbypromo'] = MembersClaimed::select('members_claimed.member_promo_id', 'promos.promo_code')
                                        ->selectRaw('SUM(members_claimed.points_earned) as total_points')
                                        ->join('members_promo', 'members_promo.id', '=', 'members_claimed.member_promo_id')
                                        ->join('promos', 'promos.id', '=', 'members_promo.promo_id')
                                        ->where('members_claimed.member_id', $member->id)
                                        ->where('members_promo.is_expired', false)
                                        ->whereNotNull('members_claimed.member_promo_id')
                                        ->groupBy('members_claimed.member_promo_id', 'promos.promo_code')
                                        ->get();


        }else{

            $this->params['membershipcards'] = array();
            $this->params['pointsbypromo'] = array();
        }

       return view('mobile.membership.home',$this->params);

    }

    public function totalPoints(){

    }


    public function test(){

    	return 'asdas';
    }



}