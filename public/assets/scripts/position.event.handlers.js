    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var count_open = 0;

                $('#div_list').show();
                $('#div_input').hide();
            
            var loadTable = function(){

                dt = $('#tbl_position_list').DataTable({
                    "dom"           : '<"toolbar">frtip',
                    "bLengthChange" : false,
                    "ajax"          : "positions-list",
                    "columns"       : [

                        { targets:[0], data: "department_name"},
                        { targets:[1], data: "position_name"},
                        {
                        targets:[2],
                        render : function(data, type, full, meta){

                            var btnedit   ='<button class="btn btn-info btn-sm" name="edit_info"  style="margin-left:-15px;" data-toggle="tooltip" data-placement="top" title="Edit"><i class="uil uil-edit"></i> </button>';
                            var btndelete ='<button class="btn btn-danger btn-sm" name="remove_info" style="margin-right:0px;" data-toggle="tooltip" data-placement="top" title="Move to trash"><i class="uil uil-trash-alt"></i> </button>';

                            return '<center>'+btnedit+'&nbsp;'+btndelete+'</center>';
                        }
                        }
                    ]

                });

                var createAddButton=function(){
                    var _btnNew='<button id="btn_add" data-toggle="modal" data-target="" type="button" class="btn btn-primary" style="margin-bottom:15px;"><i class="fa fa-plus"></i> Add New Position</button>';
                    $("div.toolbar").html(_btnNew);
                }();

            }();//end loadTable


                 var bindEventHandlers = (function(){

                $('#btn_add').click(function(){
                    _flag = "add";
                    $('#frm_position')[0].reset();
                    showList('show_input');
                });

                $('#btn_cancel').click(function(){
                    showList('show_table');
                });


                $('#tbl_position_list tbody').on('click','button[name="edit_info"]',function(){
                    _flag = "edit";
                     _selectRowObj = $(this).closest('tr');
                    var data       = dt.row(_selectRowObj).data();
                    _selectedID    = data.id;

                    $('input,select').each(function(){
                        var _elem=$(this);
                        $.each(data,function(name,value){
                            if(_elem.attr('name')==name){
                                _elem.val(value);
                            }
                        });
                    });

                    showList('show_input');


                });

                $('#tbl_position_list tbody').on('click','button[name="remove_info"]',function(){
                    _selectRowObj = $(this).closest('tr');
                    var data      = dt.row(_selectRowObj).data();
                    _selectedID   = data.id;
                    $('#modal_confirmation').modal('show');
                });


                $('#btn_save').click(function(){
                  
                    if($("#frm_position").validationEngine('validate',{scroll: false})){

                        var l = Ladda.create(this);
                        l.start();

                        if(_flag=="add"){
                            createPosition().done(function(response){
                                showNotification(response);
                                if(response.stat == 'success'){
                                    dt.row.add(response.row_added[0]).draw();
                                    $('#frm_position')[0].reset();
                                    showList('show_table');
                                }
                            }).always(function(){

                                l.stop();
                                clearInterval();
                                
                            });

                        }else{

                            updatePosition().done(function(response){
                                showNotification(response);
                                if(response.stat == 'success'){
                                    dt.row(_selectRowObj).data(response.row_updated[0]).draw();
                                    $('#frm_position')[0].reset();
                                    showList('show_table');                             
                                }
                            }).always(function(){

                                l.stop();
                                clearInterval();
                                
                            });
                        }
                      
                    }       
                  
                });

                $('#btn_yes').click(function(){
                    removePosition().done(function(response){
                        showNotification(response);
                        dt.row(_selectRowObj).remove().draw();
                        $('#modal_confirmation').modal('hide');
                    });
                }); 

                $('#btn_close').click(function(){
                  $('#modal_confirmation').modal('hide');
                });
                
            })();//bindEventHandlers    


            var createPosition = function(){

                var _data = $('#frm_position').serializeArray();

                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "positions-create",
                    "data"      : _data,
                    "headers"    : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    "beforeSend" : function(){

                  }               

                });
            };

            var updatePosition = function(){

                var _data=$('#frm_position').serializeArray();

                _data.push({name : "position_id" ,value : _selectedID});

                return $.ajax({
                    "dataType"   : "JSON",
                    "type"       : "POST",
                    "url"        : "positions-update",
                    "data"       : _data,
                    "headers"    : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    "beforeSend" : function(){

                    }

                });
            };

            var removePosition = function(){

                var _data={position_id : _selectedID};

                return $.ajax({
                    "dataType"  : "JSON",
                    "type"      : "POST",
                    "url"       : "positions-delete",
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