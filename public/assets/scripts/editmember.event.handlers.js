    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var count_open = 0;
            $('#div_list').show();
            $('#div_input').hide();
            $('#card_id').val('');
            $('#div_card_desc').html('');
            $('#frm_member')[0].reset();
            $('.form-control').removeClass('is-invalid');
            $('.invalid-feedback').text('');
            
            var loadTable = function(){

                var _data = {promo_id : $('#card_id').val()};

                $.ajax({
                    "dataType" : "html",
                    "type"       : "GET",
                    "url"        : "card-desc",
                    "data" : _data,
                    "beforeSend" : function(){ 
                    },
                    "success"    : function(htmlresponse){

                        $('#div_card_desc').html(htmlresponse);

                    }
                });

            }();//end loadTable


            var bindEventHandlers = (function(){

                $(document).on('change','#card_id',function(){

                    if($(this).val() == ''){
                        $('#card_amount').val('');
                        $('#div_card_desc').html('');
                        return false;
                    }

                    $('#div_card_desc').html('');

                    var _data = {promo_id : $(this).val()};

                    $.ajax({
                        "dataType" : "html",
                        "type"       : "GET",
                        "url"        : "card-desc",
                        "data" : _data,
                        "beforeSend" : function(){ 
                        },
                        "success"    : function(htmlresponse){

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

                        }
                    });

                });

                $('#btn_update').click(function(){

                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');
                  
                    var l = Ladda.create(this);
                    l.start();

                    updateExistingMember().done(function(response){
                        showNotification(response);
                        if(response.stat == 'success'){

                            if(response.newordonothing == 'yes'){ //changing of card

                                setTimeout(function() {
                                    window.location.href = 'edit-view-member?m='+response.member_promo_id;
                                }, 1000);

                            }else if(response.newordonothing == 'no'){ //nothing happens on card only the member's info updated.

                                setTimeout(function() {
                                    window.location.href = 'membership?m='+response.member_promo_id;
                                }, 1000);

                            }else if(response.newordonothing == 'unpaid'){

                                setTimeout(function() {
                                    window.location.href = 'approval-queue';
                                }, 1000);
                            }

                        }
                    }).always(function(){

                        l.stop();
                        clearInterval();
                        
                    });
                  
                });
                
            })();//bindEventHandlers   

            var updateExistingMember = function(){

                var _data = $('#frm_member').serializeArray();
                _data.push({name : "member_photo" ,value : $('img[name="member_photo"]').attr('src')});

                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "update-existing-member",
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