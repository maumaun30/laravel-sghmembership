    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var count_open = 0;

            $('#div_list').show();
            $('#div_input').hide();
            
            var loadTable = function(){

                dt = $('#tbl_privilege_types_list').DataTable({
                                "bFilter"         : true,
                                "bPaginate"       : true,
                                "bLengthChange"   : false,
                                "pageLength"      : 20,
                                "dom"             : '<"toolbar">frtip',
                                "oLanguage"       : { "sSearch": "Search: ", "sProcessing": "Please wait..." },
                                "rowCallback"     : function( row, data, index ){

                                    

                                },
                            }); 


                dt.column(4).visible(false);
                dt.column(5).visible(false);
                dt.column(6).visible(false);

                var createAddButton=function(){
                    var _btnNew='<button id="btn_add" type="button" class="btn btn-primary" style="margin-bottom:15px;"><i class="fa fa-plus"></i> Add Type</button>';
                    $("div.toolbar").html(_btnNew);
                }();

            }();//end loadTable

            var loadInitialType = function(){

                $('#tbl_privilege_types_list tbody').html('<tr><td colspan="4" align="center"><img src="assets/images/loader/ajax-loader-sm.gif" /></td></tr>');

                var card   = $('#s_card').val();

                $.getJSON('privilege-types-list',{promo_id:card}, function(response){

                    dt.clear().draw();

                    $.each(response.data,function(index,value){

                        dt.row.add([
                            value.type_of_privilege,
                            value.promo.promo_code,
                            '<img style="width : 50px; height : 50px;" src="'+value.type_of_privilege_image+'">',
                            '<button class="btn btn-info btn-sm" name="edit_info"  style="margin-left:15px;" data-toggle="tooltip" data-placement="top" title="Edit"><i class="uil uil-edit"></i> </button> <button class="btn btn-danger btn-sm" name="remove_info" style="margin-right:0px;" data-toggle="tooltip" data-placement="top" title="Move to trash"><i class="uil uil-trash-alt"></i> </button>',
                            value.id,
                            value.promo_id,
                            value.type_of_privilege_image,
                        ]).draw();

                    });

                }); 

            }();//end loadInitialType


            var bindEventHandlers = (function(){

                $('#btn_refresh').click(function(){
                    refreshType();
                });

                $('#btn_add').click(function(){
                    _flag = "add";
                    $('#frm_privilegetype')[0].reset();

                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');
                    $('img[name="type_of_privilege_image"]').attr('src','assets/images/default/default-img.jpg');

                    showList('show_input');
                });

                $('#btn_cancel').click(function(){
                    showList('show_table');
                });


                $('#btn_browse_photo').click(function(event){
                      event.preventDefault();
                      $('input[name="file_upload_photo[]"]').click();
                });


                $('input[name="file_upload_photo[]"]').change(function(event){
                    var _files=event.target.files;

                    $('#div_img_loader').show();

                    var data=new FormData();
                    $.each(_files, function(key, value){
                        data.append("file_upload_photo[]", value); 
                    });


                    $.ajax({
                        url : "membership-cards-upload",
                        type : "POST",
                        data : data,
                        cache : false,
                        dataType : 'json',
                        processData : false,
                        contentType : false,
                        headers   : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        success : function(response){

                            if(response.stat == "success"){
                                $('img[name="type_of_privilege_image"]').attr('src',response.path);
                            }else{
                                showNotification(response);
                            }
                            

                        }
                    });

                });

                $('#tbl_privilege_types_list tbody').on('click','button[name="edit_info"]',function(){
                    _flag = "edit";
                     _selectRowObj = $(this).closest('tr');
                    var data       = dt.row(_selectRowObj).data();
                    _selectedID    = data[4];

                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');

                    $('#promo_id').val(data[5]);
                    $('#type_of_privilege').val(data[0]);
                    $('img[name="type_of_privilege_image"]').attr('src',data[6]);

                    showList('show_input');


                });

                $('#tbl_privilege_types_list tbody').on('click','button[name="remove_info"]',function(){
                    _selectRowObj = $(this).closest('tr');
                    var data      = dt.row(_selectRowObj).data();
                    _selectedID   = data[4];
                    $('#modal_confirmation').modal('show');
                });


                $('#btn_save').click(function(){

                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');
                  
                    var l = Ladda.create(this);
                    l.start();

                    if(_flag=="add"){
                        createType().done(function(response){
                            showNotification(response);
                            if(response.stat == 'success'){
                                dt.row.add([
                                    response.row_added.type_of_privilege,
                                    response.row_added.promo.promo_code,
                                    '<img style="width : 50px; height : 50px;" src="'+response.row_added.type_of_privilege_image+'">',
                                    '<button class="btn btn-info btn-sm" name="edit_info"  style="margin-left:15px;" data-toggle="tooltip" data-placement="top" title="Edit"><i class="uil uil-edit"></i> </button> <button class="btn btn-danger btn-sm" name="remove_info" style="margin-right:0px;" data-toggle="tooltip" data-placement="top" title="Move to trash"><i class="uil uil-trash-alt"></i> </button>',
                                    response.row_added.id,
                                    response.row_added.promo_id,
                                    response.row_added.type_of_privilege_image,
                                ]).draw();

                                $('#frm_privilegetype')[0].reset();
                                showList('show_table');
                            }
                        }).always(function(){

                            l.stop();
                            clearInterval();
                            
                        });

                    }else{

                        updateType().done(function(response){
                            showNotification(response);
                            if(response.stat == 'success'){

                                dt.row(_selectRowObj).data([
                                    response.row_updated.type_of_privilege,
                                    response.row_updated.promo.promo_code,
                                    '<img style="width : 50px; height : 50px;" src="'+response.row_updated.type_of_privilege_image+'">',
                                    '<button class="btn btn-info btn-sm" name="edit_info"  style="margin-left:15px;" data-toggle="tooltip" data-placement="top" title="Edit"><i class="uil uil-edit"></i> </button> <button class="btn btn-danger btn-sm" name="remove_info" style="margin-right:0px;" data-toggle="tooltip" data-placement="top" title="Move to trash"><i class="uil uil-trash-alt"></i> </button>',
                                    response.row_updated.id,
                                    response.row_updated.promo_id,
                                    response.row_updated.type_of_privilege_image,
                                ]).draw();

                                $('#frm_privilegetype')[0].reset();
                                showList('show_table');                             
                            }
                        }).always(function(){

                            l.stop();
                            clearInterval();
                            
                        });
                    }
                  
                });

                $('#btn_yes').click(function(){
                    removeType().done(function(response){
                        showNotification(response);
                        dt.row(_selectRowObj).remove().draw();
                        $('#modal_confirmation').modal('hide');
                    });
                }); 

                $('#btn_close').click(function(){
                  $('#modal_confirmation').modal('hide');
                });
                
            })();//bindEventHandlers    


            var createType = function(){

                var _data = $('#frm_privilegetype').serializeArray();
                _data.push({name : "type_of_privilege_image" ,value : $('img[name="type_of_privilege_image"]').attr('src')});

                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "privilege-types-create",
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

            var updateType = function(){

                var _data=$('#frm_privilegetype').serializeArray();
                _data.push({name : "type_of_privilege_image" ,value : $('img[name="type_of_privilege_image"]').attr('src')});

                _data.push({name : "type_id" ,value : _selectedID});

                return $.ajax({
                    "dataType"   : "JSON",
                    "type"       : "PUT",
                    "url"        : "privilege-types-update",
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

            var removeType = function(){

                var _data={type_id : _selectedID};

                return $.ajax({
                    "dataType"  : "JSON",
                    "type"      : "DELETE",
                    "url"       : "privilege-types-delete",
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

            var refreshType = function(){

                $('#tbl_privilege_types_list tbody').html('<tr><td colspan="4" align="center"><img src="assets/images/loader/ajax-loader-sm.gif" /></td></tr>');

                var card   = $('#s_card').val();

                $.getJSON('privilege-types-list',{promo_id:card}, function(response){

                    dt.clear().draw();

                    $.each(response.data,function(index,value){

                        dt.row.add([
                            value.type_of_privilege,
                            value.promo.promo_code,
                            '<img style="width : 50px; height : 50px;" src="'+value.type_of_privilege_image+'">',
                            '<button class="btn btn-info btn-sm" name="edit_info"  style="margin-left:15px;" data-toggle="tooltip" data-placement="top" title="Edit"><i class="uil uil-edit"></i> </button> <button class="btn btn-danger btn-sm" name="remove_info" style="margin-right:0px;" data-toggle="tooltip" data-placement="top" title="Move to trash"><i class="uil uil-trash-alt"></i> </button>',
                            value.id,
                            value.promo_id,
                            value.type_of_privilege_image,
                        ]).draw();

                    });

                }); 

            };



    });//document