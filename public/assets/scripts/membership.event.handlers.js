    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var _memberPromoPrivilegeID; 
            var count_open = 0;

            var loadMembershipPrivileges = function(){

                $('#membership-container').html('');

                // Show loader before request
                $("#global-loader").fadeIn();

                $.ajax({
                    "dataType" : "html",
                    "type"       : "GET",
                    "url"        : "membership-privileges?m="+$('#member_promo_id').val(),
                    "beforeSend" : function(){ 

                    },
                    "success"    : function(htmlresponse){

                        $('#membership-container').html(htmlresponse);

                    },
                    complete: function() {
                        // Hide loader after request finishes (success or error)
                        $("#global-loader").fadeOut();
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", status, error);
                    }

                });



            }();//end loadTable


            var bindEventHandlers = (function(){


                $(document).on('click','.btn_use_privilege',function(){

                    _memberPromoPrivilegeID = $(this).data('memberprivilegeid');

                    let desc = $(this).data("description");   // get privilege description

                    $("#p_desc").text(desc);

                    $('#modal_use_privilege').modal('show');

                });

                $(document).on('click','#btn_yes_avail',function(){
                  
                    var l = Ladda.create(this);
                    l.start();

                    createClaimPrivilege().done(function(response){

                        showNotification(response);
                        if(response.stat == 'success'){
                            
                            $('#modal_use_privilege').modal('hide');

                            //refresh page here
                            refreshContainer();

                        }

                    }).always(function(){

                        l.stop();
                        clearInterval();
                        
                    });
                      
                });

                $(document).on('click', '.toggle-chunks', function() {
                    
                    var $this = $(this);
                    var current = parseInt($this.data('current'));
                    var $td = $this.closest('td');
                    var $chunks = $td.find('.claim-chunk');

                    var next = current + 1;

                    if($chunks.eq(next).length) {
                        $chunks.eq(next).removeClass('d-none');
                        $this.data('current', next);

                        // Change link text if this is the last chunk
                        if(next === $chunks.length - 1) {
                            $this.text('See Less');
                        }
                    } else {
                        // Reset to initial state
                        $chunks.not(':first').addClass('d-none');
                        $this.data('current', 0);
                        $this.text('See More');
                    }
                });


            })();//bindEventHandlers    

            var createClaimPrivilege = function(){

                var _data = { member_promo_privilege_id : _memberPromoPrivilegeID, member_id : $('#member_id').val() }

                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "claim-privilege",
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

            var refreshContainer = function(){

                $('#membership-container').html('');

                $.ajax({
                    "dataType" : "html",
                    "type"       : "GET",
                    "url"        : "membership-privileges?m="+$('#member_promo_id').val(),
                    "beforeSend" : function(){ 

                        // Show loader before request
                        $("#global-loader").fadeIn();
                    },
                    "success"    : function(htmlresponse){

                        $('#membership-container').html(htmlresponse);

                    },
                    complete: function() {
                        // Hide loader after request finishes (success or error)
                        $("#global-loader").fadeOut();
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", status, error);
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