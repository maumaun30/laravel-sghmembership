    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var count_open = 0;

            $('#div_list').show();
            $('#div_input').hide();
            $('.update_user').hide();
            
            var loadTable = function(){

                dt = $('#tbl_user_list').DataTable({
                    "dom"           : '<"toolbar">frtip',
                    "bLengthChange" : false,
                    "ajax"          : "users-list",
                    "columns"       : [

                        {
                            "target"         : [0],

                            render : function (data, type, full, meta){
                                var fullname = full.user_fname+' '+full.user_lname;
                                return fullname;   
                            }
                        },
                        { targets:[1], data: "role_name"},
                        { targets:[2], data: "department_name"},
                        { targets:[3], data: "position_name"},
                        { targets:[4], data: "user_email"},
                        { targets:[5], data: "user_name"},
                        {
                            "target"         : [6],

                            render : function (data, type, full, meta){


                                let img = '<img style="width : 50px; height : 50px;" src="'+full.user_photo+'">';
                              
                                return img 
                            }
                        },  
                        {
                        targets:[7],
                        render : function(data, type, full, meta){

                            var btnedit   ='<button class="btn btn-info btn-sm" name="edit_info"  style="margin-left:-15px;" data-toggle="tooltip" data-placement="top" title="Edit"><i class="uil uil-edit"></i> </button>';
                            var btndelete ='<button class="btn btn-danger btn-sm" name="remove_info" style="margin-right:0px;" data-toggle="tooltip" data-placement="top" title="Move to trash"><i class="uil uil-trash-alt"></i> </button>';

                            return '<center>'+btnedit+'&nbsp;'+btndelete+'</center>';
                        }
                        }
                    ]

                });

                var createAddButton=function(){
                    var _btnNew='<button id="btn_add" data-toggle="modal" data-target="" type="button" class="btn btn-primary" style="margin-bottom:15px;"><i class="fa fa-plus"></i> Add User</button>';
                    $("div.toolbar").html(_btnNew);
                }();

            }();//end loadTable


            var bindEventHandlers = (function(){

                $('#btn_add').click(function(){
                    _flag = "add";
                    $('#frm_user')[0].reset();
                    $('img[name="user_photo"]').attr('src','assets/images/default/default-user.png');
                    showList('show_input');
                    $('.update_user').hide();
                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');
                });

                $('#btn_cancel').click(function(){
                    showList('show_table');
                    $('.update_user').hide();
                });


                $('#tbl_user_list tbody').on('click','button[name="edit_info"]',function(){
                    _flag = "edit";
                     _selectRowObj = $(this).closest('tr');
                    var data       = dt.row(_selectRowObj).data();
                    _selectedID    = data.id;

                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');

                    $('input,select').each(function(){
                        var _elem=$(this);
                        $.each(data,function(name,value){
                            if(_elem.attr('name')==name){
                                _elem.val(value);
                            }
                        });
                    });

                    //$('select[name="roles"]').val(data.id);

                    $('img[name="user_photo"]').attr('src',data.user_photo);
                    //alert(data.role_id)
                    
                    $('#roles').val(data.role_id);

                    showList('show_input');

                    getPositions().done(function(res){

                        html = '';  
                        sel='';

                        $.each(res.positions, function(key, val) {

                            sel = data.position_id == val.id ? 'selected' : '';

                            html += '<option '+sel+' value="'+val.id+'">'+val.position_name+'</option>';
                            $('#position_id').html('<option value="">- Select Position -</option>'+html);

                        });
                        return false;

                    });

                    getUserRole().done(function(resrole){

                        //$('select[name="roles"]').val(resrole.userRoleId);
                        return false;
                    });

                    $('.update_user').show();
                    $('#c_password').val('');
                    $('#password').val('');

                });

                $('#tbl_user_list tbody').on('click','button[name="remove_info"]',function(){
                    _selectRowObj = $(this).closest('tr');
                    var data      = dt.row(_selectRowObj).data();
                    _selectedID   = data.id;
                    $('#modal_confirmation').modal('show');
                });


                $('#btn_save').click(function(){
                  
                    //if($("#frm_user").validationEngine('validate',{scroll: false})){

                        var l = Ladda.create(this);
                        l.start();

                        if(_flag=="add"){
                            createUser().done(function(response){
                                showNotification(response);
                                if(response.stat == 'success'){
                                    dt.row.add(response.row_added).draw();
                                    $('#frm_user')[0].reset();
                                    $('img[name="user_photo"]').attr('src','assets/images/default/default-user.png');
                                    showList('show_table');

                                    $('.form-control').removeClass('is-invalid');
                                    $('.invalid-feedback').text('');
                                }
                            }).always(function(){

                                l.stop();
                                clearInterval();
                                
                            });

                        }else{

                            updateUser().done(function(response){
                                showNotification(response);
                                if(response.stat == 'success'){
                                    dt.row(_selectRowObj).data(response.row_updated).draw();
                                    $('#frm_user')[0].reset();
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
                    removeUser().done(function(response){
                        showNotification(response);
                        dt.row(_selectRowObj).remove().draw();
                        $('#modal_confirmation').modal('hide');
                    });
                }); 

                $('#btn_close').click(function(){
                  $('#modal_confirmation').modal('hide');
                });
                
                $('select[name="department_id"]').change(function(){

                  var dept = $('select[name="department_id"]').val();

                  if(dept == ""){

                      $('#position_id').html('<option value="">- Select Position -</option>');
                      return false;
                  }

                  getPositions().done(function(res){

                      if((res.positions == '') || (res.positions == null)){
                        $('#position_id').html('<option value="">- Select Position -</option>');
                        return false;
                      }

                      html = '';  

                      $.each(res.positions, function(key, val) {

                          html += '<option value="'+val.id+'">'+val.position_name+'</option>';
                          $('#position_id').html('<option value="">- Select Position -</option>'+html);

                      });
                      return false;

                  });

                });


                $('#btn_browse_photo').click(function(event){
                      event.preventDefault();
                      $('input[name="file_upload_photo[]"]').click();
                });


                $('input[name="file_upload_photo[]"]').change(function(event){
                    var _files=event.target.files;

                    $('#div_img_loader_user').show();

                    var data=new FormData();
                    $.each(_files,function(key,value){
                        data.append(key,value);
                    });


                    $.ajax({
                        url : "users-upload",
                        type : "POST",
                        data : data,
                        cache : false,
                        dataType : 'json',
                        processData : false,
                        contentType : false,
                        headers   : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        success : function(response){

                            if(response.stat == "success"){
                                $('img[name="user_photo"]').attr('src',response.path);
                            }else{
                                showNotification(response);
                            }
                            

                        }
                    });

                });
            })();//bindEventHandlers    


            var createUser = function(){

                var _data = $('#frm_user').serializeArray();
                _data.push({name : "user_photo" ,value : $('img[name="user_photo"]').attr('src')});

                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "users-create",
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

            var updateUser = function(){

                var _data=$('#frm_user').serializeArray();
                _data.push({name : "user_photo" ,value : $('img[name="user_photo"]').attr('src')});
                _data.push({name : "user_id" ,value : _selectedID});

                return $.ajax({
                    "dataType"   : "JSON",
                    "type"       : "POST",
                    "url"        : "users-update",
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

            var removeUser = function(){

                var _data={user_id : _selectedID};

                return $.ajax({
                    "dataType"  : "JSON",
                    "type"      : "POST",
                    "url"       : "users-delete",
                    "data"      : _data,
                    "headers": {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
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

            var getPositions = function(){

                var _data = {department_id : $('select[name="department_id"]').val()}; 

                return $.ajax({
                    "dataType" : "json",
                    "type"     : "GET",
                    "url"      : "positions-get",
                    "data"     : _data,
                        success:function(response){

                    }
                });   

            };

            var getUserRole = function(){

                var _data={user_id : _selectedID};

                return $.ajax({
                    "dataType" : "json",
                    "type"     : "GET",
                    "url"      : "users-get",
                    "data"     : _data,
                        success:function(response){

                    }
                });   

            };

    });//document