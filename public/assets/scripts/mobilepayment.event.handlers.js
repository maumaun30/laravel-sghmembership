    $(document).ready(function(){

        $('#btn_back_options').hide();
        
        
        /*$('#d-c-method').show();
        $('.d-p-method').show();
        */

        $('.b-transfer').show();
        $('.c-d-card').show();
        $('.e-wallet').show();

        $('#btn_next').prop('disabled', true);
        $('#btn_register').hide();
        $('#btn_next').hide();
        $('#btn_pay').hide();

        $(".payment_method").prop("checked", false);
        
        $('#d-transaction').hide();

        new Cleave('#card_number', {
            creditCard: true
        });

        new Cleave('#card_cvv', {
            numeral: true,
            numeralPositiveOnly: true,
            stripLeadingZeroes: true,
            numeralIntegerScale: 4, // allows up to 4 digits
            numeralThousandsGroupStyle: 'none' // disables comma separators
        });

        new Cleave('#card_expiry', {
            date: true,
            datePattern: ['m', 'y']
        });


        var bindEventHandlers = (function(){

            $(document).on("change", ".payment_method", function () {


                let selected = $(this).val();

                if (selected == 'Cash') {

                    $('.b-transfer').hide();
                    $('.c-d-card').hide();
                    $('.e-wallet').hide();

                    $('#btn_next').prop('disabled',false);
                    $('#btn_register').show();
                    $('#btn_next').hide();
                    $('#btn_pay').hide();
                  
                }else if (selected == 'Bank Transfer') {

                    $('.b-transfer').show();
                    $('.c-d-card').hide();
                    $('.e-wallet').hide();

                    $('#btn_next').prop('disabled',true);
                    $('#btn_register').hide();
                    $('#btn_next').show();
                    $('#btn_pay').hide();
                  
                }else if (selected == 'Credit/Debit Card') {

                    $('.b-transfer').hide();
                    $('.c-d-card').show();
                    $('.e-wallet').hide();

                    $('#btn_next').prop('disabled',true);
                    $('#btn_register').hide();
                    $('#btn_next').show();
                    $('#btn_pay').hide();
                  
                }else if (selected == 'e-Wallet') {

                    $('.b-transfer').hide();
                    $('.c-d-card').hide();
                    $('.e-wallet').show();

                    $('#btn_next').prop('disabled',true);
                    $('#btn_register').hide();
                    $('#btn_next').show();
                    $('#btn_pay').hide();
                  
                }
            });

            $(document).on('click','.option_name',function(){

                let optionkey = $(this).data('code');
                let optionname = $(this).data('name');
                let optionlogo = $(this).data('image');

                _paymentUniqueKey = optionkey;
                _paymentName = optionname;
                _paymentLogo = optionlogo;
                
               // $('.option_name').removeClass('boxclicked');

               // $(this).addClass('boxclicked');
               
               let selected = $(this).data('name');

                
                  
                if (selected == 'Cash') {

                    //$('.b-transfer').show();
                    //$('.c-d-card').hide();
                    //$('.e-wallet').hide();
                    
                    $('#btn_next').prop('disabled',false);
                    $('#btn_register').show();
                    $('#btn_next').hide();
                    $('#btn_pay').hide();

                    
                  
                }else if (selected == 'MasterCard' ||  selected == 'Visa') {

                    //$('.b-transfer').hide();
                    //$('.c-d-card').show();
                    //$('.e-wallet').hide();

                    $('#btn_next').prop('disabled',true);
                    $('#btn_register').hide();
                    $('#btn_next').show();
                    $('#btn_pay').hide();
                  

                }else{// the rest qr code

                    //$('.b-transfer').hide();
                    //$('.c-d-card').hide();
                    //$('.e-wallet').hide();

                    $('#btn_next').prop('disabled',true);
                    $('#btn_register').hide();
                    $('#btn_next').show();
                    $('#btn_pay').hide();
                }


                if(optionkey == '' || optionkey == null){
                    $('#btn_next').prop('disabled',true);
                }else{
                    $('#btn_next').prop('disabled',false);
                }
                //$(this).css('background-color','#FF0000 !important');

            });


            $(document).on('click','#btn_register',function(){

                var l = Ladda.create(this);
                    l.start();

                var _data = { member_promo_id : $('meta[name="mproid"]').attr('content') };

                $.ajax({
                    "dataType"  : "json",
                    "type"      : "PUT",
                    "url"       : "wp-update",
                    "data"      : _data,
                    "headers"    : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    "success" : function(response){
                        if(response.stat == 'success'){

                            Swal.fire({
                              title: 'Thank you for signing up!',
                              text: 'Please proceed with the payment process.',
                              icon: 'success',
                              confirmButtonText: 'Ok'
                      
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    //$('#membershipForm')[0].reset();
                                    //window.location.reload();
                                    window.location.href = 'registration';
                                }
                            });

                            l.stop();
                            clearInterval();
                        }
                  },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                const field = $('[name="' + key + '"]');
                                field.addClass('is-invalid');
                                $('#error-' + key).text(value[0]);
                            });
                        }
                    }                

                });


            });

            $(document).on('click','#btn_next',function(){


                if(_paymentName == 'MasterCard' || _paymentName == 'Visa'){
                    
                    $('#btn_back_options').show();
                            
                    $('#btn_register').hide();
                    $('#btn_next').hide();
                    $('#btn_pay').show();
                    $('#btn_pay').prop('disabled', true);
                    
                    $('#d-c-method').hide();
                    $('.d-p-method').hide();
                    $('#d-transaction').show();
                    
                    
                    //$('#p_card').text('xxxx');
                    //$('#p_amount').text('yyyy');
                    $('#imgPayment').attr('src', _paymentLogo);
                    $('#p_method').text(_paymentName);
                    
                    
                    //let total = response.total;

                    // Format with comma and 2 decimal places
                    /*let formattedTotal = total.toLocaleString('en-US', { 
                        minimumFractionDigits: 2, 
                        maximumFractionDigits: 2 
                    });*/
                    
                    //$('#btn_pay').text('Pay ' + total + ' PHP');
                    //$('#btn_pay').text('Pay');
                    

                }else{


                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');

                    var l = Ladda.create(this);
                    l.start();

                    processCheckout().done(function(response){

                        console.log(response)

                        if(response.info.status == 200){
                            
                            window.location.href = response.info.data.payment_url; 
                        }
                        
                    }).always(function(){

                        l.stop();
                        clearInterval();
                        
                    });

                }

                


            });

            $(document).on('click','#btn_pay',function(){

                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').text('');

                var l = Ladda.create(this);
                l.start();

                processPayment().done(function(response){

                    console.log(response)
                    if(response.stat == 'error'){
                        
                        // Collect all messages
                        let allMessages = [];
                        
                        $.each(response.messages, function(key, value) {
                            if (Array.isArray(value)) {
                                //allMessages.push(key + ': ' + value.join(', '));
                                allMessages.push(value.join(', '));
                            } else {
                                allMessages.push(value);
                            }
                        });
                        
                        //how alert if messages exist
                        if (allMessages.length > 0) {
                            //alert(allMessages.join("\n"));
                            showNotification({title:"",stat:"error",msg:allMessages.join("\n")});
                        } else {
                            //alert('An unknown error occurred.');
                            showNotification({title:"",stat:"error",msg:"An unknown error occurred."});
                        }
                    }else{
                        
                        if(response.info.status == 200){
                            
                            window.location.href = 'success-payment?m='+$('meta[name="mproid"]').attr('content');
                            
                        }
                        
                    }

                }).always(function(){

                    l.stop();
                    clearInterval();
                    
                });


            });
            
            $(document).on('click','#btn_back_options',function(){


                    $('#btn_back_options').hide();
                    
                    
                    /*$('#d-c-method').show();
                    $('.d-p-method').show();
                    */

                    $('.b-transfer').show();
                    $('.c-d-card').show();
                    $('.e-wallet').show();

                    $('#d-c-method').show();
                    $('.d-p-method').show();
                    $('#d-transaction').show();

                    $('#btn_register').hide();
                    $('#btn_next').hide();
                    $('#btn_pay').hide();

                    $(".payment_method").prop("checked", false);
                    
                    $('#d-transaction').hide();


                    if (_paymentName == 'Cash') {

                    //$('.b-transfer').show();
                    //$('.c-d-card').hide();
                    //$('.e-wallet').hide();
                    

                        $('#btn_register').show();
                        $('#btn_next').hide();
                        $('#btn_pay').hide();

                        
                      
                    }else if (_paymentName == 'MasterCard' ||  _paymentName == 'Visa') {

                        //$('.b-transfer').hide();
                        //$('.c-d-card').show();
                        //$('.e-wallet').hide();

                        $('#btn_register').hide();
                        $('#btn_next').show();
                        $('#btn_pay').hide();
                      

                    }else{// the rest qr code

                        //$('.b-transfer').hide();
                        //$('.c-d-card').hide();
                        //$('.e-wallet').hide();

             
                        $('#btn_register').hide();
                        $('#btn_next').show();
                        $('#btn_pay').hide();
                    }



                    //$('.cursor-pointer').addClass('dark:border-n0 border-white');


                
                    /*$('#btn_back_options').hide();
                
                    $('#d-c-method').show();
                    $('.d-p-method').show();
                    $('#d-transaction').hide();
            
                    $('.b-transfer').hide();
                    $('.c-d-card').hide();
                    $('.e-wallet').hide();
            
                    $('#btn_next').prop('disabled', true);
                    $('#btn_register').hide();
                    $('#btn_next').hide();
                    $('#btn_pay').hide();
            
                    $(".payment_method").prop("checked", false);
                    
                    $('.option_name').removeClass('boxclicked');
                    */
                    
                    $("#card_number").val('');
                    $("#card_holder").val('');
                    $("#card_expiry").val('');
                    $("#card_cvv").val('');
                    
                    

            });
            
            

        })();//bindEventHandlers   

        function checkInputs() {
            let cardNumber = $("#card_number").val().trim();
            let cardHolder = $("#card_holder").val().trim();
            let cardExpiry = $("#card_expiry").val().trim();
            let cardCvv = $("#card_cvv").val().trim();
    
            if (cardNumber && cardHolder && cardExpiry && cardCvv) {
                $("#btn_pay").prop("disabled", false);
            } else {
                $("#btn_pay").prop("disabled", true);
            }
        }
    
        $("#card_number, #card_holder, #card_expiry, #card_cvv").on("input", checkInputs);


        var processCheckout = function(){
                
            const offsetInMinutes = new Date().getTimezoneOffset(); // e.g., -480 for UTC+8
            const sign = offsetInMinutes <= 0 ? "+" : "-";
            const absOffset = Math.abs(offsetInMinutes);
            const hours = String(Math.floor(absOffset / 60)).padStart(2, '0');
            const minutes = String(absOffset % 60).padStart(2, '0');
            const browserData = {
                timezone: `${sign}${hours}${minutes}`, 
                browser_color_depth: screen.colorDepth,
                browser_language: navigator.language || navigator.userLanguage,
                browser_screen_height: screen.height,
                browser_screen_width: screen.width,
                os: navigator.platform,
                browser_accept_header: navigator?.userAgentData?.brands ? navigator.userAgentData.brands.map(b => b.brand).join(', ') : '',
                user_agent: navigator.userAgent,
                browser_javascript_enabled: true,
                browser_java_enabled: navigator.javaEnabled(),
                accept_content: navigator?.userAgentData?.uaFullVersion || 'N/A'
        };

        var _data = [
            { name: 'paymentbrand', value: _paymentName },
            { name: 'optionkey', value: _paymentUniqueKey },
            { name: 'member_promo_id', value: $('meta[name="mproid"]').attr('content') }
        ];
        
        for (const [key, value] of Object.entries(browserData)) {
            _data.push({ name: key, value: value });
        }


        return $.ajax({
            "dataType"  : "json",
            "type"      : "PUT",
            "url"       : "checkout",
            "data"      : _data,
            "headers"    : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
            "beforeSend" : function(){

          },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        const field = $('[name="' + key + '"]');
                        field.addClass('is-invalid');
                        $('#error-' + key).text(value[0]);
                    });
                }
            }                

        });
    };

    var processPayment = function(){
            
            const offsetInMinutes = new Date().getTimezoneOffset(); // e.g., -480 for UTC+8
            const sign = offsetInMinutes <= 0 ? "+" : "-";
            const absOffset = Math.abs(offsetInMinutes);
            const hours = String(Math.floor(absOffset / 60)).padStart(2, '0');
            const minutes = String(absOffset % 60).padStart(2, '0');

            const browserData = {
                timezone: `${sign}${hours}${minutes}`,
                browser_color_depth: screen.colorDepth,
                browser_language: navigator.language || navigator.userLanguage,
                browser_screen_height: screen.height,
                browser_screen_width: screen.width,
                os: navigator.platform,
                browser_accept_header: navigator?.userAgentData?.brands ? navigator.userAgentData.brands.map(b => b.brand).join(', ') : '',
                user_agent: navigator.userAgent,
                browser_javascript_enabled: true,
                browser_java_enabled: navigator.javaEnabled(),
                accept_content: navigator?.userAgentData?.uaFullVersion || 'N/A'
            };

            var _data = {
                
                card_number : $('#card_number').val(),
                card_holder : $('#card_holder').val(),
                card_expiry : $('#card_expiry').val(),
                card_cvv : $('#card_cvv').val(),
                paymentbrand : _paymentName,
                optionkey : _paymentUniqueKey,
                member_promo_id : $('meta[name="mproid"]').attr('content'),
                ...browserData // Merges all fields from browserData into _data
            };

            return $.ajax({
                "dataType"  : "json",
                "type"      : "PUT",
                "url"       : "payment",
                "data"      : _data,
                "headers"    : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                "beforeSend" : function(){

              },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function(key, value) {
                            const field = $('[name="' + key + '"]');
                            field.addClass('is-invalid');
                            $('#error-' + key).text(value[0]);
                        });
                    }
                }                

            });
        };
        

        var showNotification = function(obj){

            PNotify.removeAll(); //remove all notifications
            new PNotify({
                title:  obj.title,
                text:  obj.msg,
                type:  obj.stat
            });

        };

        var showList= function(f){
            if(f == 'show_table'){
                $('#div_list').show();
                $('#div_input').hide();
            }else if(f == 'show_input'){
                $('#div_list').hide();
                $('#div_input').show();
            }
        }



    });//document