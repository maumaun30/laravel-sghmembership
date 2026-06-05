<?php

namespace App\Services;

use App\Models\ListsOfPrivileges;
use App\Models\ListsOfPrivilegesImage;
use App\Models\Members;
use App\Models\Memberslop;
use App\Models\Memberslopimages;
use App\Models\Memberspromo;
use App\Models\Memberstop;
use App\Models\Promos;
use App\Models\TypeOfPrivilege;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class MemberService
{
    public function getTotalsPusher(){

    	$referrals = Members::select(
		        'members.id',
		        'members.account_no',
		        'members.member_fname',
		        'members.member_lname',
		        'referrals.referral_code',
		        'referrals.referral_fname',
		        'referrals.referral_lname',
		        'members_promo.id as member_promo_id',
		        'members_promo.member_promo_code',
		        'members_promo.created_at',
		        DB::raw('(SELECT COALESCE(COUNT(*), 0)
		                  FROM members 
		                  INNER JOIN referrals ON members.added_by_referral_id = referrals.id 
		                  INNER JOIN members_promo ON members.id = members_promo.member_id 
		                  WHERE members.member_status_id = 5 
		                    AND members.is_active = true 
		                    AND members.is_deleted = false) as total_count')
		    )
		    ->join('referrals', 'members.added_by_referral_id', '=', 'referrals.id')
		    ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
		    ->where('members.member_status_id', 5)
		    ->where('members.is_active', true)
		    ->where('members.is_deleted', false)
		    ->where('members.added_by_referral_id', '!=', 34)
		    ->orderBy('members_promo.created_at', 'desc')
		    ->get()
		    ->map(function ($item) {
		        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id);
		        return $item;
		    });

		$websites = Members::select(
		        'members.id',
		        'members.account_no',
		        'members.member_fname',
		        'members.member_lname',
		        'members_promo.id as member_promo_id',
		        'members_promo.member_promo_code',
		        'members_promo.created_at',
		        DB::raw('(SELECT COALESCE(COUNT(*), 0)
		                  FROM members 
		                  INNER JOIN members_promo ON members.id = members_promo.member_id 
		                  WHERE members.member_status_id = 5 
		                    AND members.added_by_referral_id = 34
		                    AND members.is_active = true 
		                    AND members.is_deleted = false) as total_count')
		    )
		    ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
		    ->where('members.member_status_id', 5)
		    ->where('members.is_active', true)
		    ->where('members.is_deleted', false)
		    ->where('members.added_by_referral_id', '=', 34)
		    ->orderBy('members_promo.created_at', 'desc')
		    ->get()
		    ->map(function ($item) {
		        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id);
		        return $item;
		    });

		$mobiles = Members::select(
		        'members.id',
		        'members.account_no',
		        'members.member_fname',
		        'members.member_lname',
		        'members_promo.id as member_promo_id',
		        'members_promo.member_promo_code',
		        'members_promo.created_at',
		        DB::raw('(SELECT COALESCE(COUNT(*), 0)
		                  FROM members 
		                  INNER JOIN members_promo ON members.id = members_promo.member_id 
		                  WHERE members.member_status_id = 3 
		                    AND members.is_added_by_admin = false
		                    AND members.is_active = true 
		                    AND members.is_deleted = false) as total_count')
		    )
		    ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
		    ->where('members.member_status_id', 3)
		    ->where('members.is_added_by_admin', false)
		    ->where('members.is_active', true)
		    ->where('members.is_deleted', false)
		    ->orderBy('members_promo.created_at', 'desc')
		    ->get()
		    ->map(function ($item) {
		        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id);
		        return $item;
		    });

		$paids = Members::select(
				        'members.id',
				        'members.account_no',
				        'members.member_fname',
				        'members.member_lname',
				        'referrals.referral_code',
				        'referrals.referral_fname',
				        'referrals.referral_lname',
				        'members_promo.id as member_promo_id',
				        'members_promo.member_promo_code',
				        'members_promo.created_at',
				        DB::raw('(SELECT COUNT(*) 
		                  FROM members 
		                  INNER JOIN referrals ON members.added_by_referral_id = referrals.id 
		                  INNER JOIN members_promo ON members.id = members_promo.member_id 
		                  WHERE members.member_status_id = 8 
		                    AND members.is_active = true 
		                    AND members.is_deleted = false) as total_count')
				    )
				    ->join('referrals', 'members.added_by_referral_id', '=', 'referrals.id')
				    ->join('members_promo', 'members.id', '=', 'members_promo.member_id')
				    ->where('members.member_status_id', 8) //For Approval (Paid)
				    ->where('members.is_active', true)
				    ->where('members.is_deleted', false)
				    ->where('members.added_by_referral_id', '!=', 34)//34 = Referral MIS DEPARTMENT NAMED UNDER WEBSITE
				    ->orderBy('members_promo.created_at', 'desc')
				    ->get()
				    ->map(function ($item) {
                        $item->encrypted_member_promo_id = Crypt::encrypt($item->member_promo_id); // add new field
                        return $item;
                    });

		//Combine total_count
		$totalCount = ($referrals[0]->total_count ?? 0) + ($websites[0]->total_count ?? 0) + ($mobiles[0]->total_count ?? 0) + ($paids[0]->total_count ?? 0); 

		//$this->params['referrals'] = $referrals;
		//$this->params['websites'] = $websites;
		//$this->params['mobiles'] = $mobiles;
		//$this->params['total_count'] = $totalCount;

		return $totalCount;

    }

    /**
     * Snapshot promo + privileges onto a newly created member.
     * Returns the encrypted member_promo_id (used as payment reference).
     */
    public function assignPromoToMember(int $memberId, int $promoId): string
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

        $memberPromo = Memberspromo::create([
            'member_id'           => $memberId,
            'promo_id'            => $promoId,
            'member_promo_code'   => $promo->promo_code,
            'member_promo_amount' => $promo->promo_amount,
            'member_duration_id'  => $promo->duration_id,
            'member_promo_image'  => $promo->promo_image,
        ]);

        $memberPromoId = $memberPromo->id;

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
}