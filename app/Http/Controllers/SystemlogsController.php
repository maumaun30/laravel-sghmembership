<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//use App\Models\Memberspromo;
use App\Models\Logs;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SystemlogsController extends Controller{ 


    public function index(){
        
        $this->params['script'] = '<script src="assets/scripts/systemlogs.event.handlers.js?ver=1.0.0"></script>';
        
        return view('pages.logs.system',$this->params);

    }

    public function show(Logs $log){

        $response['data'] = DB::table('system_logs as a')
						    ->join('users as b', 'a.user_id', '=', 'b.id')
						    ->select(
						        'a.id',
						        'a.user_id',
						        'a.date_created',
						        'a.logs',
						        'a.content_logs',
						        'b.user_fname',
						        'b.user_lname'
						    )
						    ->orderByDesc('a.id')
						    ->get();

        return $response;

    }

}