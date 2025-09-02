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