<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListsOfPrivilegesImage extends Model
{
    protected $table = 'lists_of_privileges_images';

    protected $fillable = [

                          'promo_id', 'top_id', 'lop_id', 'partner_id', 'is_cover_photo', 'privilege_photo',

                      ];

}