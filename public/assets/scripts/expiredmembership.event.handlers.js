    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var count_open = 0;

            $('#div_list').show();
            $('#div_input').hide();
            $('#s_card').val('');
            $('#keyword').val('');
            
            var loadTable = function(){

                dt = $('#tbl_expired_membership_list').DataTable({
                                "bFilter"         : true,
                                "bPaginate"       : true,
                                "bLengthChange"   : false,
                                "pageLength"      : 10,
                                "dom"             : '<"toolbar">frtip',
                                "oLanguage"       : { "sSearch": "Search: ", "sProcessing": "Please wait..." },
                                "rowCallback"     : function( row, data, index ){

                                    $("td:eq(0)",row).attr({

                                        "align":"center"

                                    });

                                    // Add class on 5th column
                                    $("td:eq(5)", row).addClass("table-action");

                                },
                            }); 

                dt.column(0).visible(false);
                //dt.column(4).visible(false);


            }();//end loadTable

            var loadActiveMembership = function(){

                let card = $('#s_card').val();
                let keyword = $('#keyword').val();

                // Show loader before request
                $("#global-loader").fadeIn();

                var _data = { card_id : card, keyword : keyword};

                $.ajax({
                    url: 'expired-membership-list',
                    method: 'GET',
                    dataType: 'json',
                    data : _data,
                    success: function(response) {
                        dt.clear().draw();

                        $.each(response.data, function(index, value) {
                            dt.row.add([
                                value.id,
                                '<a href="javascript: void(0);" class="action-icon btn_view_membership" data-memberpromoid="'+value.encrypted_member_promo_id+'"> <i class="mdi mdi-eye"></i></a>',
                                value.is_password_changed == true ? value.account_no : '<b>'+value.account_no+'</b>',
                                value.is_password_changed == true ? value.member_fname+' '+value.member_lname : '<b>'+value.member_fname+' '+value.member_lname+'</b>',
                                value.member_promo_code,
                                
                                '<a href="'+value.or_image+'" target="_blank">'+value.or_number+'</a>',
                                '<a href="edit-member?m='+value.encrypted_member_promo_id+'"  class=" edit_info"><i class="mdi mdi-square-edit-outline "></i> Edit</a> &nbsp;&nbsp; <a  href="renew-membership?m='+value.encrypted_member_promo_id+'"  class=" renew_info"><i class="mdi mdi-autorenew"></i> Renew</a>',
                            ]).draw();
                        });

                    },
                    complete: function() {
                        // Hide loader after request finishes (success or error)
                        $("#global-loader").fadeOut();
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", status, error);
                    }
                });


            }();//end loadInitialType


            var bindEventHandlers = (function(){

                $('#btn_refresh').click(function(){
                    refreshActiveMembership();
                });

                $(document).on('click','.btn_view_membership',function(){

                    let memberPromoID = $(this).data('memberpromoid');

                    window.location.href = 'membership?m='+memberPromoID;

                });

                
            })();//bindEventHandlers    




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

            var refreshActiveMembership = function(){

                let card = $('#s_card').val();
                let keyword = $('#keyword').val();

                // Show loader before request
                $("#global-loader").fadeIn();

                var _data = { card_id : card, keyword : keyword};

                $.ajax({
                    url: 'expired-membership-list',
                    method: 'GET',
                    dataType: 'json',
                    data : _data,
                    success: function(response) {
                        dt.clear().draw();

                        $.each(response.data, function(index, value) {
                            dt.row.add([
                                value.id,
                                '<a href="javascript: void(0);" class="action-icon btn_view_membership" data-memberpromoid="'+value.encrypted_member_promo_id+'"> <i class="mdi mdi-eye"></i></a>',
                                value.is_password_changed == true ? value.account_no : '<b>'+value.account_no+'</b>',
                                value.is_password_changed == true ? value.member_fname+' '+value.member_lname : '<b>'+value.member_fname+' '+value.member_lname+'</b>',
                                value.member_promo_code,
                                
                                '<a href="'+value.or_image+'" target="_blank">'+value.or_number+'</a>',
                                '<a href="edit-member?m='+value.encrypted_member_promo_id+'"  class=" edit_info"><i class="mdi mdi-square-edit-outline "></i> Edit</a> &nbsp;&nbsp; <a  href="renew-membership?m='+value.encrypted_member_promo_id+'"  class=" renew_info"><i class="mdi mdi-autorenew"></i> Renew</a>',
                            ]).draw();
                        });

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



    });//document