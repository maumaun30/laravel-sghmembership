    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var count_open = 0;

            $('#card_id').val('');
            $('#card_amount').val('');
            $('#validity').val('');
            $('#div_card_desc').hide();
            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').text('');

            $('#country_id').val('');
            $('#province_id').val('');
            $('#city_id').val('');
            $('#zip_code').val('');

            $('#membershipForm')[0].reset();
            
            var bindEventHandlers = (function(){

                $(document).on('change','#card_id',function(){

                    if($(this).val() == ''){
                        $('#card_amount').val('');
                        $('#validity').val('');
                        $('#div_card_desc').html('');
                        $('#div_card_desc').hide();
                        return false;
                    }

                    $('#div_card_desc').html('');

                    var _data = {promo_id : $(this).val()};

                    $.ajax({
                        "dataType" : "html",
                        "type"       : "GET",
                        "url"        : "selected-card-privileges",
                        "data" : _data,
                        "beforeSend" : function(){ 
                        },
                        "success"    : function(htmlresponse){

                            $('#div_card_desc').show();

                            $('#div_card_desc').html(htmlresponse);

                        }
                    });

                    $.ajax({
                        "dataType" : "JSON",
                        "type"       : "GET",
                        "url"        : "membership-cards-edit",
                        "data" : _data,
                        "beforeSend" : function(){ 
                        },
                        "success"    : function(json){

                            $('#card_amount').val(json.data.promo_amount);
                            $('#validity').val(json.data.duration.duration);

                        }
                    });

                });

                $('#btn_register').click(function(){

                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');
                  
                    var l = Ladda.create(this);
                    l.start();

                    createNewMember().done(function(response){
                        //showNotification(response);
                        if(response.stat == 'success'){

                           // setTimeout(function() {
                                
                                if(response.stat == 'success'){

                                    window.location.href = 'mp?m='+response.member_promo_id;
                                    /*Swal.fire({
                                      title: 'Thank you for signing up!',
                                      text: 'Please proceed with the payment process.',
                                      icon: 'success',
                                      confirmButtonText: 'Ok'
                              
                                    }).then((result) => {
                                      if (result.isConfirmed) {
                                         $('#membershipForm')[0].reset();
                                         //window.location.reload();
                                         window.location.href = 'wp?m='+response.member_promo_id;
                                      }
                                    });*/
                                }else{
                                    showNotification(response);
                                }

                            //}, 1000);
                            
                        }else{
                            showNotification(response);
                        }
                    }).always(function(){

                        l.stop();
                        clearInterval();
                        
                    });
                  
                });

                $('#btn_continue').click(function(){

                    //window.location.href = 'wp';
                });


                $(document).on('change','#country_id',function(){
                  
                        let countryid = $(this).val();

                        $('#province_id').html('<option value="">-Select-</option>');
                        $('#city_id').html('<option value="">-Select-</option>');

                        if(countryid == ''){

                            if($('#city_id').val() == ''){
                                $('#zip_code').val('');
                            }
                            $('#province_id').html('<option value="">-Select-</option>');
                            $('#city_id').html('<option value="">-Select-</option>');
                            return false;
                        }

                        var _data={country_id : countryid};

                        $.ajax({
                            "dataType" : "html",
                            "type"     : "GET",
                            "url"      : "get-provinces",
                            "data"      : _data,
                            success:function(response){

                                $('#province_id').html('<option value="">-Select-</option>'+response);

                                return false;
                            }
                        });

                    });

                    $(document).on('change','#province_id',function(){
                  
                        let provinceid = $(this).val();

                        //$('#city_id option:selected').remove();
                        
                        $('#city_id').html('<option value="">-Select-</option>');

                        if(provinceid == ''){

                            $('#city_id').html('<option value="">-Select-</option>');

                            if($('#city_id').val() == ''){
                                $('#zip_code').val('');
                            }
                            return false;
                        }

                        var _data={province_id : provinceid};

                        $.ajax({
                            "dataType" : "html",
                            "type"     : "GET",
                            "url"      : "get-cities",
                            "data"      : _data,
                            success:function(response){

                                $('#city_id').html('<option value="">-Select-</option>'+response);
                                $('#zip_code').val('');

                                return false;
                            }
                        });

                    });


  
            })();//bindEventHandlers   

            var createNewMember = function(){

                var _data = $('#membershipForm').serializeArray();
                
                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "registration-create",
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