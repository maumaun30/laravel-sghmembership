<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promos;
use App\Models\Memberspromo;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Helper\MyHelper;

class SalesreportController extends Controller
{

    public function index()
    {
        $this->params['script'] = '<script src="assets/scripts/salesreport.event.handlers.js?ver=1.0.4"></script>';

        //LOGS
        MyHelper::log_activity('viewed sales report', 'Sales Report Panel');

        return view('pages.reports.salesreport',$this->params);
    }


    public function show(Request $request)
    {

        $paymentMethod = $request->payment_method;
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate   = $request->end_date ?? date('Y-m-t');

        //Total cards sold
        if ($paymentMethod == 'cash') {
            $cardsSold = MembersPromo::whereBetween('payment_date', [$startDate, $endDate])
                ->where('is_paid', true)
                //->where('payment_method', 'Cash')
                ->whereIn('payment_method', ['Cash', 'Terminal'])
                ->count();
        } elseif ($paymentMethod == 'online-payments') {
            $cardsSold = MembersPromo::whereBetween('payment_date', [$startDate, $endDate])
                ->where('is_paid', true)
                //->where('payment_method', '!=', 'Cash')
                ->whereNotIn('payment_method', ['Cash', 'Terminal'])
                ->count();
        } else {
            $cardsSold = MembersPromo::whereBetween('payment_date', [$startDate, $endDate])
                ->where('is_paid', true)
                ->count();
        }

        //Monthly totals
        if ($paymentMethod == 'cash') {
            $monthlyTotals = MembersPromo::select(
                            DB::raw('YEAR(payment_date) as year_num'),
                            DB::raw('MONTH(payment_date) as month_num'),
                            DB::raw('DATE_FORMAT(payment_date, "%M %Y") as month_name'),
                            'p.promo_code',
                            DB::raw('SUM(member_promo_amount) as total_sales'),
                            DB::raw('COUNT(members_promo.id) as cards_sold')
                        )
                        ->join('promos as p', 'p.id', '=', 'members_promo.promo_id')
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        //->where('payment_method', 'Cash')
                        ->whereIn('payment_method', ['Cash', 'Terminal'])
                        ->groupBy('year_num', 'month_num', 'month_name', 'p.promo_code')
                        ->orderBy('year_num')
                        ->orderBy('month_num')
                        ->get();
                        //sort by year_num and month_num after getting collection
                        //->sortBy([
                           // ['year_num', 'asc'],
                           // ['month_num', 'asc'],
                        //])
                       // ->groupBy('month_name');
        } elseif ($paymentMethod == 'online-payments') {
            $monthlyTotals = MembersPromo::select(
                            DB::raw('YEAR(payment_date) as year_num'),
                            DB::raw('MONTH(payment_date) as month_num'),
                            DB::raw('DATE_FORMAT(payment_date, "%M %Y") as month_name'),
                            'p.promo_code',
                            DB::raw('SUM(member_promo_amount) as total_sales'),
                            DB::raw('COUNT(members_promo.id) as cards_sold')
                        )
                        ->join('promos as p', 'p.id', '=', 'members_promo.promo_id')
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        //->where('payment_method', '!=', 'Cash')
                        ->whereNotIn('payment_method', ['Cash', 'Terminal'])
                        ->groupBy('year_num', 'month_num', 'month_name', 'p.promo_code')
                        ->orderBy('year_num')
                        ->orderBy('month_num')
                        ->get();
                        //sort by year_num and month_num after getting collection
                        //->sortBy([
                           // ['year_num', 'asc'],
                           // ['month_num', 'asc'],
                        //])
                        //->groupBy('month_name');
        } else {
            $monthlyTotals = MembersPromo::select(
                            DB::raw('YEAR(payment_date) as year_num'),
                            DB::raw('MONTH(payment_date) as month_num'),
                            DB::raw('DATE_FORMAT(payment_date, "%M %Y") as month_name'),
                            'p.promo_code',
                            DB::raw('SUM(member_promo_amount) as total_sales'),
                            DB::raw('COUNT(members_promo.id) as cards_sold')
                        )
                        ->join('promos as p', 'p.id', '=', 'members_promo.promo_id')
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        ->groupBy('year_num', 'month_num', 'month_name', 'p.promo_code')
                        ->orderBy('year_num')
                        ->orderBy('month_num')
                        ->get();
                        //sort by year_num and month_num after getting collection
                       // ->sortBy([
                          //  ['year_num', 'asc'],
                          //  ['month_num', 'asc'],
                       // ])
                        //->groupBy('month_name');
        }



        


        $monthlyData = [];

        /*foreach ($monthlyTotals as $month => $records) {
            $cardsList = [];
            $totalSales = 0;

            foreach ($records as $rec) {
                $cardsList[] = $rec->promo_code . ': ' . $rec->cards_sold;
                $totalSales += $rec->total_sales;
            }

            $monthlyData[] = [
                'month'       => $month,
                'cards_sold'  => '<ul><li>' . implode('</li><li>', $cardsList) . '</li></ul>',
                'total_sales' => $totalSales,
            ];
        }*/
        
        
        foreach ($monthlyTotals as $rec) {
            $monthName = $rec->month_name;
        
            if (!isset($monthlyData[$monthName])) {
                $monthlyData[$monthName] = [
                    'month' => $monthName,
                    'cards_sold_list' => [],
                    'total_sales' => 0,
                ];
            }
        
            $monthlyData[$monthName]['cards_sold_list'][] = $rec->promo_code . ': ' . $rec->cards_sold;
            $monthlyData[$monthName]['total_sales'] += $rec->total_sales;
        }
        
        //Prepare final array for DataTables
        $monthlyDataFinal = [];
        foreach ($monthlyData as $monthSummary) {
           //Extract year_num and month_num from first record for that month
            $firstRecord = $monthlyTotals->firstWhere('month_name', $monthSummary['month']);
        
            $monthlyDataFinal[] = [
                'month'      => $monthSummary['month'],
                'cards_sold' => '<ul><li>' . implode('</li><li>', $monthSummary['cards_sold_list']) . '</li></ul>',
                'total_sales'=> $monthSummary['total_sales'],
                'year_num'   => $firstRecord->year_num,
                'month_num'  => $firstRecord->month_num,
            ];
        }


        //Detailed membership list
        if ($paymentMethod == 'cash') {
            $membershipList = MembersPromo::with([
                            'member:id,member_fname,member_lname',
                            'promo:id,promo_code' 
                        ])
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        //->where('payment_method', 'Cash')
                        ->whereIn('payment_method', ['Cash', 'Terminal'])
                        ->orderBy('payment_date')
                        ->get([
                            'id',
                            'member_id',
                            'promo_id',
                            'member_promo_amount',
                            'or_number',
                            'payment_date',
                            'payment_method',
                            'merchant_reference_id',
                            'transaction_reference_id'
                        ]);
        } elseif ($paymentMethod == 'online-payments') {
            $membershipList = MembersPromo::with([
                            'member:id,member_fname,member_lname',
                            'promo:id,promo_code' 
                        ])
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        //->where('payment_method', '!=', 'Cash')
                        ->whereNotIn('payment_method', ['Cash', 'Terminal'])
                        ->orderBy('payment_date')
                        ->get([
                            'id',
                            'member_id',
                            'promo_id',
                            'member_promo_amount',
                            'or_number',
                            'payment_date',
                            'payment_method',
                            'merchant_reference_id',
                            'transaction_reference_id'
                        ]);
        } else {
            $membershipList = MembersPromo::with([
                            'member:id,member_fname,member_lname',
                            'promo:id,promo_code' 
                        ])
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        ->orderBy('payment_date')
                        ->get([
                            'id',
                            'member_id',
                            'promo_id',
                            'member_promo_amount',
                            'or_number',
                            'payment_date',
                            'payment_method',
                            'merchant_reference_id',
                            'transaction_reference_id'
                        ]);
        }


        return response()->json([
            'success'        => true,
            'start'          => $startDate,
            'end'            => $endDate,
            'cards_sold'     => $cardsSold,
            'monthly_totals' => $monthlyDataFinal,
            'membership_list'=> $membershipList,
        ]);
    }


