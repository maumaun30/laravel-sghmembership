<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class ReferralPoint extends RalfModel
{

    protected $table = 'referral_points';
    protected $primaryKey = 'id';

    protected $fillable = [

                          'referral_id', 'member_id', 'promo_id', 'points', 'amount', 'date_reg'
                          ];
                          
    // Belongs to referral
    public function referral()
    {
        return $this->belongsTo(Referrals::class, 'referral_id');
    }

    // Belongs to member
    public function member()
    {
        return $this->belongsTo(Members::class, 'member_id');
    }
}
