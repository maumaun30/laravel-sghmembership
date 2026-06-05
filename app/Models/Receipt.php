<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receipt extends Model
{
    protected $table = 'receipt_images';

    protected $fillable = [

                          'claimed_id', 'receipt_image'

                      ];



}