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
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Exception;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Crypt;
 use Illuminate\Support\Facades\Log;

class NewMemberController extends Controller
{

    public function index()
    {
        $this->params['script'] = '<script src="assets/scripts/newmember.event.handlers.js?ver=1.0.0"></script>';

        $this->params['cards'] = Promos::active()
                                        ->with('duration:id,duration')
                                        ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id']);

        //LOGS
        MyHelper::log_activity('viewed new member', 'New member Panel');

        return view('pages.member.new',$this->params);
    }

    public function card_desc(Request $request){

        $promo_id = $request->promo_id;

        $data['details'] =  ListsOfPrivileges::with([
                                'promo',
                                'typeOfPrivilege',
                                'coverImage',
                                'access.role' //important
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
        
        Log::info('Create member request received', ['data' => $request->all()]);

        DB::beginTransaction();
        try {
            //Prevent duplicate email
            if (Members::where('member_email', $request->member_email)->exists()) {
                //return ['stat' => 'error', 'msg' => 'Email address already exists.'];
            }

            //Generate random password
            $pass = MyHelper::getRandomString(6);
            Log::debug('Generated random password', ['password' => $pass]);

            //Create member
            $member->fill([
                'member_username'   => str_replace(' ', '', strtoupper($request->member_fname.$request->member_lname)),
                'password'      => bcrypt($pass),
                'member_password'   => $pass,
                'member_fname'      => $request->member_fname,
                'member_mname'      => $request->member_mname,
                'member_lname'      => $request->member_lname,
                'member_address'    => $request->member_address,
                'member_email'      => $request->member_email,
                'member_contactno'  => $request->member_contactno,
                'member_photo'      => $request->member_photo,
                'member_status_id'  => 1, // Active
                'is_added_by_admin' => true,
            ])->save();
            
            Log::info('Member created successfully', ['member_id' => $member->id]);

            $memberId = $member->id;

            //Attach promo + privileges
            $encryptedMemberPromoId = $this->assignPromoToMember($memberId, $request->card_id);
            Log::debug('Promo assigned', ['promo_id' => $request->card_id, 'member_promo_id' => $encryptedMemberPromoId]);

            //Log activity
            $this->logAction(Auth::id(), $memberId, "added a new member");
            Log::info('Action logged', ['user_id' => Auth::id(), 'member_id' => $memberId]);

            //LOGS
            $card = Promos::where('id', $request->card_id)->first();
             Log::debug('Promo fetched', ['card' => $card]);

            $content = 'Member\'s name : '. $request->member_fname.' '.$request->member_lname.' <br>Membership Card : '.$card->promo_code.' <br>Payment Status : Unpaid';

            MyHelper::log_activity('added a new member', $content);


            DB::commit();
            
            Log::info('Transaction committed successfully');

            return [
                'stat'            => 'success',
                'msg'             => 'The member has been successfully created.',
                'member_promo_id' => $encryptedMemberPromoId,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Failed to create member', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
        
            return ['stat' => 'error', 'msg' => 'Failed to create member. '.$e->getMessage()];
        }
    }

    /**
     * Assign promo + privileges to a new member
     */
    private function assignPromoToMember($memberId, $promoId)
    {
        $promo = Promos::select(
            'promos.id',
            'promos.promo_code',
            'promos.promo_amount',
            'promos.promo_image',
            'promos.duration_id',
            'durations.duration'
        )
        ->join('durations', 'promos.duration_id', '=', 'durations.id')
        ->where('promos.is_active', true)
        ->where('promos.is_deleted', false)
        ->where('promos.id', $promoId)
        ->firstOrFail();

        //Create member promo
        $memberPromo = Memberspromo::create([
            'member_id'           => $memberId,
            'promo_id'            => $promoId,
            'member_promo_code'   => $promo->promo_code,
            'member_promo_amount' => $promo->promo_amount,
            'member_duration_id'  => $promo->duration_id,
            'member_promo_image'  => $promo->promo_image,
        ]);

        $memberPromoId = $memberPromo->id;

        //Add privilege types
        $types = TypeOfPrivilege::where('promo_id', $promoId)
                    ->where('is_active', true)
                    ->where('is_deleted', false)
                    ->get();

        foreach ($types as $top) {
            $memberTop = Memberstop::create([
                'promo_id'                       => $promoId,
                'member_promo_id'                => $memberPromoId,
                'top_id'                         => $top->id,
                'member_type_of_privilege'       => $top->type_of_privilege,
                'member_type_of_privilege_image' => $top->type_of_privilege_image,
                'member_type_of_privilege_desc'  => $top->type_of_privilege_desc,
            ]);

            //Add privileges under this type
            $privileges = ListsOfPrivileges::where('promo_id', $promoId)
                            ->where('top_id', $top->id)
                            ->where('is_active', true)
                            ->where('is_deleted', false)
                            ->get();

            foreach ($privileges as $lop) {
                $memberLop = Memberslop::create([
                    'promo_id'               => $promoId,
                    'top_id'                 => $lop->top_id,
                    'lop_id'                 => $lop->id,
                    'member_promo_id'        => $memberPromoId,
                    'member_top_id'          => $memberTop->id,
                    'member_partner_id'      => $lop->partner_id,
                    'member_privilege_name'  => $lop->privilege_name,
                    'member_lop_description' => $lop->lop_description,
                    'member_is_once_used'    => $lop->is_once_used,
                    'member_number_of_usage' => $lop->number_of_usage,
                ]);

                //Add privilege images
                $images = ListsOfPrivilegesImage::where('promo_id', $promoId)
                            ->where('lop_id', $lop->id)
                            ->get();

                foreach ($images as $lopimg) {
                    Memberslopimages::create([
                        'promo_id'               => $promoId,
                        'top_id'                 => $lop->top_id,
                        'lop_id'                 => $lop->id,
                        'member_promo_id'        => $memberPromoId,
                        'member_top_id'          => $memberTop->id,
                        'member_lop_id'          => $memberLop->id,
                        'member_privilege_photo' => $lopimg->privilege_photo,
                        'member_is_cover_photo'  => $lopimg->is_cover_photo,
                    ]);
                }
            }
        }

        return Crypt::encrypt($memberPromoId);
    }

    /**
     * Write activity logs
     */
    private function logAction($userId, $memberId, $action)
    {
        $user   = User::findOrFail($userId);
        $member = Members::findOrFail($memberId);

        Logs::create([
            'user_id'      => $userId,
            'date_created' => now(),
            'logs'         => "{$user->user_fname} {$user->user_lname} {$action}",
            'content_logs' => "Member's name: {$member->member_fname} {$member->member_lname}",
        ]);
    }


}
