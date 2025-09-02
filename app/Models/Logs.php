<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logs extends Model
{
    protected $table = 'system_logs';

    protected $fillable = [

                          'user_id', 'date_created', 'logs', 'content_logs'

                      ];


}