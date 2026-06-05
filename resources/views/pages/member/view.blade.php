@extends('layouts.default')

@section('content')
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
            <h4 class="page-title">Summary</h4>

        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <!-- Checkout Steps -->
                <ul class="nav nav-pills bg-nav-pills nav-justified mb-3" role="tablist">
                    <li class="nav-item " role="presentation">
                        <a href="#billing-information" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0 active" aria-selected="false" role="tab" tabindex="-1">
                            <i class="mdi mdi-account-circle font-18"></i>
                            <span class="d-none d-lg-block">Personal Info</span>
                        </a>
                    </li>
                    <li class="nav-item " role="presentation">
                        <a href="#payment-information" data-bs-toggle="tab" aria-expanded="false" class="nav-link rounded-0 disabled" aria-selected="true" role="tab" tabindex="-1">
                            <i class="mdi mdi-cash-multiple font-18"></i>
                            <span class="d-none d-lg-block">Payment Info</span>
                        </a>
                    </li>
                </ul>

                <!-- Steps Information -->
                <div class="tab-content">

                    <!-- Billing Content-->
                    <div class="tab-pane active show" id="billing-information" role="tabpanel">
                        <div class="row">
                            <div class="col-lg-6">
                                <h4 class="mt-2">Personal information</h4>

                                <p class="text-muted mb-4"></p>
                                @php
                                    $memberInfo = $descriptions->first(); // get the member details Memberslop

                                @endphp
                                <form>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="billing-first-name" class="form-label">Account No.</label>
                                                <input class="form-control" type="text" placeholder="[Auto-Generated]" readonly value="{{ $memberInfo->memberPromo->member->account_no }}" style="background-color: #e5e5e5;">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                               
                                            </div>
                                        </div>
                                    </div> <!-- end row -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="billing-first-name" class="form-label">First Name</label>
                                                <input class="form-control" type="text" placeholder="Enter your first name" id="billing-first-name" readonly value="{{ $memberInfo->memberPromo->member->member_fname }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="billing-last-name" class="form-label">Last Name</label>
                                                <input class="form-control" type="text" placeholder="Enter your last name" id="billing-last-name" readonly value="{{ $memberInfo->memberPromo->member->member_lname }}">
                                            </div>
                                        </div>
                                    </div> <!-- end row -->
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="billing-email-address" class="form-label">Email Address <span class="text-danger">*</span></label>
                                                <input class="form-control" type="email" placeholder="Enter your email" id="billing-email-address" readonly value="{{ $memberInfo->memberPromo->member->member_email }}">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label for="billing-phone" class="form-label">Contact No <span class="text-danger">*</span></label>
                                                <input class="form-control" type="text" placeholder="(xx) xxx xxxx xxx" id="billing-phone" readonly value="{{ $memberInfo->memberPromo->member->member_contactno }}">
                                            </div>
                                        </div>
                                    </div> <!-- end row -->
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="mb-3">
                                                <label for="billing-address" class="form-label">Address</label>
                                                <input class="form-control" type="text" placeholder="Enter full address" id="billing-address" readonly value="{{ $memberInfo->memberPromo->member->member_address }}">
                                            </div>
                                        </div>
                                    </div> <!-- end row -->


                                    <div class="row mt-4">
                                        <div class="col-sm-6">
                                            <a href="new-member" class="btn text-muted d-none d-sm-inline-block btn-link fw-semibold">
                                                <i class="mdi mdi-arrow-left"></i> Back to New Member</a>
                                        </div> <!-- end col -->
                                        <div class="col-sm-6">
                                            <div class="text-sm-end">
                                                <a href="javascript:void(0)" class="btn btn-danger" id="btn_proceed_to_payment">
                                                    <i class="mdi mdi-truck-fast me-1"></i> Proceed to Payment</a>
                                            </div>
                                        </div> <!-- end col -->
                                    </div> <!-- end row -->
                                </form>
                            </div>
                            <div class="col-lg-6">
                                <div class="border p-3 mt-4 mt-lg-0 rounded">
                                    <h4 class="header-title mb-3">Membership Privileges</h4>
                                    @php $previousTypeId = null; @endphp

                                    <ul class="list-group list-group-flush">
                                        @foreach($descriptions as $item)
                                            @if(!empty($item->access))
                                                <li class="list-group-item">
                                                    {{-- Group header by Type of Privilege --}}
                                                    @if($item->member_top_id !== $previousTypeId)
                                                        <h6 class="fw-bold mb-2">
                                                            {{ $item->typeOfMemberPrivilege->member_type_of_privilege }}
                                                        </h6>
                                                        @php $previousTypeId = $item->member_top_id; @endphp
                                                    @endif

                                                    {{-- Description + Usage indented --}}
                                                    <div class="ms-3">
                                                        <p class="mb-1">{{ strip_tags($item->member_lop_description) }}</p>
                                                        <small class="text-muted d-block mb-2">
                                                            @switch($item->member_is_once_used)
                                                                @case(1) one-time use @break
                                                                @case(2) unlimited @break
                                                                @case(3) {{ $item->number_of_usage }} times @break
                                                                @case(4) once a day @break
                                                                @case(5) one-time use per outlet @break
                                                                @case(6) once a day per outlet @break
                                                                @default <span class="text-danger">Please contact MIS Department.</span>
                                                            @endswitch
                                                        </small>
                                                    </div>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div> <!-- end .border-->

                            </div> <!-- end col -->
                        </div> <!-- end row-->
                    </div>
                    <!-- End Billing Information Content-->

                    <!-- Payment Content-->
                    <div class="tab-pane" id="payment-information" role="tabpanel">
                        <div class="row">

                            <div class="col-lg-6">
                                <h4 class="mt-2">Payment </h4>

                                <p class="text-muted mb-4"></p>

                                <!-- Pay with Paypal box-->
                                <div class="border p-3 mb-3 rounded">
                                    <div class="row">
                                        <div class="col-sm-8">
                                            <div class="form-check">
                                                <label class="form-check-label font-16 fw-bold" for="BillingOptRadio2">{{ $descriptions->first()->memberPromo->member_promo_code ?? '' }}</label>
                                            </div>
                                            <p class="mb-0 ps-3 pt-1">₱ {{ number_format($descriptions->first()->memberPromo->member_promo_amount,2) }}</p>
                                        </div>
                                        <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
                                            <img src="{{ $descriptions->first()->memberPromo->member_promo_image ?? '' }}" height="125" alt="SGH Image"> 
                                        </div>
                                    </div>
                                </div>
                                <!-- end Pay with Paypal box-->

                                <!-- Credit/Debit Card box-->
                                <div class="border p-3 mb-3 rounded">
    
                                    <div class="row mt-4" style="display: none;">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="member_promo_id" class="form-label">Member Promo ID</label>
                                                <input type="text" class="form-control" placeholder="E-Member Promo ID" id="member_promo_id" name="member_promo_id" value="{{ $encryptedMemberPromoId }}">

                                                <div class="invalid-feedback" id="error-member_promo_id"></div>
                                            </div>
                                        </div>
                                    </div> <!-- end row -->
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="payment_method" class="form-label">Payment Method</label>
                                                <select id="payment_method" name="payment_method" class="form-control">
                                                    <option value="Cash" selected>Cash</option>
                                                    <!--<option value="Check">Check</option>-->
                                                    <option value="Terminal">Pay via Terminal</option>
                                                </select>

                                                <div class="invalid-feedback" id="error-payment_method"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                <label for="or_number" class="form-label">Receipt No</label>
                                                <input type="text" id="or_number" name="or_number" class="form-control" placeholder="Enter Receipt No">

                                                <div class="invalid-feedback" id="error-or_number"></div>
                                            </div>
                                        </div>
                                    </div> <!-- end row -->
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="mb-3">
                                                
                                       
                                                <label for="or_image" class="form-label">Attachment</label>

                                                <div class="input-group">
                                                    <div class="" style="border:1px solid black;height: 250px;width: 100%;vertical-align: middle;">
                                                        <div id="div_img_user" style="position:relative;">
                                                            <img name="or_image" src="assets/images/default/default-img.jpg" style="object-fit: fill; !important; height: 247px;width: 100%;" />

                                                            <div class="invalid-feedback" id="error-or_image"></div>

                                                            <input type="file" name="file_upload_attachment[]" class="hidden d-none">


                                                        </div>

                                                        
                                                        <div id="div_img_loader" style="display: none; position: relative;bottom: 160%;">
                                                            <img name="img_loader" src="assets/images/loader/ajax-loader-sm.gif" style="display: block;margin:40% auto auto auto; " />
                                                        </div>


                                                    </div>

                                                    
                                                </div>
                                                                  

                                            <div class="mb-3" style="margin-top: 15px; ">
                                                <button type="button" id="btn_browse_photo" class="btn btn-green "  style="text-transform: capitalize;font-family: Tahoma, Georgia, Serif; border: 1px solid black; width: 100%;">Browse Photo</button>
                                            </div>

                                            </div>
                                        </div>
                                    </div> <!-- end row -->
                                </div>
                                <!-- end Credit/Debit Card box-->

                                <div class="row mt-4">
                                    <div class="col-sm-6">
                                        <a id="btn_back_to_personal_info" href="javascript:void(0)" class="btn text-muted d-none d-sm-inline-block btn-link fw-semibold">
                                            <i class="mdi mdi-arrow-left"></i> Back to Personal Info </a>
                                    </div> <!-- end col -->
                                    <div class="col-sm-6">
                                        <div class="text-sm-end">
                                            <button id="btn_complete_transaction" type="button" class="btn btn-danger ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l">
                                                <i class="mdi mdi-cash-multiple me-1"></i> Complete Transaction </button>
                                        </div>
                                    </div> <!-- end col -->
                                </div> <!-- end row-->

                            </div> <!-- end col -->

                            <div class="col-lg-6">
                                <div class="border p-3 mt-4 mt-lg-0 rounded">
                                    <h4 class="header-title mb-3">Membership Privileges</h4>

                                    @php $previousTypeId = null; @endphp

                                    <ul class="list-group list-group-flush">
                                        @foreach($descriptions as $item)
                                            @if(!empty($item->access))
                                                <li class="list-group-item">
                                                    {{-- Group header by Type of Privilege --}}
                                                    @if($item->member_top_id !== $previousTypeId)
                                                        <h6 class="fw-bold mb-2">
                                                            {{ $item->typeOfMemberPrivilege->member_type_of_privilege }}
                                                        </h6>
                                                        @php $previousTypeId = $item->member_top_id; @endphp
                                                    @endif

                                                    {{-- Description + Usage indented --}}
                                                    <div class="ms-3">
                                                        <p class="mb-1">{{ strip_tags($item->member_lop_description) }}</p>
                                                        <small class="text-muted d-block mb-2">
                                                            @switch($item->member_is_once_used)
                                                                @case(1) one-time use @break
                                                                @case(2) unlimited @break
                                                                @case(3) {{ $item->number_of_usage }} times @break
                                                                @case(4) once a day @break
                                                                @case(5) one-time use per outlet @break
                                                                @case(6) once a day per outlet @break
                                                                @default <span class="text-danger">Please contact MIS Department.</span>
                                                            @endswitch
                                                        </small>
                                                    </div>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>
                                </div> <!-- end .border-->

                            </div> <!-- end col -->
                        </div> <!-- end row-->
                    </div>
                    <!-- End Payment Information Content-->

                </div> <!-- end tab content-->

            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div> <!-- end col -->
    </div>
@endsection
