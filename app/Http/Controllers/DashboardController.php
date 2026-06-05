<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Memberspromo;
use App\Models\Referrals;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Helper\MyHelper;

class DashboardController extends Controller{ 


    public function index(){
        

        $this->params['script'] = '<script src="assets/plugins/chartjs/Chart.min.js"></script><script src="assets/scripts/dashboard.event.handlers.js?ver=1.0.9"></script>';

        $this->params['allyears'] = DB::table('members_promo')
									    ->select(DB::raw('YEAR(payment_date) AS allyears'))
									    ->whereNotNull('payment_date')
									    ->groupBy('allyears')
									    ->orderBy('allyears', 'ASC')
									    ->get();
        //LOGS
        MyHelper::log_activity('viewed dashboard', 'Dashboard panel');

        return view('pages.dashboard',$this->params);

    }

    public function get_chart(Request $request)
	{
	    $year = $request->s_year;
	    $prevYear = $year - 1;

	    // Build months table
	    $monthsQuery = DB::raw("(
	        SELECT 1 AS monthnum, 'January' AS monthname UNION ALL
	        SELECT 2, 'February' UNION ALL
	        SELECT 3, 'March' UNION ALL
	        SELECT 4, 'April' UNION ALL
	        SELECT 5, 'May' UNION ALL
	        SELECT 6, 'June' UNION ALL
	        SELECT 7, 'July' UNION ALL
	        SELECT 8, 'August' UNION ALL
	        SELECT 9, 'September' UNION ALL
	        SELECT 10, 'October' UNION ALL
	        SELECT 11, 'November' UNION ALL
	        SELECT 12, 'December'
	    ) as m");

	    // Current year totals
	    $currentYearData = DB::table($monthsQuery)
	        ->leftJoin('members_promo as o', function ($join) use ($year) {
	            $join->on(DB::raw('MONTH(o.payment_date)'), '=', 'm.monthnum')
	                 ->whereYear('o.payment_date', $year)
	                 ->where('o.is_paid', true);
	        })
	        ->select('m.monthname', DB::raw('COALESCE(SUM(o.member_promo_amount), 0) as gtotal'), 'm.monthnum')
	        ->groupBy('m.monthnum', 'm.monthname')
	        ->orderBy('m.monthnum')
	        ->get();

	    // Previous year totals
	    $prevYearData = DB::table($monthsQuery)
	        ->leftJoin('members_promo as o', function ($join) use ($prevYear) {
	            $join->on(DB::raw('MONTH(o.payment_date)'), '=', 'm.monthnum')
	                 ->whereYear('o.payment_date', $prevYear)
	                 ->where('o.is_paid', true);
	        })
	        ->select('m.monthname', DB::raw('COALESCE(SUM(o.member_promo_amount), 0) as gtotal'), 'm.monthnum')
	        ->groupBy('m.monthnum', 'm.monthname')
	        ->orderBy('m.monthnum')
	        ->get();

	    return response()->json([
	        'months' => $currentYearData->pluck('monthname'),
	        'currentYearTotals' => $currentYearData->pluck('gtotal'),
	        'previousYearTotals' => $prevYearData->pluck('gtotal'),
	        'currentYear' => $year,
	        'previousYear' => $prevYear
	    ]);
	}


    public function get_membership_stats(Request $request)
	{
	    $year = $request->s_year ?? date('Y');


	    $data = DB::table('promos as p')
                ->leftJoin('members_promo as t1', function($join) {
                    $join->on('t1.promo_id', '=', 'p.id')
                         ->where('t1.membership_status_id', 1)
                         ->where('t1.is_paid', true); 
                })
                ->leftJoin('members as t5', 't1.member_id', '=', 't5.id')
                ->select(
                    'p.id as promo_id',
                    'p.promo_code',
                    DB::raw('MONTH(t1.date_reg) as month_num'),
                    DB::raw('COUNT(t1.id) as cardstotal')
                )
                ->where('p.is_active', true)
                ->where('p.is_deleted', false)
                ->whereYear('t1.date_reg', $year)
                ->where('t1.is_paid', true) // filter here
                //->where('t5.member_status_id', 1)
                ->groupBy('p.id', 'p.promo_code', DB::raw('MONTH(t1.date_reg)'))
                ->orderBy('p.promo_code')
                ->orderBy(DB::raw('MONTH(t1.date_reg)'))
                ->get();


	    return response()->json([
	        'success' => true,
	        'year' => $year,
	        'data' => $data
	    ]);
	}

    public function get_highest_referrals(Request $request){
	    $year = date('Y');
	    $month = date('m'); 

	    $response = Referrals::query()
	        ->where('is_active', true)
	        ->where('is_deleted', false)
	        ->whereNull('role_id')
	        ->where('id', '<>', 34)
	        ->select(
	            'referral_fname',
	            'referral_lname',
	            DB::raw("(
	                SELECT COALESCE(SUM(t2.points), 0)
	                FROM referral_points AS t2
	                INNER JOIN members AS m2 ON t2.member_id = m2.id
	                WHERE t2.referral_id = referrals.id
	                AND m2.member_status_id = 1
	                AND YEAR(t2.created_at) = {$year}
	            ) AS total_referral_points"),
	            DB::raw("(
	                (
	                    SELECT COALESCE(SUM(t2.points), 0)
	                    FROM referral_points AS t2
	                    INNER JOIN members AS m2 ON t2.member_id = m2.id
	                    WHERE t2.referral_id = referrals.id
	                    AND m2.member_status_id = 1
	                    AND YEAR(t2.created_at) = {$year}
	                )
	                -
	                (
	                    SELECT COALESCE(SUM(t3.redeem_total_points), 0)
	                    FROM reward_redeemption AS t3
	                    WHERE t3.referral_id = referrals.id
	                    AND YEAR(t3.created_at) = {$year}
	                )
	            ) AS total_current_points"),
	            DB::raw("(
	                SELECT COALESCE(SUM(t2.points), 0)
	                FROM referral_points AS t2
	                INNER JOIN members AS m2 ON t2.member_id = m2.id
	                WHERE t2.referral_id = referrals.id
	                AND m2.member_status_id = 1
	                AND YEAR(t2.created_at) = {$year}
	                AND MONTH(t2.created_at) = {$month}
	            ) AS total_monthly_points")
	        )
	        ->orderByDesc('total_monthly_points')
			->orderByDesc('total_referral_points')
	        ->limit(10)
	        ->get();

	    return response()->json([
	        'success' => true,
	        'data' => $response
	    ]);
	}

}