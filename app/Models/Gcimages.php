<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Gcimages extends RalfModel
{

    protected $table = 'gc_images';

    protected $fillable = [

                          'gc_id', 'gc_image'

                      ];


}
