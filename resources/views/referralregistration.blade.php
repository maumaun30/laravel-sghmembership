<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="utf-8" />
        <title>SGH Membership</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta content="SGH Membership" name="description" />
        <meta content="MIS Dept" name="author" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
        <meta name="based-url" content="{{URL::to('/')}}" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="">
        
        <!-- Theme Config Js -->
        <script src="{{URL::to('/assets/js/hyper-config.js')}}"></script>

        <!-- App css -->
        <link href="{{URL::to('/assets/css/app-saas.min.css')}}" rel="stylesheet" type="text/css" id="app-style" />

        <!-- Icons css -->
        <link href="{{URL::to('/assets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />


        <link href="{{URL::to('/assets/plugins/spinner/dist/ladda-themeless.min.css?ver=1.0.0')}}" rel="stylesheet" type="text/css" /> 
        <link href="{{URL::to('/assets/plugins/notify/pnotify.core.css?ver=1.0.0')}}" rel="stylesheet" type="text/css">
        <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css" rel="stylesheet">
</head>

<body class="authentication-bg pb-0">

    <div class="auth-fluid" >
        <!--Auth fluid left content -->
        <div class="auth-fluid-form-box" style="max-width: 580px !important;">
            <div class="card-body d-flex flex-column h-100 gap-3">

                <!-- Logo -->
                <div class="auth-brand text-center text-lg-start">
                    <a href="javascript:vois(0)" class="logo-dark">
                        <span><img src="{{URL::to('/assets/images/default/logowithname.png')}}" alt="dark logo" height="70"></span>
                    </a>
                    <a href="javascript:vois(0)" class="logo-light">
                        <span><img src="{{URL::to('/assets/images/default/logowithname.png')}}" alt="logo" height="70"></span>
                    </a>
                </div>

                <div class="my-auto mb-3" style="margin-top: -25px !important;">
                    <!-- title-->
                    <h4 class="mt-3">SGH Membership Program</h4>
                    <p class="text-muted mb-4">Join & enjoy exclusive privileges</p>

                    <!-- form -->
                    <form id="membershipForm">
                        <div class="mb-3">
                            <label for="fullname" class="form-label">First Name</label>
                            <input class="form-control" type="text" id="fullname" placeholder="Enter your first name" name="member_fname" id="member_fname">
                            <div class="invalid-feedback" id="error-member_fname"></div> 
                        </div>
                        <div class="mb-3">
                            <label for="fullname" class="form-label">Last Name</label>
                            <input class="form-control" type="text" id="fullname" placeholder="Enter your last name" name="member_lname" id="member_lname">
                            <div class="invalid-feedback" id="error-member_lname"></div> 
                        </div>
                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">Email address</label>
                            <input class="form-control" type="text" id="emailaddress" name="member_email" id="member_email" placeholder="Enter your email">
                            <div class="invalid-feedback" id="error-member_email"></div> 
                        </div>
                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">Contact Number</label>
                            <input class="form-control" type="text" name="member_contactno" id="member_contactno" placeholder="Enter your contact no">
                            <div class="invalid-feedback" id="error-member_contactno"></div> 
                        </div>

                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">Country</label>
                            <select class="form-select" id="country_id" name="country_id">
                                <option value="">-Select-</option>
                                @foreach($countries as $country)
                  
                                  <option value="{{ $country->id }}">{{ $country->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="error-country_id"></div> 
                        </div>

                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">Province</label>
                            <select class="form-select" id="province_id" name="province_id">
                                <option value="">-Select-</option>

                            </select>
                            <div class="invalid-feedback" id="error-province_id"></div> 
                        </div>

                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">City</label>
                            <select class="form-select" id="city_id" name="city_id">
                                <option value="">-Select-</option>

                            </select>
                            <div class="invalid-feedback" id="error-city_id"></div> 
                        </div>
                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">ZIP Code</label>
                            <input class="form-control" type="text" placeholder="ZIP Code" id="zip_code" name="zip_code" >
                            <div class="invalid-feedback" id="error-zip_code"></div> 
                        </div>

                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">Address</label>
                            <textarea class="form-control" type="text"  id="member_address" name="member_address" placeholder="House/Room/Floor No. | Apartment/Compound/Building | Street | Subdivision | Barangay" rows="5" cols="30"></textarea>
                            <div class="invalid-feedback" id="error-member_address"></div> 
                        </div>

                        <br><br>
                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">Membership Card</label>
                            <select class="form-select" name="card_id" id="card_id">                                           

                                <option value="">-- Select a Card --</option>
                                @foreach($cards as $promo)
                                <option value="{{ $promo->id }}">{{ $promo->promo_code }}</option>
                                @endforeach
                              </select>
                              <div class="invalid-feedback" id="error-card_id"></div> 
                        </div>

                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">Amount</label>
                            <input class="form-control" type="text" name="card_amount" id="card_amount" readonly>
                            <div class="invalid-feedback" id="error-card_amount"></div> 
                        </div>

                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">Validity</label>
                            <input class="form-control" type="text" name="validity" id="validity"  readonly>
                            
                        </div>

                        <div class="mb-3">
                            <label for="emailaddress" class="form-label">Referral Code</label>
                            <input type="text" class="form-control" name="referral_code" id="referral_code" readonly value="{{ $referralcode }}">
                            
                        </div>
                        
                        <div class="mb-3" style="display: none;">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="checkbox-signup">
                                <label class="form-check-label" for="checkbox-signup">I accept <a href="javascript: void(0);" class="text-muted">Terms and Conditions</a></label>
                            </div>
                        </div>
                        <div class="mb-0 d-grid text-center mt-3">
                            <button id="btn_register" class="btn btn-primary ladda-button" data-style="expand-right" type="button"> Continue to payment </button>
                        </div>

                    </form>
                    <!-- end form-->
                </div>

                <!-- Footer-->
                <footer class="footer footer-alt">
                    <p class="text-muted">Already have account? <a href="{{ url('/m-auth') }}" class="text-muted ms-1"><b>Log In</b></a></p>
                </footer>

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
    <!-- Vendor js -->
    <script src="{{URL::to('/assets/js/vendor.min.js')}}"></script>
    
    <!-- App js -->
    <script src="{{URL::to('/assets/js/app.min.js')}}"></script>

    <script src="{{URL::to('/assets/plugins/spinner/dist/spin.min.js?ver=1.0.0')}}"></script>
    <script src="{{URL::to('/assets/plugins/spinner/dist/ladda.min.js?ver=1.0.0')}}"></script>
    <script type="text/javascript" src="{{URL::to('/assets/plugins/notify/pnotify.core.js?ver=1.0.0')}}"></script>
    <script type="text/javascript" src="{{URL::to('/assets/plugins/notify/pnotify.buttons.js?ver=1.0.0')}}"></script>
    <script type="text/javascript" src="{{URL::to('/assets/plugins/notify/pnotify.nonblock.js?ver=1.0.0')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>
    <script src="{{URL::to('/assets/scripts/referralregistration.event.handlers.js?ver=1.0.2')}}"></script>

</body>

</html>