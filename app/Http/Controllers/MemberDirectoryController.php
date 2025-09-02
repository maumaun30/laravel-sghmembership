<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use App\Models\Memberslop;
//use App\Models\Memberspromo;
//use App\Models\Members;
//use App\Helper\MyHelper;
//use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class MemberDirectoryController extends Controller{ 

    public function index(Request $request){
        
        $this->params['script'] = '<script src="assets/scripts/directory.event.handlers.js?ver=1.0.0"></script>';
				
        return view('pages.member.directory',$this->params);

    }



    public function search_directory(Request $request){

        $keyword = $request->keyword;

        $response['data'] = DB::table('members_promo as a')
                                    ->select(
                                        'a.id', //member_promo_id
                                        'a.member_id',
                                        'a.is_expired',
                                        'a.member_promo_code',
                                        'b.account_no',
                                        'b.member_fname',
                                        'b.member_lname',
                                        'b.is_password_changed'
                                    )
                                    ->join('members as b', 'a.member_id', '=', 'b.id')
                                    ->where(function($query) use ($keyword) {
                                        $query->where('b.account_no', 'LIKE', "%{$keyword}%")
                                              ->orWhere('b.member_fname', 'LIKE', "%{$keyword}%")
                                              ->orWhere('b.member_lname', 'LIKE', "%{$keyword}%")
                                              ->orWhere(\DB::raw("CONCAT(b.member_fname,' ',b.member_lname)"), 'LIKE', "%{$keyword}%");
                                    })
                                    ->get()
                                    ->map(function ($item) {
                                        $item->encrypted_member_promo_id = Crypt::encrypt($item->id); // add new field
                                        return $item;
                                    });

        return $response;

    }




}