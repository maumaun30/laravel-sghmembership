<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class RedeemRewards extends RalfModel
{

    protected $table = 'reward_redeemption';

    protected $fillable = [

                          'referral_id', 'redeem_reward_id', 'redeem_total_points', 'date_redeemed', 'serial_no','amount', 'is_deleted'

                      ];

                   
}
