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
       
        return $this->hasMany(Gcimages::class, 'gc_id', 'id');
    }   


}
