    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var count_open = 0;

            $('#div_list').show();
            $('#div_input').hide();
            
            var loadTable = function(){

                dt = $('#tbl_reward_list').DataTable({
                    "dom"           : '<"toolbar">frtip',
                    "bLengthChange" : false,
                    "ajax"          : "rewards-list",
                    "columns"       : [
                        
                        {
                            "target"         : [0],

                            render : function (data, type, full, meta){
                                var type = full.is_employee == 1 ? 'Employee' : 'External';
                                return type;   
                            }
                        },
                        { targets:[1], data: "total_points"},
                        { targets:[2], data: "reward"},
                        {
                        targets:[3],
                        render : function(data, type, full, meta){

                            var btnedit   ='<button class="btn btn-info btn-sm" name="edit_info"  style="margireward_idn-left:-15px;" data-toggle="tooltip" data-placement="top" title="Edit"><i class="uil uil-edit"></i> </button>';
                            var btndelete ='<button class="btn btn-danger btn-sm" name="remove_info" style="margin-right:0px;" data-toggle="tooltip" data-placement="top" title="Move to trash"><i class="uil uil-trash-alt"></i> </button>';

                            return '<center>'+btnedit+'&nbsp;'+btndelete+'</center>';
                        }
                        }
                    ]

                });

                var createAddButton=function(){
                    var _btnNew='<button id="btn_add" data-toggle="modal" data-target="" type="button" class="btn btn-primary" style="margin-bottom:15px;"><i class="fa fa-plus"></i> Add Reward</button>';
                    $("div.toolbar").html(_btnNew);
                }();

            }();//end loadTable


            var bindEventHandlers = (function(){

                $('#btn_add').click(function(){
                    _flag = "add";
                    $('#frm_reward')[0].reset();
                    showList('show_input');
                });

                $('#btn_cancel').click(function(){
                    showList('show_table');
                });


                $('#tbl_reward_list tbody').on('click','button[name="edit_info"]',function(){
                    _flag = "edit";
                     _selectRowObj = $(this).closest('tr');
                    var data       = dt.row(_selectRowObj).data();
                    _selectedID    = data.id;

                    $('input,textarea,select').each(function(){
                        var _elem=$(this);
                        $.each(data,function(name,value){
                            if(_elem.attr('name')==name){
                                _elem.val(value);
                            }
                        });
                    });

                    showList('show_input');


                });

                $('#tbl_reward_list tbody').on('click','button[name="remove_info"]',function(){
                    _selectRowObj = $(this).closest('tr');
                    var data      = dt.row(_selectRowObj).data();
                    _selectedID   = data.id;
                    $('#modal_confirmation').modal('show');
                });


                $('#btn_save').click(function(){
                  
                    var l = Ladda.create(this);
                    l.start();

                    if(_flag=="add"){
                        createReward().done(function(response){
                            showNotification(response);
                            if(response.stat == 'success'){
                                dt.row.add(response.row_added).draw();
                                $('#frm_reward')[0].reset();
                                showList('show_table');
                            }
                        }).always(function(){

                            l.stop();
                            clearInterval();
                            
                        });

                    }else{

                        updateReward().done(function(response){
                            showNotification(response);
                            if(response.stat == 'success'){
                                dt.row(_selectRowObj).data(response.row_updated).draw();
                                $('#frm_reward')[0].reset();
                                showList('show_table');                             
                            }
                        }).always(function(){

                            l.stop();
                            clearInterval();
                            
                        });
                    }
                      
                });

                $('#btn_yes').click(function(){
                    removeReward().done(function(response){
                        showNotification(response);
                        dt.row(_selectRowObj).remove().draw();
                        $('#modal_confirmation').modal('hide');
                    });
                }); 

                $('#btn_close').click(function(){
                  $('#modal_confirmation').modal('hide');
                });
                
            })();//bindEventHandlers    


            var createReward = function(){

                var _data = $('#frm_reward').serializeArray();

                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "rewards-create",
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

            var updateReward = function(){

                var _data=$('#frm_reward').serializeArray();

                _data.push({name : "reward_id" ,value : _selectedID});

                return $.ajax({
                    "dataType"   : "JSON",
                    "type"       : "PUT",
                    "url"        : "rewards-update",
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

            var removeReward = function(){

                var _data={reward_id : _selectedID};

                return $.ajax({
                    "dataType"  : "JSON",
                    "type"      : "DELETE",
                    "url"       : "rewards-delete",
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