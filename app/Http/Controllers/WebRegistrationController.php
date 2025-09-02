<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Promos;
use App\Models\ListsOfPrivileges;

class WebRegistrationController extends Controller{ 

    public function index(){

    	$this->params['script'] = '<script src="assets/scripts/webregistration.event.handlers.js?ver=1.0.0"></script>';
        $this->params['cards'] = Promos::active()
                                        ->with('duration:id,duration')
                                        ->where('is_status', true) //active
                                        ->get(['id', 'promo_code', 'promo_amount', 'promo_image', 'is_status', 'duration_id']);

       	return view('webregistration',$this->params);

    }

    public function card_desc(Request $request){

        $promo_id = $request->promo_id;

        $data['details'] = ListsOfPrivileges::with([
                                'promo',
                                'typeOfPrivilege',
                                'coverImage',
                                'access.role' //important
                            ])
                            ->where('is_active', true)
                            ->where('is_deleted', false)
                            ->whereHas('promo', fn($q) => $q->where('is_active', true)->where('is_deleted', false))
                            ->where('promo_id', $promo_id)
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

        return view('preview.desc', $data); 

    }

}