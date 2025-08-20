<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Department extends RalfModel
{

    protected $table = 'departments';
    protected $primaryKey = 'id';

    protected $fillable = [

                          'department_name', 'is_deleted'

                      ];


}
