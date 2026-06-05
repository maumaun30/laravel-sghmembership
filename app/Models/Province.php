<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Province extends RalfModel
{

    protected $table = 'states';

    protected $fillable = [

                          'country_id', 'name'

                      ];


}
