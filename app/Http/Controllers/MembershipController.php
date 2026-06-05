<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Memberslop;
use App\Models\Memberspromo;
use App\Models\MembersClaimed;
use App\Models\Members;
use App\Models\Receipt;
use App\Models\Settings;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class MembershipController extends Controller{ 


    public function index(Request $request){
        
    	try {
            $decryptedMemberPromoId = Crypt::decrypt($request->m);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $this->params['member_promo_id'] = $request->m;

        $this->params['script'] = '<script src="assets/scripts/membership.event.handlers.js?ver=1.0.1"></script>';
						

        //LOGS
        $memPromo = MembersPromo::with('member')
                    ->where('id', $decryptedMemberPromoId)
                    ->orderBy('id', 'desc')
                    ->first();

        $content = 'Member\'s name : '. $memPromo->member->member_fname.' '.$memPromo->member->member_lname.' <br>Card Account Number : '.$memPromo->member->account_no;

        MyHelper::log_activity('viewed membership privileges', $content);

        return view('pages.member.membership',$this->params);

    }

    public function claim_privilege(Request $request){

        //Validate request
        $request->validate([
            'receipt_no' => 'required',
            'total_amount' => 'required',
           // 'file_upload_receipt_image' => 'required',
            //'file_upload_receipt_image.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'receipt_no.required' => 'The receipt number is required.',
            'total_amount.required' => 'The amount is required.',
            //'file_upload_receipt_image.*.required' => 'The image is required.',
            //'file_upload_receipt_image.*.image' => 'The uploaded file must be an image.',
            //'file_upload_receipt_image.*.mimes' => 'Allowed formats: JPG, JPEG, PNG, WEBP.',
            //'file_upload_receipt_image.*.max' => 'Each file must not exceed 2MB.'
        ]);

        
        $x = 0;
        if ($request->filled('items_images')) {
            foreach ($request->items_images as $img) {
                    $x++;
            }
        }

        if($x < 1){
            $request->validate([
                'file_upload_receipt_image' => 'required',
            ], [
                'file_upload_receipt_image.required' => 'The image is required.',
            ]);
        }


        try {
            $decryptedMemberPromoId = Crypt::decrypt($request->member_promo_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }


        $image = new Receipt;

        $settings = Settings::orderBy('id', 'desc')->first();

        $totalPurchase = $request->total_amount;

        $pointsEarned = floor($totalPurchase / $settings->every_spent);

        $claim = MembersClaimed::create([
            'member_promo_id' => $decryptedMemberPromoId,
            'member_lop_id' => $request->member_promo_privilege_id,
            'member_id'  => $request->member_id,
            'date_claimed' => Carbon::now(), 
            'user_id_of_company' => Auth::id(),
            'remarks' => '',
            'receipt_no' => $request->receipt_no,
            'total_amount' => $totalPurchase,
            'every_spent' => $settings->every_spent,
            'points_earned' => $pointsEarned,
        ]);

        // insert privilege images
        if ($request->filled('items_images')) {
            foreach ($request->items_images as $img) {
                $image->create([
                    'claimed_id'     => $claim->id,
                    'receipt_image'  => $img,
                ]);
            }
        }


        //LOGS
        $memInfo = Members::where('id', $request->member_id)->first();

        $promoPrivilege = Memberslop::where('id', $request->member_promo_privilege_id)->first();

        $content = 'Member\'s name : '. $memInfo->member_fname.' '.$memInfo->member_lname.' <br>Privilege : <br>'.$promoPrivilege->member_lop_description;

        MyHelper::log_activity('completed the member’s request to claim the privilege', $content);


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
                                        'a.receipt_no',
                                        'a.total_amount',
                                        'a.every_spent',
                                        'a.points_earned',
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

    public function upload_receipt_images(Request $request)
    {
        $allowed = ['png', 'jpg', 'jpeg', 'bmp', 'gif'];
        $directory = 'assets/images/receipts/';
        $responseHtml = '';

        if ($request->hasFile('file_upload_receipt_image')) {
            $x = 0;

            foreach ($request->file('file_upload_receipt_image') as $file) {
                $x++;

                $extension = strtolower($file->getClientOriginalExtension());

                // validate extension
                if (!in_array($extension, $allowed)) {
                    return response()->json([
                        'stat' => 'error',
                        'title' => 'Invalid!',
                        'msg' => 'Image is invalid. Please select a valid photo!',
                    ]);
                }

                // generate unique name
                $serverFileName = uniqid('', true) . '.' . $extension;
                $filePath = $directory . $serverFileName;

                // move file
                $file->move(public_path($directory), $serverFileName);

                // build HTML (like PHP version)
                $responseHtml .= '
                    <tr>
                        <td style="padding-bottom:10px;">
                            <img class="receipt_image" style="height:150px;width:180px;" src="' . $filePath . '">
                        </td>
                        <td style="padding-bottom:10px;">
                            <button type="button" style="margin-left:70px;" id="btn_remove_photo" 
                                class="btn btn-default ladda-button btn_remove_photox" 
                                data-style="expand-left" data-spinner-color="white" data-size="l">
                                Remove Photo
                            </button>
                        </td>
                    </tr>
                ';
            }

            return response($responseHtml, 200)->header('Content-Type', 'text/html');
        }

        return response()->json([
            'stat' => 'error',
            'title' => 'No file!',
            'msg' => 'No file uploaded!',
        ]);
    }



    public function change_sha1_to_bcrypt(){

        $members = Members::whereNotNull('member_password')
                ->select('id', 'member_password', 'password')
                ->get();

        foreach($members as $m){

            $update_member = [

                'password'  => bcrypt($m->member_password),
            ];

            Members::where('id', $m->id)->update($update_member);
        }
    }

}