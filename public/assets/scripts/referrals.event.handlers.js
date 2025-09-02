    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var count_open = 0;

            $('#div_list').show();
            $('#div_input').hide();
            $('#keyword').val('');

            var dt; 
            var l;


            var loadTableReport = function(){

                dt = $('#tbl_referrals_list').DataTable({
                                "bFilter"         : false,
                                "bPaginate"       : true,
                                "bLengthChange"   : false,
                                "pageLength"      : 30,
                                "dom"             : '<"generate">frtip',
                                "oLanguage"       : { "sSearch": "Search: ", "sProcessing": "Please wait..." },
                                "rowCallback"     : function( row, data, index ){

                                    $("td:eq(0)",row).attr({

                                        "align":"center"

                                    });

                                    $("td:eq(6)", row).addClass("table-action");


                                },
                            }); 

                dt.column(0).visible(false);
                dt.column(8).visible(false);
                dt.column(9).visible(false);
                dt.column(10).visible(false);

                var createAddButton=function(){
                    var _btnNew='<button id="btn_add" data-toggle="modal" data-target="" type="button" class="btn btn-primary" style="margin-bottom:15px;"><i class="fa fa-plus"></i> Add Referral</button>';
                    $("div.generate").html(_btnNew);
                }();

            }();//end loadTableReport



            var bindEventHandlers = (function(){

                //Filter search on print report
                $('#btn_refresh').click(function(){

                    var keyword = $('#keyword').val();

                    if(keyword == '' || keyword == null || keyword == ' '){
                      //return false;
                    }

                    l = Ladda.create(this);
                    l.start();

                    loadDirectory();

                    l.stop();
                    clearInterval();
                    
                });


                
                $(document).on('click','.btn_view_referral',function(){

                    let referralId = $(this).data('referralid');

                    window.location.href = 'view-referral?r='+referralId;

                });

                $('#btn_add').click(function(){
                    _flag = "add";
                    $('#frm_referral')[0].reset();
                    showList('show_input');
                });

                $('#btn_cancel').click(function(){
                    showList('show_table');
                });

                $('#tbl_referrals_list tbody').on('click','.edit_info',function(){
                    _flag = "edit";
                     _selectRowObj = $(this).closest('tr');
                    var data       = dt.row(_selectRowObj).data();
                    _selectedID    = data[0];

                    $('#is_employee').val(data[8]);
                    $('#referral_code').val(data[2]);
                    $('#referral_fname').val(data[9]);
                    $('#referral_lname').val(data[10]);
                    $('#referral_org').val(data[5]);

                    showList('show_input');


                });

                $('#tbl_referrals_list tbody').on('click','.delete_info',function(){
                    _selectRowObj = $(this).closest('tr');
                    var data      = dt.row(_selectRowObj).data();
                    _selectedID    = data[0];
                    $('#modal_confirmation').modal('show');
                });

                $('#btn_save').click(function(){
                  
                    var l = Ladda.create(this);
                    l.start();

                    if(_flag=="add"){
                        createReferral().done(function(response){
                            showNotification(response);
                            if(response.stat == 'success'){
                                //dt.row.add(response.row_added).draw();

                                var qrId = "qrcode_" + response.row_added.id;

                                dt.row.add([
                                    response.row_added.id,
                                    '<a href="javascript: void(0);" class="action-icon btn_view_referral" data-referralid="'+response.row_added.encrypted_referral_id+'"> <i class="mdi mdi-eye"></i></a>',
                                    response.row_added.referral_code,
                                    '<div style="text-align:center;">' +
                                        '<div id="'+qrId+'" style="width:150px; height:150px; margin:0 auto;"></div>' +
                                        '<a href="https://app.sghmembership.com/referral/'+response.row_added.referral_code+'" target="_blank" style="display:block; margin-top:8px; font-size:12px;">' +
                                            'https://app.sghmembership.com/referral/'+response.row_added.referral_code +
                                        '</a>' +
                                    '</div>',
                                    response.row_added.referral_fname+' '+response.row_added.referral_lname,
                                    response.row_added.referral_org,
                                    0,
                                    '<a href="javascrip:void(0)" data-referralid="' + response.row_added.encrypted_referral_id + '" class="edit_info me-2">' +
                                        '<i class="mdi mdi-square-edit-outline me-1"></i> ' +
                                    '</a>' +
                                    '<a href="javascrip:void(0)" data-referralid="' + response.row_added.encrypted_referral_id + '" class="delete_info">' +
                                        '<i class="mdi mdi-delete-outline me-1"></i> ' +
                                    '</a>',
                                    response.row_added.is_employee,
                                    response.row_added.referral_fname,
                                    response.row_added.referral_lname
                                ]).draw();

                                // After row is added, generate QR code for that row
                                new QRCode(document.getElementById(qrId), {
                                    text: 'https://app.sghmembership.com/referral/' + response.row_added.referral_code,
                                    width: 150,
                                    height: 150
                                });

                                $('#frm_referral')[0].reset();
                                showList('show_table');
                            }
                        }).always(function(){

                            l.stop();
                            clearInterval();
                            
                        });

                    }else{

                        updateReferral().done(function(response){
                            showNotification(response);
                            if(response.stat == 'success'){
                                //dt.row(_selectRowObj).data(response.row_updated).draw();

                                var qrId = "qrcode_" + response.row_updated.id;

                                dt.row(_selectRowObj).data([
                                    response.row_updated.id,
                                    '<a href="javascript: void(0);" class="action-icon btn_view_referral" data-referralid="'+response.row_updated.encrypted_referral_id+'"> <i class="mdi mdi-eye"></i></a>',
                                    response.row_updated.referral_code,
                                    '<div style="text-align:center;">' +
                                        '<div id="'+qrId+'" style="width:150px; height:150px; margin:0 auto;"></div>' +
                                        '<a href="https://app.sghmembership.com/referral/'+response.row_updated.referral_code+'" target="_blank" style="display:block; margin-top:8px; font-size:12px;">' +
                                            'https://app.sghmembership.com/referral/'+response.row_updated.referral_code +
                                        '</a>' +
                                    '</div>',
                                    response.row_updated.referral_fname+' '+response.row_updated.referral_lname,
                                    response.row_updated.referral_org,
                                    response.row_updated.referred_total_points - response.row_updated.total_redeemed_points,
                                    '<a href="javascrip:void(0)" data-referralid="' + response.row_updated.encrypted_referral_id + '" class="edit_info me-2">' +
                                        '<i class="mdi mdi-square-edit-outline me-1"></i> ' +
                                    '</a>' +
                                    '<a href="javascrip:void(0)" data-referralid="' + response.row_updated.encrypted_referral_id + '" class="delete_info">' +
                                        '<i class="mdi mdi-delete-outline me-1"></i> ' +
                                    '</a>',
                                    response.row_updated.is_employee,
                                    response.row_updated.referral_fname,
                                    response.row_updated.referral_lname
                                ]).draw();

                                // After row is added, generate QR code for that row
                                new QRCode(document.getElementById(qrId), {
                                    text: 'https://app.sghmembership.com/referral/' + response.row_updated.referral_code,
                                    width: 150,
                                    height: 150
                                });
                                
                                $('#frm_referral')[0].reset();
                                showList('show_table');                             
                            }
                        }).always(function(){

                            l.stop();
                            clearInterval();
                            
                        });
                    }

                });

                $('#btn_yes').click(function(){
                    removeReferral().done(function(response){
                        showNotification(response);
                        dt.row(_selectRowObj).remove().draw();
                        $('#modal_confirmation').modal('hide');
                    });
                }); 

                $('#btn_close').click(function(){
                  $('#modal_confirmation').modal('hide');
                });


            })();//bindEventHandlers    

            var createReferral = function(){

                var _data = $('#frm_referral').serializeArray();

                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "referrals-create",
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

            var updateReferral = function(){

                var _data=$('#frm_referral').serializeArray();

                _data.push({name : "referral_id" ,value : _selectedID});

                return $.ajax({
                    "dataType"   : "JSON",
                    "type"       : "PUT",
                    "url"        : "referrals-update",
                    "data"       : _data,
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

            var removeReferral = function(){

                var _data={referral_id : _selectedID};

                return $.ajax({
                    "dataType"  : "JSON",
                    "type"      : "DELETE",
                    "url"       : "referrals-delete",
                    "data"      : _data,
                    "headers": {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    "beforeSend" : function(){

                    }
                });
            };

            var loadDirectory = function(){

                $('#tbl_referrals_list tbody').html('<tr><td colspan="8" align="center"><img src="assets/images/loader/ajax-loader-sm.gif" /></td></tr>');

                var keyword = $('#keyword').val();

                $.getJSON('search-referral',{ keyword:keyword }, function(response){

                    dt.clear().draw();
                    $.each(response.data,function(index,value){

                        // Create a unique QRCode container ID
                        var qrId = "qrcode_" + value.id;

                       //qrcode.makeCode('https://app.sghmembership.com/referral/'+value.referral_code);

                        dt.row.add([
                            value.id,
                            '<a href="javascript: void(0);" class="action-icon btn_view_referral" data-referralid="'+value.encrypted_referral_id+'"> <i class="mdi mdi-eye"></i></a>',
                            value.referral_code,
                            //value.referral_code,
                            '<div style="text-align:center;">' +
                                '<div id="'+qrId+'" style="width:150px; height:150px; margin:0 auto;"></div>' +
                                '<a href="https://app.sghmembership.com/referral/'+value.referral_code+'" target="_blank" style="display:block; margin-top:8px; font-size:12px;">' +
                                    'https://app.sghmembership.com/referral/'+value.referral_code +
                                '</a>' +
                            '</div>',
                            value.referral_fname+' '+value.referral_lname,
                            value.referral_org,
                            value.referred_total_points - value.total_redeemed_points,
                            '<a href="javascrip:void(0)" data-referralid="' + value.encrypted_referral_id + '" class="edit_info me-2">' +
                                '<i class="mdi mdi-square-edit-outline me-1"></i> ' +
                            '</a>' +
                            '<a href="javascrip:void(0)" data-referralid="' + value.encrypted_referral_id + '" class="delete_info">' +
                                '<i class="mdi mdi-delete-outline me-1"></i> ' +
                            '</a>',
                            value.is_employee,
                            value.referral_fname,
                            value.referral_lname
                        ]).draw();

                        // After row is added, generate QR code for that row
                        new QRCode(document.getElementById(qrId), {
                            text: 'https://app.sghmembership.com/referral/' + value.referral_code,
                            width: 150,
                            height: 150
                        });

                    });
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
