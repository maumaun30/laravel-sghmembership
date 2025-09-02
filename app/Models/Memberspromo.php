<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Memberspromo extends RalfModel
{

    protected $table = 'members_promo';

    protected $fillable = [

                          'member_id', 'promo_id', 'member_promo_code', 'member_promo_image', 'member_promo_amount', 'member_duration_id', 'membership_status_id', 'is_expired', 'date_reg', 'date_exp', 'or_number', 'or_image', 'processed_by_user_id', 'is_paid', 'payment_date', 'payment_method',

                      ];
    
    // Relation to Member
    public function member()
    {
        return $this->belongsTo(Members::class, 'member_id', 'id');
    }

    // Relation to Promo (if you have a promos table)
    public function promo()
    {
        return $this->belongsTo(Promos::class, 'promo_id', 'id');
    }

    public function promoPoints()
	{
	    return $this->hasOne(CardPoints::class, 'promo_id', 'promo_id');
	}
    
}
