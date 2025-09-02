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

                            setTimeout(function() {
                                
                                if(response.stat == 'success'){

                                    Swal.fire({
                                      title: 'Thank you for signing up!',
                                      text: 'Please proceed with the payment process.',
                                      icon: 'success',
                                      confirmButtonText: 'Ok'
                              
                                    }).then((result) => {
                                      if (result.isConfirmed) {
                                         $('#membershipForm')[0].reset();
                                         window.location.reload();
                                      }
                                    });
                                }else{
                                    showNotification(response);
                                }

                            }, 1000);
                            
                        }
                    }).always(function(){

                        l.stop();
                        clearInterval();
                        
                    });
                  
                });
  
            })();//bindEventHandlers   

            var createNewMember = function(){

                var _data = $('#membershipForm').serializeArray();
                
                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "create-new-member",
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