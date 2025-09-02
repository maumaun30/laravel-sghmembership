<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListsOfPrivileges extends Model
{
    protected $table = 'lists_of_privileges';

    protected $fillable = [

                          'promo_id', 'top_id', 'privilege_name', 'partner_id', 'lop_description', 'is_deleted', 'is_once_used', 'number_of_usage', 'access_id'

                      ];

    public function promo()
    {
        return $this->belongsTo(Promos::class, 'promo_id');
    }

    public function typeOfPrivilege()
    {
        return $this->belongsTo(TypeOfPrivilege::class, 'top_id');
    }

    public function coverImage()
    {
        return $this->hasOne(ListsOfPrivilegesImage::class, 'lop_id')
                    ->where('is_cover_photo', true);
    }


    public function access()
    {
        return $this->hasMany(AccessRight::class, 'lop_id', 'id');
    }

}