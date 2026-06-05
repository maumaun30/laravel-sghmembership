<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembersClaimed extends Model
{
    protected $table = 'members_claimed';

    protected $fillable = [

                          'member_promo_id', 'member_lop_id', 'member_id', 'date_claimed', 'user_id_of_company', 'remarks', 'receipt_no', 'total_amount', 'every_spent', 'points_earned'

                      ];

    public function user()
	{
	    return $this->belongsTo(User::class, 'user_id_of_company');
	}

}