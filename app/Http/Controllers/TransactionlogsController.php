<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use App\Models\Memberspromo;
use App\Models\MembersClaimed;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionlogsController extends Controller{ 


    public function index(){
        
        $this->params['script'] = '<script src="assets/scripts/transactionlogs.event.handlers.js?ver=1.0.0"></script>';
        
        return view('pages.logs.transaction',$this->params);

    }

    public function show(MembersClaimed $log){

        $response['data'] = DB::table('members_claimed as a')
						    ->leftJoin('members as b', 'a.member_id', '=', 'b.id')
						    ->join('members_lists_of_privileges as c', 'a.member_lop_id', '=', 'c.id')
						    ->select(
						        'a.id',
						        'a.member_lop_id',
						        'a.member_id',
						        'a.date_claimed',
						        'a.remarks',
						        'b.member_fname',
						        'b.member_lname',
						        'c.member_lop_description',
						        DB::raw("(SELECT CONCAT(t3.user_fname,' ',t3.user_lname) 
						                  FROM users AS t3 
						                  WHERE t3.id = a.user_id_of_company) as sgh_user"),
						        DB::raw("(SELECT t2.organization 
						                  FROM users AS t1  
						                  INNER JOIN roles AS t2 ON t1.role_id = t2.id 
						                  WHERE t1.id = a.user_id_of_company) as outlet_organization")
						    )
						    ->orderByDesc('a.id')
						    ->get();

        return $response;

    }

}