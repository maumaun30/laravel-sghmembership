<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helper\MyHelper;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Models\Receipt;

class ReceiptImagesController extends Controller{ 

    public function index(Request $request){
        
        $this->params['script'] = '';

        //$request->claimed_id
        $this->params['images'] = Receipt::select('id', 'claimed_id', 'receipt_image')
                                        ->where('claimed_id', $request->claimed_id)
                                        ->orderBy('id', 'asc')
                                        ->get();
		
        return view('pages.receipt',$this->params);

    }




}