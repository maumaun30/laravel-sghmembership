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
                    <li class="nav-item">
                        <a href="#redeemreward" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0">
                            Redeem Reward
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
                                    $yearCounter = 0;
                                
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
                                
                                    // Sort by payment date
                                    $allPromos = $allPromos->sortBy('payment_date');
                                @endphp
                                
                                @foreach($allPromos as $promo)
                                    @php 
                                        $year = \Carbon\Carbon::parse($promo['payment_date'])->format('Y');
                                    @endphp
                                
                                    {{-- Year Header --}}
                                    @if($year !== $previousYear)
                                        @php 
                                            $yearCounter = 0; // 🔁 reset counter per year
                                            $previousYear = $year;
                                        @endphp
                                
                                        <tr>
                                            <td colspan="5" class="fw-bold bg-light">
                                                <h3 class="mb-0">{{ $year }}</h3>
                                            </td>
                                        </tr>
                                    @endif
                                
                                    @php $yearCounter++; @endphp
                                
                                    <tr style="border: 1px solid lightgray;">
                                        {{-- Restarted numbering --}}
                                        <td>{{ $yearCounter }}</td>
                                
                                        <td>{{ $promo['member_fname'] }} {{ $promo['member_lname'] }}</td>
                                
                                        <td>{{ $promo['promo_code'] }}</td>
                                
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

                    <div class="tab-pane" id="redeemreward">


                        <table id="tbl_claim_reward" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Points</th>
                                    <th>Reward</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $x = 0;
                                    $total_remaining_points = $allpoints->total_points - $allpoints->total_redeemed_points;
                                @endphp

                                @foreach($rewards as $reward)
                                    @if($total_remaining_points >= $reward->total_points)
                                        @php $x++; @endphp
                                        <tr style="border: 1px solid lightgray;">
                                            <td>
                                                <a href="javascript:void(0);" 
                                               class="text-primary fw-semibold btn_claim_reward d-inline-flex align-items-center px-2 py-1 rounded hover:bg-light"
                                               data-referralrewardtotalpts="{{ $referralinfo->id.'#'.$reward->id.'#'.$reward->total_points }}"
                                               title="Click to claim this reward"
                                               data-description=""
                                               aria-label="Claim this reward"

                                               >
                                                <i class="mdi mdi-check-circle-outline me-1"></i> Claim this reward
                                            </a>
                                            </td>
                                            <td>{{ $reward->total_points }}</td>
                                            <td>{{ $reward->reward }}</td>
                                        </tr>
                                    @endif
                                @endforeach

                                @if($x == 0)
                                    <tr style="border: 1px solid lightgray;">
                                        <td colspan="3" class="text-center">
                                            No available rewards. Insufficient points.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>


                        <div id="div_gc">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="serial_no" class="form-label">GC Serial No:</label>
                                        <input type="text" class="form-control" id="serial_no" name="serial_no" placeholder="Enter Serial Number">

                                        <div class="invalid-feedback" id="error-serial_no"></div> 
                                    </div>
                                </div>
                            </div> <!-- end row -->


                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="">
                                  <div class="">
                                    <div class="mb-3">
                                    <label for="" class="form-label">Add Image(s)</label>
                                      <div class="form-group">
                                        <label class="control-label"></label>
                                        <div class="preview-zone hidden">
                                          <div class="box box-solid">
                                            <div class="box-header with-border">

                                              <div class="box-tools pull-right">

                                              </div>
                                            </div>
                                            <div class="box-body"></div>
                                          </div>
                                        </div>
                                        <div class="dropzone-wrapper">
                                          <div class="dropzone-desc">
                                            <i class="glyphicon glyphicon-download-alt"></i>
                                            <div>Choose an image file or drag it here.</div>
                                          </div>
                                          <input type="file" id="fileInput"  class=" dropzone" name="file_upload_gc_image[]" multiple>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                            </div>                           
                       

                            <div class="mb-3">
                                <div  style="padding-bottom: 40px;">
                                    
                                    <table id="tbl_preview">
                                        <thead>
                                            <tr>
                                                <th style="min-width: 100px"></th>
                                                <th style="min-width: 200px" class=""></th>
                                                <th style="min-width: 200px"></th>
             
                                            </tr>
                                        </thead>
                                        <tbody>
                                        
                                        </tbody>
                                    </table>
                                </div>                            
                            </div>

                            <div class="" style="margin-top:15px;">
                                <div class="mb-3">
                                    <div class="col-lg-12">
                                         <div class="">    
                                            <div class="input-group">
                                                <div>
                                                    <div id="div_input_photo" style="position:relative;">
                                                        <input type="file" id="fileInput" name="file_upload_photo[]" multiple>
                                                    </div>

                                                    <div id="div_img_loader_user" style="display: none; margin-top: -100px;">
                                                        <!--<img name="img_loader" src="assets/images/loader/ajax-loader-sm.gif" style="display: block;margin:40% auto auto auto; " />-->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="text-end" id="div_btn_gc">
                                <button id="btn_back_gc" type="button" class="btn btn-default mt-2"><i class="mdi mdi-keyboard-backspace"></i> Back</button>
                                <button id="btn_save_redeem" type="button" class="btn btn-success mt-2 ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l"><i class="mdi mdi-content-save"></i> Save</button>
                            </div>
                        </form>
                    </div>
                    <!-- end settings content-->

                </div> <!-- end tab-content -->
            </div> <!-- end card body -->
        </div> <!-- end card -->
    </div> <!-- end col -->
</div>
@endsection
