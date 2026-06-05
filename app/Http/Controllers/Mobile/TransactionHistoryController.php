<?php

namespace App\Http\Controllers\Mobile;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
//use App\Models\Promos;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class TransactionHistoryController extends Controller{ 

    public function index($member_id){

        $this->params['script'] = '';

        try {
            $decryptedMemberId = Crypt::decrypt($member_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }


        $this->params['claims'] = DB::table('members_claimed as a')
                                    ->select(
                                        'a.id',
                                        'a.member_lop_id',
                                        'a.member_id',
                                        'a.points_earned',
                                        'a.total_amount',
                                        'a.date_claimed',
                                        'b.member_is_once_used',
                                        'b.member_number_of_usage',
                                        'b.member_lop_description',
                                        'd.organization',
                                        'd.role_photo',
                                        'e.member_privilege_photo',
                                        'e.member_is_cover_photo'
                                    )
                                    ->join('members_lists_of_privileges as b', 'a.member_lop_id', '=', 'b.id')
                                    ->leftJoin('members_lists_of_privileges_images as e', function($join) {
                                        $join->on('a.member_lop_id', '=', 'e.member_lop_id')
                                             ->where('e.member_is_cover_photo', true);
                                    })
                                    ->join('users as c', 'a.user_id_of_company', '=', 'c.id')
                                    ->join('roles as d', 'c.role_id', '=', 'd.id')
                                    ->where('a.member_id', $decryptedMemberId)
                                    ->orderby('a.id')
                                    ->get()
                                    ->map(function ($item) {
                                        $item->claimed_id = Crypt::encrypt($item->id);
                                        return $item;
                                    });


       return view('mobile.membership.transactionhistory',$this->params);

    }






}