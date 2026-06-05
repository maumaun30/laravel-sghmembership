<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Rewards;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Helper\MyHelper;

class RewardController extends Controller{

    public function index(){

        $this->params['script'] = '<script src="assets/scripts/reward.event.handlers.js?ver=1.0.0"></script>';

        //LOGS
        MyHelper::log_activity('viewed rewards', 'Rewards Panel');

        return view('pages.reward',$this->params);

    }

    public function show(){

        $response['data'] = Rewards::orderBy('total_points', 'asc')
					         ->get();

        return $response;

    }    


    public function create(Request $request, Rewards $reward){

        $request->validate([
            'reward' => 'required|string',
            'total_points' => 'required|integer',
            'is_employee' => 'required|integer',
        ],
        ['is_employee.required' => 'The reward is required.',
        'total_points.required' => 'The points is required.',
        'reward.required' => 'The reward is required.']);

        $reward->reward = $request->reward;
        $reward->total_points = $request->total_points;
        $reward->is_employee = $request->is_employee;
        $reward->save();

        $response['row_added'] = Rewards::where('id', $reward->id)
                                        ->first();

        $response['stat'] = 'success';
        $response['msg'] = 'The reward was successfully created.';

        //LOGS
        MyHelper::log_activity('added a new reward', 'Reward : '.$request->reward);

        return $response;

    }

    public function update(Request $request, Rewards $reward){

        $request->validate([
            'reward' => [
                'required',
                Rule::unique('rewards') // make sure table name matches DB
                    ->where(fn ($query) => $query->where('reward', $request->reward))
                    ->ignore($request->reward_id, 'id') // ignore by primary key
            ],
            'total_points' => 'required|integer',
            'is_employee' => 'required|integer'

        ],
        ['is_employee.required' => 'The reward is required.',
        'total_points.required' => 'The points is required.',
        'reward.required' => 'The reward is required.']);

        $update = [
                    'reward' => $request->reward,
                    'total_points' => $request->total_points,
                    'is_employee' => $request->is_employee,
                ]; 


        $reward::where('id', $request->reward_id)->update($update);

        
        $response['stat']        = 'success';
        $response['msg']         = 'The reward was successfully updated.';
        $response['row_updated']   = Rewards::where('id', $request->reward_id)
                                        ->first();

        //LOGS
        MyHelper::log_activity('updated a reward', 'Reward : '.$request->reward);

        return $response;

    } 

    public function destroy(Request $request, Rewards $reward){

        $update = [
            'is_deleted' => true 
        ];

        $reward::where('id', $request->reward_id)->update($update);

        $response['stat']        = 'success';
        $response['msg']         = 'The reward was successfully deleted!';

        //LOGS
        $rewardInfo = Rewards::where('id', $request->reward_id)->first();

        MyHelper::log_activity('removed a reward', 'Reward : '.$rewardInfo->reward);

        return $response;

    }



}