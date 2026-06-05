<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Country extends RalfModel
{

    protected $table = 'countries';

    protected $fillable = [

                          'name', 'iso2'

                      ];


}
