<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Referrals extends RalfModel
{

    protected $table = 'referrals';
    protected $primaryKey = 'id';

    protected $fillable = [

                          'is_employee','role_id', 'referral_code', 'referral_fname', 'referral_lname', 'referral_org', 'is_deleted' 

                      ];

    // A referral has many referral points
    public function points()
    {
        return $this->hasMany(ReferralPoint::class, 'referral_id');
    }

    // A referral has many reward redemptions
    public function redemptions()
    {
        return $this->hasMany(RewardRedemption::class, 'referral_id');
    }

    // A referral can add many members
    public function addedMembers()
    {
        return $this->hasMany(Members::class, 'added_by_referral_id', 'id');
    }

    /*public function promos()
	{
	    return $this->hasMany(Memberspromo::class, 'referral_id');
	}*/
	public function rewardRedemptions()
	{
	    return $this->hasMany(RedeemRewards::class, 'referral_id');
	}


}
