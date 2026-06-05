<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\NewMemberForApproval;
use App\Events\MyEvent;
use App\Models\Members;
use App\Models\Memberspromo;
use Illuminate\Support\Facades\DB;

class CronjobsController extends Controller{ 


    public function inactive_expired_members(){

        $mpro = new Memberspromo;
        $member = new Members;

        $active=0;
        $inactive=0;

        $date_today = date('Y-m-d');
        
        $members = DB::table('members_promo as a')
				    ->join('members as b', 'a.member_id', '=', 'b.id')
				    ->where('a.date_exp', '<', $date_today)
				    ->where('b.member_status_id', 1)
				    ->where('a.is_expired', 0) 
				    ->select('a.*')
				    ->get();


        if($members != null || $members != ''){

           foreach($members as $m){

                $update = [
                            'is_expired' => true,
                        ];

                $mpro::where('id', $m->id)->update($update);

            } 
        }

    }

    


}