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

                dt = $('#tbl_active_membership_list').DataTable({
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
                    url: 'active-membership-list',
                    method: 'GET',
                    dataType: 'json',
                    data : _data,
                    success: function(response) {
                        dt.clear().draw();

                        $.each(response.data, function(index, value) {

                            let remarks = '';

                            if (!value.added_by_role_id && value.added_by_referral_id) {
                                // Referral case
                                remarks = `Referred by : ${value.referral_fname} ${value.referral_lname}`;

                                if (remarks === 'Referred by : MIS Department') {
                                    if (['60', '99'].includes(value.id)) { 
                                        remarks = 'Added by : Jeric Adriano';
                                    } else {
                                        remarks = 'Signed up using <b>website</b>'; // Enroll now
                                    }
                                }

                            } else if (value.added_by_role_id && !value.added_by_referral_id) {
                                // Partners
                                remarks = `Added by : ${value.organization}`;

                            } else {
                                // Admin or Mobile
                                remarks = value.is_added_by_admin 
                                    ? 'Added by : <b>Admin/FO</b>' 
                                    : 'Signed up using <b>mobile app</b>';
                            }

                            // Wrap remarks in <small>
                            remarks = `<small>${remarks}</small>`;

                            dt.row.add([
                                value.id,
                                '<a href="javascript: void(0);" class="action-icon btn_view_membership" data-memberpromoid="'+value.encrypted_member_promo_id+'"> <i class="mdi mdi-eye"></i></a>',
                                value.is_password_changed == true ? value.account_no : '<b>'+value.account_no+'</b>',
                                value.is_password_changed == true ? value.member_fname+' '+value.member_lname : '<b>'+value.member_fname+' '+value.member_lname+'</b>',
                                value.member_promo_code,
                                '<a href="'+value.or_image+'" target="_blank">'+value.or_number+'</a>',
                                remarks,
                                value.total_earned_points,
                                '<center><a href="edit-member?m='+value.encrypted_member_promo_id+'"  class="dropdown-item edit_info"><i class="mdi mdi-square-edit-outline me-1"></i> Edit</a></center>',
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
                    url: 'active-membership-list',
                    method: 'GET',
                    dataType: 'json',
                    data : _data,
                    success: function(response) {
                        dt.clear().draw();

                        $.each(response.data, function(index, value) {

                            let remarks = '';

                            if (!value.added_by_role_id && value.added_by_referral_id) {
                                // Referral case
                                remarks = `Referred by : ${value.referral_fname} ${value.referral_lname}`;

                                if (remarks === 'Referred by : MIS Department') {
                                    if (['60', '99'].includes(value.id)) { 
                                        remarks = 'Added by : Jeric Adriano';
                                    } else {
                                        remarks = 'Signed up using <b>website</b>'; // Enroll now
                                    }
                                }

                            } else if (value.added_by_role_id && !value.added_by_referral_id) {
                                // Partners
                                remarks = `Added by : ${value.organization}`;

                            } else {
                                // Admin or Mobile
                                remarks = value.is_added_by_admin 
                                    ? 'Added by : <b>Admin/FO</b>' 
                                    : 'Signed up using <b>mobile app</b>';
                            }

                            // Wrap remarks in <small>
                            remarks = `<small>${remarks}</small>`;

                            dt.row.add([
                                value.id,
                                '<a href="javascript: void(0);" class="action-icon btn_view_membership" data-memberpromoid="'+value.encrypted_member_promo_id+'"> <i class="mdi mdi-eye"></i></a>',
                                value.is_password_changed == true ? value.account_no : '<b>'+value.account_no+'</b>',
                                value.is_password_changed == true ? value.member_fname+' '+value.member_lname : '<b>'+value.member_fname+' '+value.member_lname+'</b>',
                                value.member_promo_code,
                                
                                '<a href="'+value.or_image+'" target="_blank">'+value.or_number+'</a>',
                                remarks,
                                value.total_earned_points,
                                '<center><a href="edit-member?m='+value.encrypted_member_promo_id+'"  class="dropdown-item edit_info"><i class="mdi mdi-square-edit-outline me-1"></i> Edit</a></center>',
                            ]).draw();
                        });

                    },
                    complete: function() {

                        $("#global-loader").fadeOut();
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX error:", status, error);
                    }
                });

            };



    });//document