<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Members extends RalfModel
{

    protected $table = 'members';
    protected $primaryKey = 'id';

    protected $fillable = [

                          'account_no', 'member_username', 'member_pword', 'member_password', 'member_fname', 'member_mname', 'member_lname', 'member_address', 'member_email', 'member_contactno', 'member_photo', 'member_status_id', 'is_deleted', 'remarks', 'added_by_referral_id', 'is_added_by_admin', 'is_password_changed'

                      ];

    // A member can have many referral points
    public function referralPoints()
    {
        return $this->hasMany(ReferralPoint::class, 'member_id');
    }

    // A member may be added by a referral
    public function referral()
    {
        return $this->belongsTo(Referrals::class, 'added_by_referral_id');
    }

    // Add relation to MemberPromos
    public function promos()
    {
        return $this->hasMany(Memberspromo::class, 'member_id', 'id');
    }
}
