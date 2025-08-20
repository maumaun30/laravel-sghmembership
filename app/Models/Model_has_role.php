<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Model_has_role extends Model
{
    protected $table = 'model_has_roles';

    public $timestamps = false;

    protected $fillable = [

                          'role_id', 'model_type', 'model_id'

                      ];


}
