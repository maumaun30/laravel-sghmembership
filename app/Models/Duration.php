<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Duration extends RalfModel
{

    protected $table = 'durations';
    protected $primaryKey = 'id';

    protected $fillable = [

                          'duration', 'is_deleted'

                      ];


}
