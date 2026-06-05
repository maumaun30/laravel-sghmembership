<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class City extends RalfModel
{

    protected $table = 'cities';

    protected $fillable = [

                          'country_id', 'state_id', 'name'

                      ];


}
