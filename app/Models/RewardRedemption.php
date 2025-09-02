<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class RewardRedemption extends RalfModel
{

    protected $table = 'reward_redeemption';
    protected $primaryKey = 'id';

    protected $fillable = [

                          'referral_id', 'redeem_reward_id', 'redeem_total_points', 'amount', 'date_redeemed', 'serial_no', 'request_form', 'is_deleted'
                          ];

    // Belongs to referral
    public function referral()
    {
        return $this->belongsTo(Referrals::class, 'referral_id');
    }

    public function reward()
    {
        return $this->belongsTo(Rewards::class, 'redeem_reward_id');
    }


    public function gcImages()
    {
       // link gc_images.gc_id to reward_redeemption.id
        return $this->hasMany(GcImages::class, 'gc_id', 'id');
    }   


}
