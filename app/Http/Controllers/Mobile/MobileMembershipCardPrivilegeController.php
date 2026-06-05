<?php

namespace App\Http\Controllers\Mobile;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ListsOfPrivileges;
use Illuminate\Support\Facades\Crypt;

class MobileMembershipCardPrivilegeController extends Controller{ 

    public function index($promo_id){

        $this->params['script'] = '';

        try {
            $decryptedPromoId = Crypt::decrypt($promo_id);
        } catch (\Illuminate\Contracts\Encryption\DecryptException $e) {
            abort(403, 'Invalid or tampered URL.');
        }

        $this->params['details'] = ListsOfPrivileges::with([
                                            'promo',
                                            'typeOfPrivilege',
                                            'coverImage',
                                            'access.role' 
                                        ])
                                        ->where('is_active', true)
                                        ->where('is_deleted', false)
                                        ->whereHas('promo', fn($q) => $q->where('is_active', true)->where('is_deleted', false))
                                        ->where('promo_id', $decryptedPromoId)
                                        ->orderBy('top_id','asc')
                                        ->get([
                                            'id',
                                            'promo_id',
                                            'top_id',
                                            'privilege_name',
                                            'partner_id',
                                            'lop_description',
                                            'is_once_used',
                                            'number_of_usage'
                                        ]);

                                    
       return view('mobile.membership.privileges',$this->params);

    }






}