    public function exportExcel(Request $request)
    {
        $paymentMethod = $request->payment_method;
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate   = $request->end_date ?? date('Y-m-t');


        if ($paymentMethod == 'cash') {
            $monthlyTotals = MembersPromo::select(
                            DB::raw('YEAR(payment_date) as year_num'),
                            DB::raw('MONTH(payment_date) as month_num'),
                            DB::raw('DATE_FORMAT(payment_date, "%M %Y") as month_name'),
                            'p.promo_code',
                            DB::raw('SUM(member_promo_amount) as total_sales'),
                            DB::raw('COUNT(members_promo.id) as cards_sold')
                        )
                        ->join('promos as p', 'p.id', '=', 'members_promo.promo_id')
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        //->where('payment_method', 'Cash')
                        ->whereIn('payment_method', ['Cash', 'Terminal'])
                        ->groupBy('year_num', 'month_num', 'month_name', 'p.promo_code')
                        ->orderBy('year_num')
                        ->orderBy('month_num')
                        ->get();
                        //sort by year_num and month_num after getting collection
                        //->sortBy([
                           // ['year_num', 'asc'],
                           // ['month_num', 'asc'],
                        //])
                       // ->groupBy('month_name');
        } elseif ($paymentMethod == 'online-payments') {
            $monthlyTotals = MembersPromo::select(
                            DB::raw('YEAR(payment_date) as year_num'),
                            DB::raw('MONTH(payment_date) as month_num'),
                            DB::raw('DATE_FORMAT(payment_date, "%M %Y") as month_name'),
                            'p.promo_code',
                            DB::raw('SUM(member_promo_amount) as total_sales'),
                            DB::raw('COUNT(members_promo.id) as cards_sold')
                        )
                        ->join('promos as p', 'p.id', '=', 'members_promo.promo_id')
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        //->where('payment_method', '!=', 'Cash')
                        ->whereNotIn('payment_method', ['Cash', 'Terminal'])
                        ->groupBy('year_num', 'month_num', 'month_name', 'p.promo_code')
                        ->orderBy('year_num')
                        ->orderBy('month_num')
                        ->get();
                        //sort by year_num and month_num after getting collection
                        //->sortBy([
                           // ['year_num', 'asc'],
                           // ['month_num', 'asc'],
                        //])
                        //->groupBy('month_name');
        } else {
            $monthlyTotals = MembersPromo::select(
                            DB::raw('YEAR(payment_date) as year_num'),
                            DB::raw('MONTH(payment_date) as month_num'),
                            DB::raw('DATE_FORMAT(payment_date, "%M %Y") as month_name'),
                            'p.promo_code',
                            DB::raw('SUM(member_promo_amount) as total_sales'),
                            DB::raw('COUNT(members_promo.id) as cards_sold')
                        )
                        ->join('promos as p', 'p.id', '=', 'members_promo.promo_id')
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        ->groupBy('year_num', 'month_num', 'month_name', 'p.promo_code')
                        ->orderBy('year_num')
                        ->orderBy('month_num')
                        ->get();
                        //sort by year_num and month_num after getting collection
                       // ->sortBy([
                          //  ['year_num', 'asc'],
                          //  ['month_num', 'asc'],
                       // ])
                        //->groupBy('month_name');
        }


        $monthlyData = [];
        /*foreach ($monthlyTotals as $month => $records) {
            $cardsList = [];
            $totalSales = 0;

            foreach ($records as $rec) {
                $cardsList[] = $rec->promo_code . ': ' . $rec->cards_sold;
                $totalSales += $rec->total_sales;
            }

            $monthlyData[] = [
                'month'       => $month,
                'cards_sold'  => implode(", ", $cardsList),
                'total_sales' => $totalSales,
            ];
        }*/
        
        foreach ($monthlyTotals as $rec) {
            $monthName = $rec->month_name;
        
            if (!isset($monthlyData[$monthName])) {
                $monthlyData[$monthName] = [
                    'month' => $monthName,
                    'cards_sold_list' => [],
                    'total_sales' => 0,
                ];
            }
        
            $monthlyData[$monthName]['cards_sold_list'][] = $rec->promo_code . ': ' . $rec->cards_sold;
            $monthlyData[$monthName]['total_sales'] += $rec->total_sales;
        }
        
        // Prepare final array for DataTables
        $monthlyDataFinal = [];
        foreach ($monthlyData as $monthSummary) {
           // Extract year_num and month_num from first record for that month
            $firstRecord = $monthlyTotals->firstWhere('month_name', $monthSummary['month']);
        
            $monthlyDataFinal[] = [
                'month'      => $monthSummary['month'],
                'cards_sold' => '<ul><li>' . implode('</li><li>', $monthSummary['cards_sold_list']) . '</li></ul>',
                'total_sales'=> $monthSummary['total_sales'],
                'year_num'   => $firstRecord->year_num,
                'month_num'  => $firstRecord->month_num,
            ];
        }


        
        if ($paymentMethod == 'cash') {
            $membershipList = MembersPromo::with([
                            'member:id,member_fname,member_lname',
                            'promo:id,promo_code' 
                        ])
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        //->where('payment_method', 'Cash')
                        ->whereIn('payment_method', ['Cash', 'Terminal'])
                        ->orderBy('payment_date')
                        ->get([
                            'id',
                            'member_id',
                            'promo_id',
                            'member_promo_amount',
                            'or_number',
                            'payment_date',
                            'payment_method',
                            'merchant_reference_id',
                            'transaction_reference_id'
                        ]);
        } elseif ($paymentMethod == 'online-payments') {
            $membershipList = MembersPromo::with([
                            'member:id,member_fname,member_lname',
                            'promo:id,promo_code' 
                        ])
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        //->where('payment_method', '!=', 'Cash')
                        ->whereNotIn('payment_method', ['Cash', 'Terminal'])
                        ->orderBy('payment_date')
                        ->get([
                            'id',
                            'member_id',
                            'promo_id',
                            'member_promo_amount',
                            'or_number',
                            'payment_date',
                            'payment_method',
                            'merchant_reference_id',
                            'transaction_reference_id'
                        ]);
        } else {
            $membershipList = MembersPromo::with([
                            'member:id,member_fname,member_lname',
                            'promo:id,promo_code' 
                        ])
                        ->whereBetween('payment_date', [$startDate, $endDate])
                        ->where('is_paid', true)
                        ->orderBy('payment_date')
                        ->get([
                            'id',
                            'member_id',
                            'promo_id',
                            'member_promo_amount',
                            'or_number',
                            'payment_date',
                            'payment_method',
                            'merchant_reference_id',
                            'transaction_reference_id'
                        ]);
        }



        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Monthly Totals');

        $sheet->setCellValue('A1', 'Month');
        $sheet->setCellValue('B1', 'Cards Sold');
        $sheet->setCellValue('C1', 'Total Sales');

        $row = 2;
        $grandTotal = 0;
        foreach ($monthlyDataFinal as $data) {
            $sheet->setCellValue("A{$row}", $data['month']);
            $sheet->setCellValue("B{$row}", $data['cards_sold']);
            $sheet->setCellValue("C{$row}", $data['total_sales']);
            $grandTotal += $data['total_sales'];
            $row++;
        }


        $sheet->setCellValue("A{$row}", 'Grand Total');
        $sheet->mergeCells("A{$row}:B{$row}");
        $sheet->setCellValue("C{$row}", $grandTotal);
        $sheet->getStyle("A{$row}:C{$row}")->getFont()->setBold(true);

        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Membership List');

        $sheet2->setCellValue('A1', 'Member');
        $sheet2->setCellValue('B1', 'Membership Card');
        $sheet2->setCellValue('C1', 'OR Number');
        $sheet2->setCellValue('D1', 'Amount');
        $sheet2->setCellValue('E1', 'Payment Date');
        $sheet2->setCellValue('F1', 'Payment Method');
        $sheet2->setCellValue('G1', 'Merchant Ref ID');
        $sheet2->setCellValue('H1', 'Transaction Ref ID');

        $row = 2;
        $grandTotalMembership = 0;

        foreach ($membershipList as $m) {
            $sheet2->setCellValue("A{$row}", $m->member->member_fname . ' ' . $m->member->member_lname);
            $sheet2->setCellValue("B{$row}", $m->promo->promo_code);
            $sheet2->setCellValue("C{$row}", $m->or_number);
            $sheet2->setCellValue("D{$row}", $m->member_promo_amount);
            $sheet2->setCellValue("E{$row}", \Carbon\Carbon::parse($m->payment_date)->format('Y-m-d'));
            $sheet2->setCellValue("F{$row}", $m->payment_method);
            $sheet2->setCellValue("G{$row}", $m->merchant_reference_id);
            $sheet2->setCellValue("H{$row}", $m->transaction_reference_id);

            $grandTotalMembership += $m->member_promo_amount;
            $row++;
        }

        $sheet2->setCellValue("A{$row}", 'Grand Total');
        $sheet2->mergeCells("A{$row}:C{$row}");
        $sheet2->setCellValue("D{$row}", $grandTotalMembership);
        $sheet2->getStyle("A{$row}:D{$row}")->getFont()->setBold(true);


        $writer = new Xlsx($spreadsheet);
        $fileName = "Sales_Report_{$startDate}_to_{$endDate}.xlsx";

        return new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            "Content-Type" => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
            "Content-Disposition" => "attachment; filename=\"{$fileName}\"",
            "Cache-Control" => "max-age=0",
        ]);
    }





}
