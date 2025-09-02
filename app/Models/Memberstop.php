<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Memberstop extends RalfModel
{

    protected $table = 'members_types_of_privileges';

    protected $fillable = [

                          'promo_id', 'top_id', 'member_promo_id',  'member_type_of_privilege', 'member_type_of_privilege_image', 'member_type_of_privilege_desc', 'is_deleted',

                      ];


}
