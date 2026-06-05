<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Models\Referrals;
use App\Models\Members;
use App\Models\Rewards;

class MyPointsController extends Controller{ 

    public function index(Request $request){
        
        $this->params['script'] = '';


        $decryptedReferralId = Referrals::where('referral_code', $request->referral_code)->first()->id;
		
        $this->params['referralinfo'] = Referrals::where('id', $decryptedReferralId)->first();
        $year = now()->year;


        //Get all points of a referral
        $this->params['allpoints'] = Referrals::with([
                                        'points' => function ($q) use ($year) {
                                            $q->whereYear('referral_points.created_at', $year);
                                        },
                                        'rewardRedemptions' => function ($q) use ($year) {
                                            $q->whereYear('created_at', $year);
                                        }
                                    ])
                                    ->withSum([
                                        'points as total_points' => function ($q) use ($year) {
                                            $q->join('members', 'referral_points.member_id', '=', 'members.id')
                                              ->where('members.member_status_id', 1)
                                              ->whereYear('referral_points.created_at', $year);
                                        }
                                    ], 'points')
                                    ->withSum([
                                        'rewardRedemptions as total_redeemed_points' => function ($q) use ($year) {
                                            $q->whereYear('created_at', $year);
                                        }
                                    ], 'redeem_total_points')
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


        return view('pages.mypointhistory',$this->params);

    }







}