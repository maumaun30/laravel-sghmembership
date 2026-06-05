@extends('layouts.default')

@section('content')
@php use Carbon\Carbon; @endphp
<style>
.box {
  position: relative;
  background: #ffffff;
  width: 100%;
}
.box-header {
  color: #444;
  display: block;
  padding: 10px;
  position: relative;
  margin-bottom: 10px;
}
.box-tools {
  position: absolute;
  right: 10px;
  top: 5px;
}
.dropzone-wrapper {
  border: 2px dashed #91b0b3;
  color: #92b0b3;
  position: relative;
  height: 150px;
}
.dropzone-desc {
  position: absolute;
  margin: 0 auto;
  left: 0;
  right: 0;
  text-align: center;
  width: 40%;
  top: 60px;
  font-size: 16px;
}
.dropzone,
.dropzone:focus {
  position: absolute;
  outline: none !important;
  width: 100%;
  height: 150px;
  cursor: pointer;
  opacity: 0;
}
.dropzone-wrapper:hover,
.dropzone-wrapper.dragover {
  background: #ecf0f5;
}
.preview-zone {
  text-align: center;
}
.preview-zone .box {
  box-shadow: none;
  border-radius: 0;
  margin-bottom: 0;
}
</style>
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <!--<ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                    <li class="breadcrumb-item active">Departments</li>
                </ol>-->
            </div>
            <h4 class="page-title">Information</h4>

        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-xl-4 col-lg-5">
        <div class="card text-center">
            <div class="card-body">
                <img src="assets/images/default/default-user.png" class="rounded-circle avatar-lg img-thumbnail" alt="SGH">

                <h4 class="mb-0 mt-2">{{ $referralinfo->referral_fname }} {{ $referralinfo->referral_lname }}</h4>
                <p class="text-muted font-14">{{ $referralinfo->referral_org }}</p>
                <p class="text-muted font-14">Remaining Points : {{ $allpoints->total_points - $allpoints->total_redeemed_points }}</p>

            </div> <!-- end card-body -->
        </div> <!-- end card -->

        <!-- Messages-->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="header-title">Summary</h4>
                </div>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Month</th>
                            <th>Total Members</th>
                            <th>Total Points</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthlySummary as $month => $summary)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}</td>
                                <td>{{ $summary['total_members'] }}</td>
                                <td>{{ $summary['total_points'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div> <!-- end card-body-->
        </div> <!-- end card-->

    </div> <!-- end col-->

    <div class="col-xl-8 col-lg-7">
        <div class="card">
            <div class="card-body">
                <ul class="nav nav-pills bg-nav-pills nav-justified mb-3">
                    <li class="nav-item">
                        <a href="#rewardredemptionhistory" data-bs-toggle="tab" aria-expanded="true" class="nav-link rounded-0 active">
                            Reward Redemption History
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#referredmembers" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0 ">
                            Referred Members
                        </a>
                    </li>

                </ul>
                <div class="tab-content">
                    <div class="tab-pane show active" id="rewardredemptionhistory">

                        <div class="table-responsive">
                            <table class="table table-borderless table-nowrap mb-0">
                                <thead class="bg-light bg-opacity-50 thead-sm">
                                    <tr>
                                        <th>#</th>
                                        <th>Points</th>
                                        <th>Reward</th>
                                        <th>Serial No.</th>
                                        <th>Date Redeemed</th>
                                        <th>Request Form</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($allredemptions as $allredemption)
                                    @php $dateredeemed = Carbon::parse($allredemption->date_redeemed); @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $allredemption->redeem_total_points }}</td>
                                        <td>{{ $allredemption->reward->reward }}</td>
                                        <td>{{ $allredemption->serial_no }}</td>
                                        <td>{{ $dateredeemed->format('F d, Y h:i A') }}</td>
                                        <td>

                                        <!--<a href="{{ $allredemption->request_form }}" target="_blank">View Attachment</a>-->

                                        @if($allredemption->request_form == 'new-feature')

                                            @forelse($allredemption->gcImages->chunk(3) as $chunk)
                                                <div style="margin-bottom: 10px;">
                                                    @foreach($chunk as $gc)
                                                        <a target="_blank" href="{{ $gc->gc_image }}"><img src="{{ $gc->gc_image }}" 
                                                             alt="gc image"  
                                                             style="margin:5px; height: 30px; width: 30px;"></a>
                                                    @endforeach
                                                </div>
                                            @empty
                                                <span>No images</span>
                                            @endforelse
                                            
                                        @else
                                            <a target="_blank" href="{{ $allredemption->request_form }}">
                                                <img src="{{ $allredemption->request_form }}" alt="{{ $allredemption->request_form }}" style="height: 30px; width: 30px;">
                                            </a>
                                        @endif

                                        </td>
                                        <td>
                                            <a href="" class="btn btn-sm btn-primary btn_update_gc" data-redeemid="{{ $allredemption->id }}" data-serial="{{ $allredemption->serial_no }}" data-requestimg="{{ $allredemption->request_form }}">Update</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div> <!-- end tab-pane -->
                    <!-- end about me section content -->

                    <div class="tab-pane " id="referredmembers">

                        <div class="table-responsive">
                            <table class="table table-borderless table-nowrap mb-0">
                                <thead class="bg-light bg-opacity-50 thead-sm">
                                    <tr>
                                        <th>#</th>
                                        <th>Member</th>
                                        <th>Card</th>
                                        <th>Date Approved</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php 
                                    $previousYear = null; 
                                    // Flatten all promos with member info for easy sorting
                                    $allPromos = collect();

                                    foreach ($allmembers as $referredx) {
                                        foreach ($referredx->promos as $promo) {
                                            $allPromos->push([
                                                'year' => \Carbon\Carbon::parse($promo->payment_date)->format('Y'),
                                                'payment_date' => $promo->payment_date,
                                                'member_fname' => $referredx->member_fname,
                                                'member_lname' => $referredx->member_lname,
                                                'promo_code' => $promo->member_promo_code,
                                            ]);
                                        }
                                    }

                                    // Sort all promos by payment_date ascending
                                    $allPromos = $allPromos->sortBy('payment_date');
                                @endphp

                                @foreach($allPromos as $promo)
                                    @php 
                                        $year = \Carbon\Carbon::parse($promo['payment_date'])->format('Y');
                                    @endphp

                                    {{-- Group by Year --}}
                                    @if($year !== $previousYear)
                                        <tr>
                                            <td colspan="5" style="font-weight: bold; background: #f1f1f1;">
                                                <h3>{{ $year }}</h3>
                                            </td>
                                        </tr>
                                        @php $previousYear = $year; @endphp
                                    @endif

                                    <tr style="border: 1px solid lightgray;">
                                        {{-- Auto numbering --}}
                                        <td>{{ $loop->iteration }}</td>

                                        {{-- Member name --}}
                                        <td>{{ $promo['member_fname'] }} {{ $promo['member_lname'] }}</td>

                                        {{-- Promo code --}}
                                        <td>{{ $promo['promo_code'] }}</td>

                                        {{-- Payment Date (formatted) --}}
                                        <td>
                                            {{ $promo['payment_date'] 
                                                ? \Carbon\Carbon::parse($promo['payment_date'])->format('M d, Y') 
                                                : 'Not Paid' }}
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>



                    </div>
                    <!-- end timeline content-->


                </div> <!-- end tab-content -->
            </div> <!-- end card body -->
        </div> <!-- end card -->
    </div> <!-- end col -->
</div>
@endsection
