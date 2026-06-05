    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _selectedID;    
            var _selectRowObj;
            var count_open = 0;

            $('#div_list').show();
            $('#div_input').hide();
            
            var loadTable = function(){

                dt = $('#tbl_logs_list').DataTable({
                    "dom"           : '<"toolbar">frtip',
                    "bLengthChange" : false,
                    "ajax"          : "system-logs-list",
                    "pageLength"    : 100,
                    "order": [[ 0, 'desc' ]], //datatables default sort (asc/desc) not working
                    "columns"       : [


                        {
                          "targets": [0],
                          "data": "id",
                          "visible" : false,
                          "searchable": false 

                        },
                        {
                            "target"         : [1],

                            render : function (data, type, full, meta){

                                var fullname = full.user_fname+' '+full.user_lname;
                                return fullname;   
                            }
                        },
                        { targets:[2], data: "date_created"},
                        { targets:[3], data: "logs"},
                        { targets:[4], data: "content_logs"},
                        
                    ]

                });

                var createAddButton=function(){
                    var _btnNew='<button id="btn_add" data-toggle="modal" data-target="" type="button" class="btn btn-primary" style="margin-bottom:15px;"><i class="fa fa-plus"></i> Add New Department</button>';
                    //$("div.toolbar").html(_btnNew);
                }();

            }();//end loadTable


            var bindEventHandlers = (function(){


                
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



    });//document