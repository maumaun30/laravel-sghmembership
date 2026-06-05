    $(document).ready(function(){

            var _memberId;    

            var bindEventHandlers = (function(){


                $(document).on('click','.btn_remove_member',function(){

                    _memberId = $(this).data('memberid');

                    $('#modal_confirmation').modal('show');

                });

                $('#btn_yes').click(function(){
                    removeMember().done(function(response){
                        showNotification(response);
                        
                        $('.member-'+response.member_id).remove();

                        $('#modal_confirmation').modal('hide');

                        location.reload();
                        
                    });
                });

                $(document).on('click','.btn_approve_paid',function(){

                    let member_promo_id = $(this).data('id');

                    var _data={ member_promo_id : member_promo_id};

                    $.ajax({
                        "dataType"   : "JSON",
                        "type"       : "PUT",
                        "url"        : "update-paid-approval",
                        "data"       : _data,
                        "headers"    : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        "success" : function(response){

                            showNotification(response);

                            $('.member-'+response.member_id).remove();

                            location.reload();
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

                $(document).on('click','.btn_member_view',function(){

  
                    let memberId = $(this).data('memberid');

                    $('#modal_member_info').modal('show');

                    $.get(`/approval/memberspromo/${memberId}`, function(data) {
                        //console.log(data)
                        $('#span-member-name').text(data.member.member_fname+' '+data.member.member_lname);
                        $('#span-member-email').text(data.member.member_email);
                        $('#span-member-contact').text(data.member.member_contactno);
                        $('#span-membership-card').text(data.member_promo_code);
                        $('#span-membership-amount').text(data.member_promo_amount);

                        $('#span-payment-method').text(data.payment_method);
                        $('#span-payment-merchant').text(data.merchant_reference_id);
                        $('#span-payment-transaction').text(data.transaction_reference_id);


                        if(data.payment_method == 'Cash'){
                            $('.paymentonline').hide();
                        }else{
                            $('.paymentonline').show();
                        }
                    });

                });
                

            })();//bindEventHandlers    

            var removeMember = function(){

                var _data={member_id : _memberId};

                return $.ajax({
                    "dataType"  : "JSON",
                    "type"      : "DELETE",
                    "url"       : "delete-queue",
                    "data"      : _data,
                    "headers": {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    "beforeSend" : function(){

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