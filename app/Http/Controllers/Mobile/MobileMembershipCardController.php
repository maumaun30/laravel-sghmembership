<?php

namespace App\Http\Controllers\Mobile;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Promos;

class MobileMembershipCardController extends Controller{ 

    public function index(){

        $this->params['script'] = '';

        $this->params['cards'] = Promos::active()
				                    ->whereHas('cardpoints', function ($query) {
				                        $query->where('description', 'Employee');
				                    })
				                    ->with([
				                        'duration:id,duration',
				                        'cardpoints' => function ($query) {
				                            $query->select('id', 'promo_id', 'description', 'points', 'amount')
				                                  ->where('description', 'Employee'); // filter here too if you only want matching cardpoints
				                        }
				                    ])
				                    ->orderBy('id', 'ASC')
				                    ->get([
				                        'id',
				                        'promo_code',
				                        'promo_amount',
				                        'promo_image',
				                        'is_status',
				                        'duration_id'
				                    ]);
                                    
       return view('mobile.membership.cards',$this->params);

    }






}