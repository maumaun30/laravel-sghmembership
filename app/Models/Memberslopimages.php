<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Memberslopimages extends RalfModel
{

    protected $table = 'members_lists_of_privileges_images';

    protected $fillable = [

                          'promo_id', 'top_id', 'lop_id', 'member_promo_id', 'member_top_id', 'member_lop_id', 'member_privilege_photo', 'member_is_cover_photo', 

                      ];


}
