<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Promos extends RalfModel
{

    protected $table = 'promos';
    protected $primaryKey = 'id';

    protected $fillable = [

                          'promo_code', 'promo_amount', 'is_status', 'promo_image', 'duration_id', 'is_deleted'

                      ];

   	//Relationship with Duration
    public function duration()
    {
        return $this->belongsTo(Duration::class, 'duration_id');
    }
    
    public function cardpoints()
    {
        return $this->hasMany(CardPoints::class, 'promo_id');
    }

    public function promoPoints()
    {
        return $this->hasOne(CardPoints::class, 'promo_id', 'promo_id');
    }

}
