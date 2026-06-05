<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Referrals;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Carbon\Carbon;
use App\Helper\MyHelper;

class ReferralreportController extends Controller
{

    public function index()
    {
        $this->params['script'] = '<script src="assets/scripts/referralreport.event.handlers.js?ver=1.0.0"></script>';

        $this->params['referrals'] = Referrals::active()
                                        ->where('is_employee', true)
                                        ->orderBy('referral_fname', 'ASC')
                                        ->get(['id', 'referral_fname', 'referral_lname']);

        //LOGS
        MyHelper::log_activity('viewed referral report', 'Referrals Report Panel');

        return view('pages.reports.referralreport',$this->params);
    }


    public function show(Request $request)
    {
        $start = $request->start_date ?? date('Y-m-01');
        $end   = $request->end_date ?? date('Y-m-t');

        // Find the referral
        $referral = Referrals::find($request->referral_id);

        if (!$referral) {
            return response()->json(['data' => [], 'monthly_summary' => []]);
        }

        $allPromos = collect();

        $activeMembers = $referral->addedMembers->where('member_status_id', 1);

        // Loop through each member added by the referral
        foreach ($activeMembers as $member) {
            $promos = $member->promos()
                ->where('is_paid', true)
                ->when($start, fn($q) => $q->whereDate('payment_date', '>=', $start))
                ->when($end, fn($q) => $q->whereDate('payment_date', '<=', $end))
                ->with('promoPoints') 
                ->get();

            foreach ($promos as $promo) {
                $allPromos->push([
                    'year' => Carbon::parse($promo->payment_date)->format('Y'),
                    'member_name' => $member->member_fname.' '.$member->member_lname,
                    'card_name' => $promo->member_promo_code,
                    'date_approved' => Carbon::parse($promo->payment_date)->format('M d, Y'),
                    'member_id' => $member->id,   
                    'points' => optional($promo->promoPoints)->points ?? 0, 
                ]);
            }
        }

        //Sort by year descending
        $allPromos = $allPromos->sortByDesc('year')->values();

        //Monthly Summary
        $monthlySummary = $allPromos
            ->groupBy(fn($promo) => Carbon::parse($promo['date_approved'])->format('Y-m'))
            ->map(function ($promos) {
                return [
                    'total_members' => $promos->pluck('member_id')->unique()->count(),
                    'total_points'  => $promos->sum('points'),
                ];
            });

        return response()->json([
            'data' => $allPromos,
            'monthly_summary' => $monthlySummary
        ]);
    }


    public function exportExcel(Request $request)
    {
        $start = $request->start_date ?? date('Y-m-01');
        $end   = $request->end_date ?? date('Y-m-t');

        $referral = Referrals::find($request->referral_id);
        if (!$referral) {
            abort(404, 'Referral not found.');
        }

        $allPromos = collect();
        $activeMembers = $referral->addedMembers->where('member_status_id', 1);

        foreach ($activeMembers as $member) {
            $promos = $member->promos()
                ->where('is_paid', true)
                ->when($start, fn($q) => $q->whereDate('payment_date', '>=', $start))
                ->when($end, fn($q) => $q->whereDate('payment_date', '<=', $end))
                ->with('promoPoints')
                ->get();

            foreach ($promos as $promo) {
                $allPromos->push([
                    'year' => Carbon::parse($promo->payment_date)->format('Y'),
                    'member_name' => $member->member_fname.' '.$member->member_lname,
                    'card_name' => $promo->member_promo_code,
                    'date_approved' => Carbon::parse($promo->payment_date)->format('M d, Y'),
                    'member_id' => $member->id,
                    'points' => optional($promo->promoPoints)->points ?? 0,
                ]);
            }
        }

        $allPromos = $allPromos->sortByDesc('year')->values();

        //Monthly Summary
        $monthlySummary = $allPromos
            ->groupBy(fn($promo) => Carbon::parse($promo['date_approved'])->format('Y-m'))
            ->map(function ($promos) {
                return [
                    'total_members' => $promos->pluck('member_id')->unique()->count(),
                    'total_points'  => $promos->sum('points'),
                ];
            });

        //Build Excel
        $spreadsheet = new Spreadsheet();

        //Monthly Summary
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Monthly Summary');
        $sheet->setCellValue('A1', 'Month');
        $sheet->setCellValue('B1', 'Total Members');
        $sheet->setCellValue('C1', 'Total Points');

        $row = 2;
        foreach ($monthlySummary as $month => $stats) {
            $sheet->setCellValue("A{$row}", Carbon::parse($month.'-01')->format('M Y'));
            $sheet->setCellValue("B{$row}", $stats['total_members']);
            $sheet->setCellValue("C{$row}", $stats['total_points']);
            $row++;
        }

        //Detailed Membership List
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Membership List');
        $sheet2->setCellValue('A1', 'Member');
        $sheet2->setCellValue('B1', 'Membership Card');
        $sheet2->setCellValue('C1', 'Date Approved');
        $sheet2->setCellValue('D1', 'Points');

        $row = 2;
        foreach ($allPromos as $promo) {
            $sheet2->setCellValue("A{$row}", $promo['member_name']);
            $sheet2->setCellValue("B{$row}", $promo['card_name']);
            $sheet2->setCellValue("C{$row}", $promo['date_approved']);
            $sheet2->setCellValue("D{$row}", $promo['points']);
            $row++;
        }

        //Stream Excel for download
        $writer = new Xlsx($spreadsheet);
        $fileName = "Referral_Report_{$start}_to_{$end}.xlsx";

        return new StreamedResponse(function() use ($writer) {
            $writer->save('php://output');
        }, 200, [
            "Content-Type" => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
            "Content-Disposition" => "attachment; filename=\"{$fileName}\"",
            "Cache-Control" => "max-age=0",
        ]);
    }


}
