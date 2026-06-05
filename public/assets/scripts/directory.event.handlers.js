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

                dt = $('#tbl_directory_list').DataTable({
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


                                },
                            }); 

                dt.column(0).visible(false);

            }();//end loadTableReport



            var bindEventHandlers = (function(){

                //Filter search on print report
                $('#btn_refresh').click(function(){

                    var keyword = $('#keyword').val();

                    if(keyword == '' || keyword == null || keyword == ' '){
                      return false;
                    }

                    l = Ladda.create(this);
                    l.start();

                    loadDirectory();

                    l.stop();
                    clearInterval();
                    
                });


                
                $(document).on('click','.btn_view_membership',function(){

                    let memberPromoID = $(this).data('memberpromoid');

                    window.location.href = 'membership?m='+memberPromoID;

                });


            })();//bindEventHandlers    


            var loadDirectory = function(){

                $('#tbl_directory_list tbody').html('<tr><td colspan="6" align="center"><img src="assets/images/loader/ajax-loader-sm.gif" /></td></tr>');

                var keyword = $('#keyword').val();

                $.getJSON('search-directory',{ keyword:keyword }, function(response){

                    dt.clear().draw();
                    $.each(response.data,function(index,value){

                        dt.row.add([
                            value.id,
                            '<a href="javascript: void(0);" class="action-icon btn_view_membership" data-memberpromoid="'+value.encrypted_member_promo_id+'"> <i class="mdi mdi-eye"></i></a>',
                            value.is_password_changed == true ? value.account_no : '<b>'+value.account_no+'</b>',
                            value.is_password_changed == true ? value.member_fname+' '+value.member_lname : '<b>'+value.member_fname+' '+value.member_lname+'</b>',
                            value.member_promo_code,
                            value.is_expired == true ? '<span class="badge bg-danger">Expired</span>' : '<span class="badge bg-success">Active</span>',
                            value.total_earned_points
                        ]).draw();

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
