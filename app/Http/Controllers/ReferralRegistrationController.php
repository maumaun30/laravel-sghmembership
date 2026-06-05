<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Members;
use App\Models\Logs;
use App\Models\User;
use App\Models\Promos;
use App\Models\Memberspromo;
use App\Models\TypeOfPrivilege;
use App\Models\Memberstop;
use App\Models\ListsOfPrivileges;
use App\Models\Memberslop;
use App\Models\ListsOfPrivilegesImage;
use App\Models\Memberslopimages;
use App\Models\Referrals;
use App\Models\ReferralPoint;
use App\Models\Country;
use App\Models\CardPoints;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Crypt;
use App\Events\MyEvent;
use App\Services\MemberService;

class ReferralRegistrationController extends Controller{ 

    protected $memberService;

    public function __construct(MemberService $memberService)
    {
        $this->memberService = $memberService;
    }

    public function index($referralcode){

    	$this->params['script'] = '';
        $this->params['cards'] = Promos::active()
                                        ->with('duration:id,duration')
                                        ->where('is_status', true) //active
                                        ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id']);
                                        
        $this->params['countries'] = Country::orderBy('name', 'asc')
                                        ->select('id', 'name', 'iso2')
                                        ->get();
                                        
        $this->params['referralcode'] = $referralcode;

       	return view('referralregistration',$this->params);

    }

    public function create(Request $request, Members $member)
    {
        //Validate input
        $request->validate([
            /*'member_email' => [
                'required',
                'email',
                Rule::unique('members', 'member_email')
                    ->where(fn ($q) => $q->where('is_active', true)
                                        ->where('is_deleted', false)),
            ],*/
            'member_fname'    => 'required',
            'member_lname'    => 'required',
            'member_email'    => 'required|email',
            'member_contactno'=> 'required',
            'card_id'         => 'required',
            'card_amount'     => 'required',
        ], [
            'member_fname.required'    => 'The first name is required.',
            'member_lname.required'    => 'The last name is required.',
            'member_email.required'    => 'The email is required.',
            'member_contactno.required'=> 'The contact number is required.',
            'card_id.required'         => 'The card is required.',
            'card_amount.required'     => 'The amount is required.',
        ]);

        DB::beginTransaction();
        try {
            //Prevent duplicate email
            if (Members::where('member_email', $request->member_email)->exists()) {
               // return ['stat' => 'error', 'msg' => 'Email address already exists.'];
            }

            //Generate random password
            $pass = MyHelper::getRandomString(6);


            $getReferral = Referrals::where('referral_code', $request->referral_code)->first();

            //Create member
            $member->fill([
                'member_username'   => str_replace(' ', '', strtoupper($request->member_fname.$request->member_lname)),
                'password'      => bcrypt($pass),
                'member_password'   => $pass,
                'member_fname'      => $request->member_fname,
                'member_mname'      => '',//$request->member_mname,
                'member_lname'      => $request->member_lname,
                'country_id'      => $request->country_id,
                'province_id'      => $request->province_id,
                'city_id'      => $request->city_id,
                'zip_code'      => $request->zip_code,
                'member_address'    => $request->member_address,
                'member_email'      => $request->member_email,
                'member_contactno'  => $request->member_contactno,
                'member_photo'      => 'assets/images/default/default-user.png',
                'member_status_id'  => 7,//pending
                'added_by_referral_id' => $getReferral->id,
            ])->save();

            $memberId = $member->id;

            //Attach promo + privileges
            $encryptedMemberPromoId = $this->assignPromoToMember($memberId, $request->card_id);


            $cardpoints = CardPoints::where('promo_id', $request->card_id)->where('description', 'Employee')->first();


            $refpts = new ReferralPoint;
            $refpts->referral_id = $getReferral->id;
            $refpts->member_id = $memberId;
            $refpts->promo_id = $request->card_id;
            $refpts->points = $cardpoints->points;
            $refpts->save();


            //Pusher
            $total = $this->memberService->getTotalsPusher();
            event(new MyEvent($total));


            DB::commit();

            return [
                'stat'            => 'success',
                'msg'             => 'The member has been successfully created.',
                'member_promo_id' => $encryptedMemberPromoId,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['stat' => 'error', 'msg' => 'Failed to create member. '.$e->getMessage()];
        }
    }


}