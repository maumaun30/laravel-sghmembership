<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="utf-8" />
        <title>SGH Membership</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta content="SGH Membership" name="description" />
        <meta content="MIS Dept" name="author" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="mproid" content="{{ $member_promo_id }}" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="">
        
        <!-- Theme Config Js -->
        <script src="assets/js/hyper-config.js"></script>

        <!-- App css -->
        <link href="assets/css/app-saas.min.css" rel="stylesheet" type="text/css" id="app-style" />

        <!-- Icons css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
        
        <link href="assets/plugins/spinner/dist/ladda-themeless.min.css?ver=1.0.0" rel="stylesheet" type="text/css" /> 
        <link href="assets/plugins/notify/pnotify.core.css?ver=1.0.0" rel="stylesheet" type="text/css">
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">

        <style>
            
            .boxclicked {
                  background-color: #b2b2b2 !important;
                  color: white !important;
                  border-radius: 10px;
            }

        </style>
</head>

<body class="authentication-bg pb-0">
    
    
    <pre>{{-- print_r($optionskeys, true) --}}</pre>
    
{{-- Check if $optionskeys is null or contains 401 error --}}



@if(!empty($optionskeys))
    @foreach($optionskeys as $optionkey)
        @php
            // Skip if $optionkey is null or not an array
            if (!is_array($optionkey)) continue;
    
            $value = $optionkey['value'] ?? null;
            $code  = $optionkey['code'] ?? null;
            $img   = $optionkey['image'] ?? null;
    
            switch($value) {
                case 'GCash':
                    $gcashvalue = $value;
                    $gcash = $code;
                    $gcashimg = $img;
                    break;
    
                case 'Maya':
                    $mayavalue = $value;
                    $maya = $code;
                    $mayaimg = $img;
                    break;
    
                case 'Mastercard':
                    $mastercardvalue = $value;
                    $mastercard = $code;
                    $mastercardimg = $img;
                    break;
    
                case 'Visa':
                    $visavalue = $value;
                    $visa = $code;
                    $visaimg = $img;
                    break;
    
                case 'Instapay QR':
                    $instapayqrvalue = $value;
                    $instapayqr = $code;
                    $instapayqrimg = $img;
                    break;
    
                case 'QR Ph':
                    $qrphvalue = $value;
                    $qrph = $code;
                    $qrphimg = $img;
                    break;
    
                case 'GrabPay':
                    $grabpayvalue = $value;
                    $grabpay = $code;
                    $grabpayimg = $img;
                    break;
    
                // Add more cases as needed
            }
        @endphp
    @endforeach
@else
    {{-- Optional: show fallback message if $optionskeys is empty --}}
    <p class="text-muted">No payment options to display.</p>
