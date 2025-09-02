<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TypeOfPrivilege extends Model
{
    protected $table = 'types_of_privileges';

    protected $fillable = [

                          'promo_id', 'type_of_privilege', 'type_of_privilege_image', 'type_of_privilege_desc', 'is_deleted'

                      ];

    public function promo()
	{
	    return $this->belongsTo(Promos::class, 'promo_id');
	}
}