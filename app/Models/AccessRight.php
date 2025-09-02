<?php 

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AccessRight extends Model
{
    protected $table = 'access_rights';

    protected $fillable = [

                          'lop_id', 'role_id'

                      ];

    public function role()
    {
        return $this->belongsTo(Roles::class, 'role_id');
    }
}