    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var count_open = 0;

            //$('#member_promo_id').val('');
            $('#or_number').val('');
            $('img[name="or_image"]').attr('src', 'assets/images/default/default-img.jpg');


            var loadTable = function(){



            }();//end loadTable


            var bindEventHandlers = (function(){

                $(document).on('click','#btn_proceed_to_payment',function(){

                    // Remove "disabled" class first if present
                    var paymentTabLink = $('a[href="#payment-information"]');
                    paymentTabLink.removeClass('disabled');

                    // Use Bootstrap 5 Tab API to show
                    var tab = new bootstrap.Tab(paymentTabLink[0]);
                    tab.show();

                    // Optional: re-disable the tab after showing
                    paymentTabLink.addClass('disabled');

                });

                $(document).on('click','#btn_back_to_personal_info',function(){

                    // Select the Personal Info tab link
                    var personalTabLink = $('a[href="#billing-information"]')[0];

                    // Show the tab using Bootstrap 5 Tab API
                    var tab = new bootstrap.Tab(personalTabLink);
                    tab.show();

                });

                $('#btn_browse_photo').click(function(event){
                      event.preventDefault();
                      $('input[name="file_upload_attachment[]"]').click();
                });



                $('input[name="file_upload_attachment[]"]').change(function(event){
                    var _files=event.target.files;

                    $('#div_img_loader').show();

                    var data=new FormData();
                    $.each(_files, function(key, value){
                        data.append("file_upload_attachment[]", value); 
                    });


                    $.ajax({
                        url : "upload-receipt",
                        type : "POST",
                        data : data,
                        cache : false,
                        dataType : 'json',
                        processData : false,
                        contentType : false,
                        headers   : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        success : function(response){

                            if(response.stat == "success"){
                                
                                $('#div_img_loader').hide();

                                $('img[name="or_image"]').attr('src',response.path);


                            }else{
                                showNotification(response);
                            }
                            

                        }
                    });

                });

                $(document).on('click','#btn_complete_transaction',function(){

                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');
                  
                    var l = Ladda.create(this);
                    l.start();

                    updatePayment().done(function(response){
                        showNotification(response);
                        if(response.stat == 'success'){

                            setTimeout(function() {
                                window.location.href = 'membership?m='+response.member_promo_id;
                            }, 1000);
                            
                        }
                    }).always(function(){

                        l.stop();
                        clearInterval();
                        
                    });

                });




            })();//bindEventHandlers    

            var updatePayment = function(){

                var _data = { member_promo_id : $('#member_promo_id').val(), payment_method : $('#payment_method').val(), or_number : $('#or_number').val(), or_image : $('img[name="or_image"]').attr('src') }

                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "payment-update",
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

                                $('#btn_browse_photo').css('margin-top','12px')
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