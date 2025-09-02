<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;

class Memberslop extends RalfModel
{

    protected $table = 'members_lists_of_privileges';

    protected $fillable = [

                          'promo_id', 'top_id', 'lop_id', 'member_promo_id', 'member_top_id', 'member_partner_id', 'member_privilege_name', 'member_lop_description', 'member_is_once_used', 'member_number_of_usage'

                      ];

    public function memberPromo()
    {
        return $this->belongsTo(Memberspromo::class, 'member_promo_id');
    }

    public function typeOfMemberPrivilege()
    {
        return $this->belongsTo(Memberstop::class, 'member_top_id');
    }    
    
    public function coverMemberImage()
    {
        return $this->hasOne(Memberslopimages::class, 'member_lop_id')
                    ->where('member_is_cover_photo', true);
    } 

    public function access()
    {
        return $this->hasMany(AccessRight::class, 'lop_id', 'id');
    }     

    public function claims()
    {
        return $this->hasMany(MembersClaimed::class, 'member_lop_id');
    }        
}
