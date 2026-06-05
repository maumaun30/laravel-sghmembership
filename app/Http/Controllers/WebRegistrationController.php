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
use App\Models\Country;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Helper\MyHelper;
use App\Services\MemberService;
use Illuminate\Support\Facades\Crypt;

class WebRegistrationController extends Controller{

    public function __construct(private MemberService $memberService) {}

    public function index(){

    	$this->params['script'] = '<script src="assets/scripts/webregistration.event.handlers.js?ver=1.0.3"></script>';
        $this->params['cards'] = Promos::active()
                                        ->with('duration:id,duration')
                                        ->where('is_status', true) //active
                                        ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id']);

        $this->params['countries'] = Country::orderBy('name', 'asc')
                                        ->select('id', 'name', 'iso2')
                                        ->get();
                                        

       	return view('webregistration',$this->params);

    }

    public function card_desc(Request $request){

        $promo_id = $request->promo_id;

        $data['details'] = ListsOfPrivileges::with([
                                'promo',
                                'typeOfPrivilege',
                                'coverImage',
                                'access.role' 
                            ])
                            ->where('is_active', true)
                            ->where('is_deleted', false)
                            ->whereHas('promo', fn($q) => $q->where('is_active', true)->where('is_deleted', false))
                            ->where('promo_id', $promo_id)
                            ->orderBy('top_id','asc')
                            ->get([
                                'id',
                                'promo_id',
                                'top_id',
                                'privilege_name',
                                'partner_id',
                                'lop_description',
                                'is_once_used',
                                'number_of_usage'
                            ]);

        return view('preview.desc', $data); 

    }

    public function create(Request $request, Members $member)
    {
     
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
            'country_id'     => 'required',
            'province_id'     => 'required',
            'city_id'     => 'required',
            'member_address'     => 'required',
            'zip_code'     => 'required',

        ], [
            'member_fname.required'    => 'The first name is required.',
            'member_lname.required'    => 'The last name is required.',
            'member_email.required'    => 'The email is required.',
            'member_contactno.required'=> 'The contact number is required.',
            'card_id.required'         => 'The card is required.',
            'card_amount.required'     => 'The amount is required.',
            'country_id.required'     => 'The country is required.',
            'province_id.required'     => 'The province is required.',
            'city_id.required'     => 'The city is required.',
            'member_address.required'     => 'The address is required.',
            'zip_code.required'  => 'The zip code is required.',
        ]);

        DB::beginTransaction();
        try {
            //Prevent duplicate email
            if (Members::where('member_email', $request->member_email)->where('is_active', true)->where('is_deleted',false)->exists()) {
                //return ['stat' => 'error', 'msg' => 'Email address already exists.'];
            }


            $pass = MyHelper::getRandomString(6);

            //Create member
            $member->fill([
                'member_username'   => str_replace(' ', '', strtoupper($request->member_fname.$request->member_lname)),
                'password'          => bcrypt($pass),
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
                'added_by_referral_id' => 34,
            ])->save();

            $memberId = $member->id;

            //Attach promo + privileges
            $encryptedMemberPromoId = $this->memberService->assignPromoToMember($memberId, $request->card_id);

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