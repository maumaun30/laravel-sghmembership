<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Memberslop;
use App\Models\Memberspromo;
use App\Models\MembersClaimed;
//use App\Models\Members;
//use App\Helper\MyHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MembershipController extends Controller{ 


    public function index(Request $request){
        
    	try {
            $decryptedMemberPromoId = Crypt::decrypt($request->m);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $this->params['member_promo_id'] = $request->m;

        $this->params['script'] = '<script src="assets/scripts/membership.event.handlers.js?ver=1.0.0"></script>';
						
        return view('pages.member.membership',$this->params);

    }

    public function claim_privilege(Request $request){

        MembersClaimed::create([
            'member_lop_id' => $request->member_promo_privilege_id,
            'member_id'  => $request->member_id,
            'date_claimed' => Carbon::now(), 
            'user_id_of_company' => Auth::id(),
            'remarks' => '',
        ]);

        return [
            'stat'      => 'success',
            'msg'       => 'The privilege was successfully claimed',

        ];
    }

    public function show_membership_privileges(Request $request){

        try {
            $decryptedMemberPromoId = Crypt::decrypt($request->m);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $this->params['member_promo_id'] = $request->m;

        $memberPromo = Memberspromo::where('id', $decryptedMemberPromoId)->first();
        $datenow = date('Y-m-d');

        $this->params['script'] = '<script src="assets/scripts/membership.event.handlers.js?ver=1.0.0"></script>';

        $this->params['details'] = Memberslop::with([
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


        $this->params['claims'] = DB::table('members_claimed as a')
                                    ->select(
                                        'a.id',
                                        'a.member_lop_id',
                                        'a.member_id',
                                        'a.date_claimed',
                                        'b.member_is_once_used',
                                        'b.member_number_of_usage',
                                        DB::raw("(SELECT COUNT(claimed.id) 
                                                  FROM members_claimed AS claimed 
                                                  WHERE claimed.member_lop_id = a.member_lop_id) as count_claimed"),
                                        DB::raw("(SELECT COUNT(t1claimed.id) 
                                                  FROM members_claimed AS t1claimed 
                                                  WHERE t1claimed.member_lop_id = a.member_lop_id 
                                                  AND DATE(t1claimed.date_claimed) = '$datenow') as count_once_a_claimed"),
                                        // Case 5: roles for any date
                                        DB::raw("(SELECT GROUP_CONCAT(user.role_id) 
                                                  FROM members_claimed AS c
                                                  INNER JOIN users AS user ON user.id = c.user_id_of_company
                                                  WHERE c.member_lop_id = a.member_lop_id) as claimed_role_ids"),
                                        // Case 6: roles for today
                                        DB::raw("(SELECT GROUP_CONCAT(user.role_id) 
                                                  FROM members_claimed AS c
                                                  INNER JOIN users AS user ON user.id = c.user_id_of_company
                                                  WHERE c.member_lop_id = a.member_lop_id
                                                  AND DATE(c.date_claimed) = '$datenow') as claimed_today_role_ids")
                                    )
                                    ->join('members_lists_of_privileges as b', 'a.member_lop_id', '=', 'b.id')
                                    ->join('members_promo as c', 'b.member_promo_id', '=', 'c.id')
                                    ->where('a.member_id', $memberPromo->member_id)
                                    ->where('c.is_expired', false)
                                    ->groupBy('a.member_lop_id')
                                    ->orderByDesc('a.id')
                                    ->get();

                                
        return view('pages.membership.avail',$this->params);
    }





}