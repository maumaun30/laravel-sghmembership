<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Referrals;
use App\Models\Members;
use App\Models\Gcimages;
use App\Models\Rewards;
use App\Models\RedeemRewards;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Helper\MyHelper;

class ViewReferralController extends Controller{ 


    public function index(Request $request){
        
    	try {
            $decryptedReferralId = Crypt::decrypt($request->r);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $this->params['script'] = '<script src="assets/scripts/viewreferral.event.handlers.js?ver=1.0.0"></script>';

        $this->params['encryptedReferralId'] = $request->r;

        $this->params['referralinfo'] = Referrals::where('id', $decryptedReferralId)->first();

        //Get all points of a referral
        $this->params['allpoints'] = Referrals::with('points', 'rewardRedemptions')
                                            ->withSum(['points as total_points' => function ($q) {
                                                $q->join('members', 'referral_points.member_id', '=', 'members.id')
                                                  ->where('members.member_status_id', 1);
                                            }], 'points')
                                            ->withSum('rewardRedemptions as total_redeemed_points', 'redeem_total_points')
                                            ->find($decryptedReferralId);
                 

        //Get all redemptions of a referral
        $this->params['allredemptions']  =  Referrals::with([
                                                    'redemptions.reward',
                                                    'redemptions.gcImages'
                                                ])
                                                ->findOrFail($decryptedReferralId)
                                                ->redemptions;


        // Get referral with related members and promos (paid only)
        $referral = Referrals::with([
            'addedMembers.promos' => function ($q) {
                $q->where('is_paid', true)->with('promoPoints');
            }
        ])->find($decryptedReferralId);

        //$allmembers = $referral->addedMembers;

        $allmembers = $referral->addedMembers->where('member_status_id', 1);

        // group promos by month (Y-m)
        $monthlySummary = $allmembers->flatMap->promos
            ->groupBy(fn($promo) => \Carbon\Carbon::parse($promo->payment_date)->format('Y-m'))
            ->map(function ($promos) {
                return [
                    'total_members' => $promos->pluck('member_id')->unique()->count(),
                    'total_points'  => $promos->sum(fn($promo) => optional($promo->promoPoints)->points ?? 0),
                ];
            });

        $this->params['allmembers'] = $allmembers;
        $this->params['monthlySummary'] = $monthlySummary;


        //Get referral and points of a member
        $this->params['referralandpoints'] = Members::with('referralPoints.referral')->find($decryptedReferralId);


        $this->params['rewards'] = Rewards::orderBy('total_points', 'asc')
                                            ->where('is_active', true)
                                            ->where('is_deleted', false)
                                            ->get();


        //LOGS
        MyHelper::log_activity('viewed referral information', 'Referral Information Panel');
                                            
        return view('pages.referral.view',$this->params);

    }


    public function upload_gc_images(Request $request)
    {
        $allowed = ['png', 'jpg', 'jpeg', 'bmp', 'gif'];
        $directory = 'assets/images/request_form/';
        $responseHtml = '';

        if ($request->hasFile('file_upload_gc_image')) {
            $x = 0;

            foreach ($request->file('file_upload_gc_image') as $file) {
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


                $serverFileName = uniqid('', true) . '.' . $extension;
                $filePath = $directory . $serverFileName;


                $file->move(public_path($directory), $serverFileName);


                $responseHtml .= '
                    <tr>
                        <td style="padding-bottom:10px;">
                            <img class="gc_image" style="height:150px;width:180px;" src="' . $filePath . '">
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

    public function getGcImages(Request $request)
    {
        $records = Gcimages::select(
                        'id',
                        'gc_id',
                        'gc_image'
                    )
                    ->where('gc_id', $request->gc_id)
                    ->orderBy('id', 'asc')
                    ->get();

        $x = 0;
        $html = '';

        foreach ($records as $qwer) {
            $x++;

            if ($qwer->gc_image != '') {
                $html .= '
                    <tr>
                        <td style="padding-bottom:10px;">
                            <img class="gc_image" style="height:150px;width:180px;" src="' . $qwer->gc_image . '">
                        </td>
                        <td style="padding-bottom:10px;">
                            <button type="button" style="margin-left:70px;" id="btn_remove_photo" 
                                class="btn btn-default ladda-button btn_remove_photox asdfsss" 
                                data-style="expand-left" data-spinner-color="white" data-size="l">
                                Remove Photo
                            </button>
                        </td>
                    </tr>
                ';
            }
        }

        return response($html, 200)->header('Content-Type', 'text/html');
    }

    public function create_redeem(Request $request)
    {

        $request->validate([
            'serial_no' => 'required|string',
        ],
        ['serial_no.required' => 'The serial no. is required.']);

        DB::beginTransaction();

        try {
            $image = new Gcimages;
            $redeem = new RedeemRewards;

            $str = explode("#", $request->redeem); //_memberReferralRewardTotalpts
            
            $redeem->referral_id = $str[0];
            $redeem->redeem_reward_id = $str[1];
            $redeem->redeem_total_points = $str[2];
            $redeem->date_redeemed = \Carbon\Carbon::now()->format('Y-m-d H:i:s');
            $redeem->serial_no = $request->serial_no;
            $redeem->request_form = 'new-feature';

            $redeem->save();

            // insert privilege images
            if ($request->filled('items_images')) {
                $imgs   = $request->items_images;//explode(',', $request->items_images);

                foreach ($imgs as  $img) {
                    $image->create([
                        'gc_id'    => $redeem->id,
                        'gc_image'  => $img,
                    ]);
                }
            }

            //LOGS
            $refInfo = Referrals::where('id', $str[0])->first();
            $rewardInfo = Rewards::where('id', $str[1])->first();

            $content = 'Referral\'s name : '. $refInfo->referral_fname.' '.$refInfo->referral_lname.' <br>Reward : '.$rewardInfo->reward.' <br>Redeem Points : '.$str[2].' <br>GC Serial No : '.$request->serial_no;

            MyHelper::log_activity('processed a referral reward claim.', $content);

            DB::commit();

            return [
                'referral_id' => Crypt::encrypt($str[0]),
                'stat'      => 'success',
                'msg'       => 'The reward has been successfully claimed.',
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['stat' => 'error', 'msg' => 'Failed to create member. '.$e->getMessage()];
        }
   
    }

    public function update_redeem(Request $request)
    {
        $image = new Gcimages;
        $redeem = new RedeemRewards;

        RedeemRewards::where('id', $request->redeem_id)->update([
                'serial_no'    => $request->serial_no,
                'request_form' => 'new-feature',

            ]);

        $gc_delete = $image::where('gc_id', $request->redeem_id);
        $gc_delete->delete();

        // insert gc images
        if ($request->filled('items_images')) {
            $imgs   = $request->items_images;//explode(',', $request->items_images);

            foreach ($imgs as  $img) {
                $image->create([
                    'gc_id'    => $request->redeem_id,
                    'gc_image'  => $img,
                ]);
            }
        }

        $getReferralInfo = RedeemRewards::where('id', $request->redeem_id)->first();


         //LOGS
        $refInfo = Referrals::where('id', $getReferralInfo->referral_id)->first();
        $rewardInfo = Rewards::where('id', $getReferralInfo->redeem_reward_id)->first();

        $content = 'Referral\'s name : '. $refInfo->referral_fname.' '.$refInfo->referral_lname.' <br>Reward : '.$rewardInfo->reward.' <br>Redeem Points : '.$getReferralInfo->redeem_total_points.' <br>GC Serial No : '.$request->serial_no;

        MyHelper::log_activity('updated and uploaded the request form.', $content);

        return [
            'referral_id' => Crypt::encrypt($getReferralInfo->referral_id),
            'stat'      => 'success',
            'msg'       => 'The reward has been successfully claimed.',
        ];
    }





























}