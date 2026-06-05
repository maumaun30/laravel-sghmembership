<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Settings extends RalfModel
{

    protected $table = 'settings';

    protected $fillable = [

                          'every_spent'

                      ];


}
