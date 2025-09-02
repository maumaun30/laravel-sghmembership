<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class CardPoints extends RalfModel
{

    protected $table = 'promo_points';
    protected $primaryKey = 'id';

    protected $fillable = [

                          'promo_id', 'description', 'points', 'amount', 'is_deleted'

                      ];


	public function promo()
	{
	    return $this->belongsTo(Promos::class, 'promo_id');
	}
}
