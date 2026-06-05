    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var count_open = 0;

            $('#div_list').show();
            $('#div_input').hide();
            
            var loadTable = function(){

                dt = $('#tbl_role_list').DataTable({
                    "dom"           : '<"toolbar">frtip',
                    "bLengthChange" : false,
                    "ajax"          : "roles-list",
                    "columns"       : [

                      {
                      "targets": [0],
                      "class":          "details-controlx",
                      "orderable":      false,
                      "data":           null,
                      "defaultContent": ""  

                      },
                      { targets:[1], data: "name"},
                      { targets:[2], data: "organization"},
                      {
                            "target"         : [3],

                            render : function (data, type, full, meta){


                                let stat = full.is_received_notif == true ? 'Yes' : 'No';


                              
                                return stat 
                            }
                        },
                        {
                            "target"         : [4],

                            render : function (data, type, full, meta){


                                let img = '<img style="width : 50px; height : 50px;" src="'+full.role_photo+'">';
                              
                                return img 
                            }
                        },
                        {
                        targets:[5],
                        render : function(data, type, full, meta){

                            var btnedit   ='<button class="btn btn-info btn-sm" name="edit_info"  style="margin-left:-15px;" data-toggle="tooltip" data-placement="top" title="Edit"><i class="uil uil-edit"></i> </button>';
                            var btndelete ='<button class="btn btn-danger btn-sm" name="remove_info" style="margin-right:0px;" data-toggle="tooltip" data-placement="top" title="Move to trash"><i class="uil uil-trash-alt"></i> </button>';
                            
                            if(full.id == '1'){
                                return '';
                            }else{
                               return '<center>'+btnedit+'&nbsp;'+btndelete+'</center>'; 
                            }
                            
                        }
                        }
                    ]

                });

                var createAddButton=function(){
                    var _btnNew='<button id="btn_add" data-toggle="modal" data-target="" type="button" class="btn btn-primary" style="margin-bottom:15px;"><i class="fa fa-plus"></i> Add Role</button>';
                    $("div.toolbar").html(_btnNew);
                }();

            }();//end loadTable


            var bindEventHandlers = (function(){

                $('#btn_cancel').click(function(){
                    showList('show_table');
                });


                var detailRows = [];

                $('#tbl_role_list tbody').on( 'click', 'tr td.details-controlx', function () {
                    tr = $(this).closest('tr');
                    row = dt.row( tr );
                    idx = $.inArray( tr.attr('id'), detailRows );

                    if ( row.child.isShown() ) {
                        tr.removeClass( 'detailsx' );
                        row.child.hide();

                        // Remove from the 'open' array
                        detailRows.splice( idx, 1 );

                        count_open=0;

                    }else{

                        if(count_open >= 1){
                          showNotification({title:"Error!",stat:"error",msg:"Please close the previous file."});
                          return false;
                        }

                        var d=row.data();

                          tr.addClass( 'detailsx' );

                          var _data = {role_id : d.id};

                          $.ajax({
                              "dataType":"html",
                              "type":"GET",
                              "url":"roles-permissions",
                              "data"      : _data,
                              "beforeSend" : function(){
                                  row.child( '<center><br /><img src="assets/images/loader/ajax-loader-lg.gif" /><br /><br /></center>' ).show();

                                  count_open=1;

                                  tr.removeClass('detailsx');
                              }

                          }).done(function(response){
                              //row.child( response ).show();

                              if ( dt.row( '.detailsx' ).length ) {
                                $('.details-controlx', dt.row( '.detailsx' ).node()).click();
                                //idx = 0;
                                count_open=1;
                                
                              }
                              //row.child( format(row.data()) ).show();
                              row.child( response ).show();
                              tr.addClass('detailsx');

                              reInitializeSpecificButton(d.id);

                              if ( idx === -1 ) {
                                  detailRows.push( tr.attr('id') );
                              }

                          });

                    }
                });

                $('#btn_add').click(function(){
                    _flag = "add";
                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');
                    $('#frm_role')[0].reset();
                    showList('show_input');
                    $('#btn_save').text('Add Role');
                });


                $('#tbl_role_list tbody').on('click','button[name="edit_info"]',function(){
                    _flag = "edit";
                     _selectRowObj = $(this).closest('tr');
                    var data       = dt.row(_selectRowObj).data();
                    _selectedID    = data.id;

                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');

                    $('input,textarea,select').each(function(){
                        var _elem=$(this);
                        $.each(data,function(name,value){
                            if(_elem.attr('name')==name){
                                _elem.val(value);
                            }
                        });
                    });
                  
                    showList('show_input');
                    $('#btn_save').text('Update Role');
                });

                $('#tbl_role_list tbody').on('click','button[name="remove_info"]',function(){
                    _selectRowObj = $(this).closest('tr');
                    var data      = dt.row(_selectRowObj).data();
                    _selectedID   = data.id;
                    $('#modal_confirmation').modal('show');
                });


                $('#btn_save').click(function(){
                  
                    //if($("#frm_role").validationEngine('validate',{scroll: false})){

                        // Reset previous errors
                        $('.form-control').removeClass('is-invalid');
                        $('.invalid-feedback').text('');

                        var l = Ladda.create(this);
                        l.start();

                        if(_flag=="add"){
                            createRole().done(function(response){
                                showNotification(response);
                                if(response.stat == 'success'){
                                    dt.row.add(response.row_added).draw();
                                    $('#frm_role')[0].reset();
                                    showList('show_table');

                                    $('.form-control').removeClass('is-invalid');
                                    $('.invalid-feedback').text('');
                                }
                            }).always(function(){

                                l.stop();
                                clearInterval();
                                
                            });

                        }else{

                            updateRole().done(function(response){
                                showNotification(response);
                                if(response.stat == 'success'){
                                    dt.row(_selectRowObj).data(response.row_updated).draw();
                                    $('#frm_role')[0].reset();
                                    showList('show_table');  

                                    $('.form-control').removeClass('is-invalid');
                                    $('.invalid-feedback').text('');                          
                                }
                            }).always(function(){

                                l.stop();
                                clearInterval();
                                
                            });
                        }
                      
                    //}       
                  
                });

                $('#btn_yes').click(function(){
                    removeRole().done(function(response){
                        showNotification(response);
                        dt.row(_selectRowObj).remove().draw();
                        $('#modal_confirmation').modal('hide');
                    });
                }); 


                $('#btn_close').click(function(){
                  $('#modal_confirmation').modal('hide');
                });
                

            })();//bindEventHandlers    

              var reInitializeSpecificButton=function(id){
                  var parentDiv=$('#permissions_'+id);
                  parentDiv.on('click','button#btn_permissions_'+id,function(){

                      var l = Ladda.create(this);
                      l.start();            
                      //var btn=this;
                      var _data=parentDiv.find('form').serializeArray();

                      $.ajax({
                          "dataType":"json",
                          "type":"POST",
                          "url":"roles-store",
                          "data":_data,
                          "headers"    : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                          //"headers" : $('input[name="csrftoken"]').val(),
                      }).done(function(response){
                          showNotification(response);
                      }).always(function(){
                          l.stop();
                          clearInterval();
                      });


                  });
              };

            var createRole = function(){

                var _data = $('#frm_role').serializeArray();
                _data.push({name : "role_photo" ,value : $('img[name="role_photo"]').attr('src')});

                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "roles-create",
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

            var updateRole = function(){

                var _data=$('#frm_role').serializeArray();
                _data.push({name : "role_photo" ,value : $('img[name="role_photo"]').attr('src')});

                _data.push({name : "role_id" ,value : _selectedID});

                return $.ajax({
                    "dataType"   : "JSON",
                    "type"       : "POST",
                    "url"        : "roles-update",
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

            var removeRole = function(){

                var _data={role_id : _selectedID};

                return $.ajax({
                    "dataType"  : "JSON",
                    "type"      : "POST",
                    "url"       : "roles-delete",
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