@endif
    

                    
    <div class="auth-fluid">
        <!--Auth fluid left content -->
        <div class="auth-fluid-form-box" style="max-width: 580px !important;">
            <div class="card-body d-flex flex-column h-100 gap-3">

                <!-- Logo -->
                <div class="auth-brand text-center text-lg-start">
                    <a href="javascript:vois(0)" class="logo-dark">
                        <span><img src="assets/images/default/logowithname.png" alt="dark logo" height="70"></span>
                    </a>
                    <a href="javascript:vois(0)" class="logo-light">
                        <span><img src="assets/images/default/logowithname.png" alt="logo" height="70"></span>
                    </a>
                </div>

                <div class="my-auto" style="margin-top: -25px !important;">
                    <!-- title-->
                    <h4 class="mt-3">SGH Membership Program</h4>
                    <p class="text-muted mb-4">Join & enjoy exclusive privileges</p>

                    <div class="col-lg-12">

                        <!-- Pay with Paypal box-->
                        <div class="border p-3 mb-3 rounded " id="d-c-method">
                            <div class="row">
                                <div class="col-sm-8">
                                    <div class="form-check">
                                        <input type="radio" id="payment_option1" name="payment_option" class="form-check-input payment_method" value="Cash">
                                        <label class="form-check-label font-16 fw-bold" for="payment_option1">Cash or Pay via terminal</label>
                                    </div>
                                    <p class="mb-0 ps-3 pt-1">Please proceed to the front desk to pay.</p>
                                </div>
                            </div>
                        </div>

                        <!-- end -->
                        
                        
                        <div  style="display: none !important;">
                        <div class="border p-3 mb-3 rounded d-p-method">
                            <div class="row" >
                                <div class="col-sm-8">
                                    <div class="form-check">
                                        <input type="radio" id="payment_option2" name="payment_option" class="form-check-input payment_method"  value="Bank Transfer">
                                        <label class="form-check-label font-16 fw-bold" for="payment_option2">Bank Transfer</label>
                                    </div>
                                    <p class="mb-0 ps-3 pt-1">Safe money transfer using your bank account. We support Mastercard, Visa, Discover and Stripe.</p>
                                </div>
                                <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
                                    <?php /*<img src="{{ $instapayqrimg }}" height="24" alt="">
                                     <img src="{{ $qrphimg }}" height="24" alt=""> */
                                     ?>
                                </div>
                            </div> <!-- end row -->


                            













                            <div class="py-2" >
                                
                                <?php /*
                                
                                @if($instapayqrvalue == 'Instapay QR')
                                <div class="card mb-0 mt-2 b-transfer option_name" data-code="{{ $instapayqr }}" data-name="{{ $instapayqrvalue }}" data-image="{{ $instapayqrimg }}" style="--ct-card-spacer-y: 0.1rem !important; --ct-card-spacer-x: 0.1rem !important; cursor: pointer; ">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start">
                                            <img src="{{ $instapayqrimg }}" alt="image" class="me-3 d-sm-block avatar-sm ">
                                            <div class="w-100 overflow-hidden">
                                                <p class="mt-2">{{ $instapayqrvalue }}</p>
                                            </div> <!-- end w-100 -->
                                        </div> <!-- end d-flex -->
                                    </div> <!-- end card-body -->
                                </div> <!-- end col -->
                                @endif
                                
                                
                                @if($qrphvalue == 'QR Ph')
                                <div class="card mb-0 mt-2 b-transfer option_name" data-code="{{ $qrph }}" data-name="{{ $qrphvalue }}" data-image="{{ $qrphimg }}" style="--ct-card-spacer-y: 0.1rem !important; --ct-card-spacer-x: 0.1rem !important; cursor: pointer;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start">
                                            <img src="{{ $qrphimg }}" alt="image" class="me-3 d-sm-block avatar-sm ">
                                            <div class="w-100 overflow-hidden">
                                                <p class="mt-2">{{ $qrphvalue }}</p>
                                            </div> <!-- end w-100 -->
                                        </div> <!-- end d-flex -->
                                    </div> <!-- end card-body -->
                                </div> <!-- end col -->
                                @endif
                                
                                */ ?>
                   

                            </div>
                        </div>
                        </div>
                        
                        @if(
                            empty($optionskeys) || 
                            (is_array($optionskeys) && isset($optionskeys['status']) && $optionskeys['status'] === 401)
                        )
                            <div class="alert alert-danger">
                                {{-- is_array($optionskeys) && isset($optionskeys['error']) ? $optionskeys['error'] : 'No payment options available or unauthorized access.' --}}
                              Sorry for the inconvenience. Please notify the MIS department to contact the payment gateway to whitelist the IP.
                            </div>
                        @endif

    
                        <div class="border p-3 mb-3 rounded d-p-method">
                            <div class="row">
                                <div class="col-sm-8">
                                    <div class="form-check">
                                        <input type="radio" id="payment_option3" name="payment_option" class="form-check-input payment_method" value="Credit/Debit Card">
                                        <label class="form-check-label font-16 fw-bold" for="payment_option3">Credit/Debit Card</label>
                                    </div>
                                </div>
                                <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
                                    <img src="{{ $mastercardimg ?? '' }}" height="24" alt="">
                                    <img src="{{ $visaimg ?? '' }}" height="24" alt="">
                                </div>
                            </div> <!-- end row -->

                            <div class="py-2">
                                
                         
                                @if(!empty($mastercardvalue) && $mastercardvalue === 'Mastercard')
                                <div class="card mb-0 mt-2 c-d-card option_name" data-code="{{ $mastercard ?? '' }}" data-name="{{ $mastercardvalue ?? '' }}" data-image="{{ $mastercardimg ?? '' }}" style="--ct-card-spacer-y: 0.1rem !important; --ct-card-spacer-x: 0.1rem !important; cursor: pointer;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start">
                                            <img src="{{ $mastercardimg ?? '' }}" alt="image" class="me-3 d-sm-block avatar-sm ">
                                            <div class="w-100 overflow-hidden">
                                                <p class="mt-2">{{ $mastercardvalue }}</p>
                                            </div> <!-- end w-100 -->
                                        </div> <!-- end d-flex -->
                                    </div> <!-- end card-body -->
                                </div> <!-- end col -->
                                @endif
    
                        

             
                                @if(!empty($visavalue) && $visavalue === 'Visa')
                                <div class="card mb-0 mt-2 c-d-card option_name" data-code="{{ $visa ?? '' }}" data-name="{{ $visavalue ?? '' }}" data-image="{{ $visaimg ?? '' }}" style="--ct-card-spacer-y: 0.1rem !important; --ct-card-spacer-x: 0.1rem !important; cursor: pointer;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start">
                                            <img src="{{ $visaimg ?? '' }}" alt="image" class="me-3 d-sm-block avatar-sm ">
                                            <div class="w-100 overflow-hidden">
                                                <p class="mt-2">{{ $visavalue ?? '' }}</p>
                                            </div> <!-- end w-100 -->
                                        </div> <!-- end d-flex -->
                                    </div> <!-- end card-body -->
                                </div> <!-- end col -->
                                @endif

                            </div>

                        </div>
                     
                        
                        
                        <div class="border p-3 mb-3 rounded d-p-method">
                            <div class="row">
                                <div class="col-sm-8">
                                    <div class="form-check">
                                        <input type="radio" id="payment_option4" name="payment_option" class="form-check-input payment_method" value="e-Wallet">
                                        <label class="form-check-label font-16 fw-bold" for="payment_option4">e-Wallet</label>
                                    </div>
                                </div>
                                <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
                                    <img src="{{ $gcashimg ?? '' }}" height="24" alt="">
                                    <?php /* <img src="{{ $grabpayimg }}" height="24" alt=""><img src="{{ $mayaimg }}" height="24" alt=""> */ ?>
                                </div>
                            </div> <!-- end row -->

                            <div class="py-2">
                                
                        
                                @if(!empty($gcashvalue) && $gcashvalue === 'GCash')
                                <div class="card mb-0 mt-2 e-wallet option_name" data-code="{{ $gcash ?? '' }}" data-name="{{ $gcashvalue ?? '' }}" data-image="{{ $gcashimg ?? '' }}" style="--ct-card-spacer-y: 0.1rem !important; --ct-card-spacer-x: 0.1rem !important; cursor: pointer;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start">
                                            <img src="{{ $gcashimg ?? '' }}" alt="image" class="me-3 d-sm-block avatar-sm ">
                                            <div class="w-100 overflow-hidden">
                                                <p class="mt-2">{{ $gcashvalue ?? '' }}</p>
                                            </div> <!-- end w-100 -->
                                        </div> <!-- end d-flex -->
                                    </div> <!-- end card-body -->
                                </div> <!-- end col -->
                                @endif
                                <?php /*
                                @if($grabpayvalue == 'GrabPay')
                                <div style="display:none;">
                                <div class="card mb-0 mt-2 e-wallet option_name" data-code="{{ $grabpay }}" data-name="{{ $grabpayvalue }}" data-image="{{ $grabpayimg }}" style="--ct-card-spacer-y: 0.1rem !important; --ct-card-spacer-x: 0.1rem !important; cursor: pointer;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start">
                                            <img src="{{ $grabpayimg }}" alt="image" class="me-3 d-sm-block avatar-sm ">
                                            <div class="w-100 overflow-hidden">
                                                <p class="mt-2">{{ $grabpayvalue }}</p>
                                            </div> <!-- end w-100 -->
                                        </div> <!-- end d-flex -->
                                    </div> <!-- end card-body -->
                                </div> <!-- end col -->
                                </div>
                                @endif
                                */ ?>
                                

                
                                @if(!empty($mayavalue) && $mayavalue === 'GCash')
                                <div class="card mb-0 mt-2 e-wallet option_name" data-code="{{ $maya ?? '' }}" data-name="{{ $mayavalue ?? '' }}" data-image="{{ $mayaimg ?? '' }}" style="--ct-card-spacer-y: 0.1rem !important; --ct-card-spacer-x: 0.1rem !important; cursor: pointer;">
                                    <div class="card-body">
                                        <div class="d-flex align-items-start">
                                            <img src="{{ $mayaimg ?? '' }}" alt="image" class="me-3 d-sm-block avatar-sm ">
                                            <div class="w-100 overflow-hidden">
                                                <p class="mt-2">{{ $mayavalue ?? '' }}</p>
                                            </div> <!-- end w-100 -->
                                        </div> <!-- end d-flex -->
                                    </div> <!-- end card-body -->
                                </div> <!-- end col -->
                                @endif
                                 
                            </div>

                        </div>
                        
                 

                        <div class="border p-3 mb-3 rounded" id="d-transaction">
                            <div class="row">
                                <div class="col-sm-8">
        
                                    <label class="form-check-label font-16 fw-bold">Transaction Details</label>
         
                                    <p class="mb-0  pt-1" id="p_card">{{ $memberPromoInfo->member_promo_code }}</p>
                                    <p class="mb-0  pt-1" id="p_amount">{{ $memberPromoInfo->member_promo_amount }}</p>
                                </div>
                                <div class="col-sm-4">
                                    <img id="imgPayment" src="" style="width: auto; height : 70px;" />
                                    <p id="p_method" style="text-align : center;"></p>
                                </div>
                            </div> <!-- end row -->
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label for="card_number" class="form-label">Card Number</label>
                                        <input type="text" id="card_number" class="form-control" data-toggle="input-mask" data-mask-format="0000 0000 0000 0000" >
                                        <div class="invalid-feedback" id="error-card_number"></div> 
                                    </div>
                                </div>
                            </div> <!-- end row -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="card_holder" class="form-label">Card Holder</label>
                                        <input type="text" id="card_holder" class="form-control">
                                        <div class="invalid-feedback" id="error-card_holder"></div> 
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="card_expiry" class="form-label">Expiry date</label>
                                        <input type="text" id="card_expiry" class="form-control" data-toggle="input-mask" data-mask-format="00/00" placeholder="MM/YY">
                                        <div class="invalid-feedback" id="error-card_expiry"></div> 
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="card_cvv" class="form-label">CVV code</label>
                                        <input type="text" id="card_cvv" class="form-control" data-toggle="input-mask" data-mask-format="000">
                                        <div class="invalid-feedback" id="error-card_cvv"></div> 
                                    </div>
                                </div>
                            </div> <!-- end row -->
                        </div>

                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div id="div_back">
                                <a href="javascript:void(0);" class="btn text-muted d-none d-sm-inline-block btn-link fw-semibold" id="btn_back_options">
                                    <i class="mdi mdi-arrow-left"></i> Back </a>
                                </div>
                            </div> <!-- end col -->
                            <div class="col-sm-6">
                                <div class="text-sm-end">
                                    <button class="btn btn-danger ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l" id="btn_register">
                                         Register </button>

                                    <button class="btn btn-danger ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l" id="btn_next">
                                        <i class="mdi mdi-cash-multiple me-1"></i> Next </button>

                                    <button class="btn btn-danger ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l" id="btn_pay">
                                        <i class="mdi mdi-cash-multiple me-1"></i> PAY {{ number_format($memberPromoInfo->member_promo_amount,2) }} PHP </button> 
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row-->

                    </div> <!-- end col -->
                </div>


            </div> <!-- end .card-body -->
        </div>
        <!-- end auth-fluid-form-box-->

        <!-- Auth fluid right content -->
        <div class="auth-fluid-right text-center" style="background-image : url(https://bestwesternplusmetroclark.com/wp-content/uploads/2023/05/0-02-06-29d642a76a91abfcd0c1f1d2fb8f0269731a74f837bc5e08dc6c76fd096d2ddb_1613fb6d6e7f38ad_1.jpg); background-repeat: no-repeat; background-attachment: fixed; background-size: cover;">
            <div class="">
                <h2 class="mb-3">SGH Membership Program</h2>
                <p class="lead"><i class="mdi mdi-format-quote-open"></i> Join & enjoy exclusive privileges<i class="mdi mdi-format-quote-close"></i>
                </p>
                <p>
                    
                </p>
            </div> <!-- end auth-user-testimonial-->
        </div>
        <!-- end Auth fluid right content -->
    </div>
    <!-- end auth-fluid-->

    <script src="assets/js/jquery-3.5.1.min.js?ver=1.0.0" ></script>
    <!-- Vendor js -->
    <script src="assets/js/vendor.min.js"></script>
    
    <!-- App js -->
    <script src="assets/js/app.min.js"></script>

    <script src="assets/plugins/spinner/dist/spin.min.js?ver=1.0.0"></script>
    <script src="assets/plugins/spinner/dist/ladda.min.js?ver=1.0.0"></script>
    <script type="text/javascript" src="assets/plugins/notify/pnotify.core.js?ver=1.0.0"></script>
    <script type="text/javascript" src="assets/plugins/notify/pnotify.buttons.js?ver=1.0.0"></script>
    <script type="text/javascript" src="assets/plugins/notify/pnotify.nonblock.js?ver=1.0.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

    <script src="assets/plugins/mask/cleave.min.js?ver=1.0.1"></script>

    {!! $script ?? '' !!}
    


</body>

</html>