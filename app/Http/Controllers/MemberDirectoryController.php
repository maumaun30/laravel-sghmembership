<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class MemberDirectoryController extends Controller{ 

    public function index(Request $request){
        
        $this->params['script'] = '<script src="assets/scripts/directory.event.handlers.js?ver=1.0.0"></script>';
		
        //LOGS
        MyHelper::log_activity('viewed member directory', 'Member Directory Panel');

        return view('pages.member.directory',$this->params);

    }



    public function search_directory(Request $request){

        $keyword = $request->keyword;

        //LOGS
        $content = 'Search for: <b>'. $keyword.'</b>';

        MyHelper::log_activity('searched in directory', $content);

        $response['data'] = DB::table('members_promo as a')
                                    ->select(
                                        'a.id', //member_promo_id
                                        'a.member_id',
                                        'a.is_expired',
                                        'a.member_promo_code',
                                        'b.account_no',
                                        'b.member_fname',
                                        'b.member_lname',
                                        'b.is_password_changed',
                                        DB::raw('(SELECT SUM(points_earned) 
                                          FROM members_claimed 
                                          WHERE members_claimed.member_id = a.member_id) as total_earned_points')
                                    )
                                    ->join('members as b', 'a.member_id', '=', 'b.id')
                                    ->where(function($query) use ($keyword) {
                                        $query->where('b.account_no', 'LIKE', "%{$keyword}%")
                                              ->orWhere('b.member_fname', 'LIKE', "%{$keyword}%")
                                              ->orWhere('b.member_lname', 'LIKE', "%{$keyword}%")
                                              ->orWhere(\DB::raw("CONCAT(b.member_fname,' ',b.member_lname)"), 'LIKE', "%{$keyword}%");
                                    })
                                    ->where('b.member_status_id', 1)
                                    ->get()
                                    ->map(function ($item) {
                                        $item->encrypted_member_promo_id = Crypt::encrypt($item->id); 
                                        return $item;
                                    });

        return $response;

    }




}