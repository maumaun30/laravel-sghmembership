<?php

namespace App\Http\Controllers\Mobile;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
//use App\Models\Promos;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;

class PersonalInfoController extends Controller{ 

    public function index($member_id){

        $this->params['script'] = '';

        try {
            $decryptedMemberId = Crypt::decrypt($member_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $this->params['info'] = DB::table('members as b')
                                    ->select(
                                        'b.id',
                                        'b.account_no',
                                        'b.member_fname',
                                        'b.member_mname',
                                        'b.member_lname',
                                        'b.member_address',
                                        'b.city_id',
                                        'b.province_id',
                                        'b.country_id',
                                        'b.zip_code',
                                        'b.member_email',
                                        'b.member_contactno',
                                        'b.member_username',
                                        'b.is_password_changed',
                                        'c.name as country',
                                        'd.name as province',
                                        'e.name as city'
                                    )
                                    ->leftJoin('countries as c', 'b.country_id', '=', 'c.id')
                                    ->leftJoin('states as d', 'b.province_id', '=', 'd.id')
                                    ->leftJoin('cities as e', 'b.city_id', '=', 'e.id')
                                    ->where('b.id', $decryptedMemberId)
                                    ->first();

       return view('mobile.membership.personalinfo',$this->params);

    }






}