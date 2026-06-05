<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="utf-8" />
        <title>SGH Membership</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />

        <!-- App favicon -->
        <link rel="shortcut icon" href="">
        
        <!-- Theme Config Js -->
        <script src="assets/js/hyper-config.js"></script>

        <!-- App css -->
        <link href="assets/css/app-saas.min.css" rel="stylesheet" type="text/css" id="app-style" />

        <!-- Icons css -->
        <link href="assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    </head>
    
    <body class="authentication-bg position-relative">
        <div class="position-absolute start-0 end-0 start-0 bottom-0 w-100 h-100">
            <svg xmlns='http://www.w3.org/2000/svg' width='100%' height='100%' viewBox='0 0 800 800'>
                <g fill-opacity='0.22'>
                    <circle style="fill: rgba(var(--ct-primary-rgb), 0.1);" cx='400' cy='400' r='600'/>
                    <circle style="fill: rgba(var(--ct-primary-rgb), 0.2);" cx='400' cy='400' r='500'/>
                    <circle style="fill: rgba(var(--ct-primary-rgb), 0.3);" cx='400' cy='400' r='300'/>
                    <circle style="fill: rgba(var(--ct-primary-rgb), 0.4);" cx='400' cy='400' r='200'/>
                    <circle style="fill: rgba(var(--ct-primary-rgb), 0.5);" cx='400' cy='400' r='100'/>
                </g>
            </svg>
        </div>
        <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5 position-relative">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xxl-4 col-lg-5">
                        <div class="card">

                            <!-- Logo -->
                            <div class="card-header py-4 text-center ">
                                <a href="#">
                                    <span><img src="assets/images/default/logowithname.png" alt="logo" height="120"></span>
                                </a>
                            </div>

                            <div class="card-body p-4">
                                
                                <div class="text-center w-75 m-auto" style="margin-top: -30px !important;">
                                    <h4 class="text-dark-50 text-center pb-0 fw-bold">SGH Referral Points</h4>
                                </div>

                                <form>


                                    <div class="mb-3">
                                        <label for="referral_code" class="form-label">Referral Code</label>
                                        <input id="referral_code" type="text" class="form-control " name="referral_code"  autofocus placeholder="Enter your Referral Code">

                                        <div class="alert invalidfeedback" style="color : #FF0000; margin-left: -20px;" id="error-referral_code"></div>
                                    </div>



                                    <div class="mb-3 mb-0 text-center">
                                        <button class="btn btn-primary" type="button" style="width: 100%;" id="btn_submit"> Submit </button>

                                    </div>
                                    


                                </form>
                            </div> <!-- end card-body -->
                        </div>
                        <!-- end card -->

                        <div class="row mt-3" style="display: none;">
                            <div class="col-12 text-center">
                                <p class="text-muted">Don't have an account? <a href="#" class="text-muted ms-1"><b>Sign Up</b></a></p>
                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->

                    </div> <!-- end col -->
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>
        <!-- end page -->

        <footer class="footer footer-alt">
            <script>document.write(new Date().getFullYear())</script> © SGH Membership
        </footer>
        <!-- Vendor js -->
        <script src="assets/js/vendor.min.js"></script>
        
        <!-- App js -->
        <script src="assets/js/app.min.js"></script>


        <script>
            
            $(document).ready(function(){

                $('#btn_submit').click(function(){

                    var referral_code = $('#referral_code').val();

                    if(referral_code == '' || referral_code == null || referral_code == ' '){
                        $('#error-referral_code').text('Referral Code is required');
                        return false;
                    }

                    $.getJSON('check-code',{ referral_code:referral_code }, function(response){

                        if(response.stat == 'success'){
                            window.location.href = 'referral-details?referral_code='+referral_code;
                        }else{
                            $('#error-referral_code').text(response.msg);
                        }
                    }); 

                });

            });
        </script>
    </body>
</html>
