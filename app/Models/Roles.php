<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Roles extends RalfModel
{
    protected $table = 'roles';
    protected $primaryKey = 'id'; //role_id

    protected $fillable = [

                          'name', 'is_deleted'

                      ];

}
