<?php

namespace App\Http\Controllers\Mobile;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Memberslop;
use App\Models\Memberspromo;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class CardPrivilegeController extends Controller{ 

    public function index($member_promo_id){

        $this->params['script'] = '';

        try {
            $decryptedMemberPromoId = Crypt::decrypt($member_promo_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $memberPromo = Memberspromo::where('id', $decryptedMemberPromoId)->first();

        $this->params['membershipPrivileges'] = Memberslop::with([
                                        'memberPromo' => fn($q) => $q->with([
                                            'member:id,account_no,member_fname,member_lname,member_address,member_email,member_contactno'
                                        ]),
                                        'typeOfMemberPrivilege',
                                        'coverMemberImage',
                                        'access.role',
                                    ])
                                    ->select([
                                        'members_lists_of_privileges.id',
                                        'members_lists_of_privileges.member_promo_id',
                                        'members_lists_of_privileges.member_top_id',
                                        'members_lists_of_privileges.member_privilege_name',
                                        'members_lists_of_privileges.member_partner_id',
                                        'members_lists_of_privileges.member_lop_description',
                                        'members_lists_of_privileges.member_is_once_used',
                                        'members_lists_of_privileges.member_number_of_usage',
                                    ])

                                    ->where('member_promo_id', $decryptedMemberPromoId)
                                    ->orderBy('member_top_id', 'asc')
                                    ->get();



        return view('mobile.membership.cardprivileges',$this->params);

    }





}