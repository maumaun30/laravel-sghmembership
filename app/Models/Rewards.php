<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Rewards extends RalfModel
{

    protected $table = 'rewards';
    protected $primaryKey = 'id';

    protected $fillable = [

                          'reward', 'total_points', 'is_employee', 'is_deleted'

                      ];

    public function redemptions()
    {
        return $this->hasMany(RewardRedemption::class, 'redeem_reward_id');
    }
}
