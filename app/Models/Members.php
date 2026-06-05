<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

//class Members extends RalfModel
class Members extends Authenticatable
{

    use HasApiTokens, Notifiable;

    protected $table = 'members';
    protected $primaryKey = 'id';

    protected $fillable = [

                          'account_no', 'member_username', 'password', 'member_password', 'member_fname', 'member_mname', 'member_lname','country_id','province_id','city_id','zip_code', 'member_address', 'member_email', 'member_contactno', 'member_photo', 'member_status_id', 'is_deleted', 'remarks', 'added_by_referral_id', 'is_added_by_admin', 'is_password_changed'

                      ];


    public function referralPoints()
    {
        return $this->hasMany(ReferralPoint::class, 'member_id');
    }


    public function referral()
    {
        return $this->belongsTo(Referrals::class, 'added_by_referral_id');
    }


    public function promos()
    {
        return $this->hasMany(Memberspromo::class, 'member_id', 'id');
    }

  
    public function getAuthPassword()
    {
        return $this->password;
    }

}
