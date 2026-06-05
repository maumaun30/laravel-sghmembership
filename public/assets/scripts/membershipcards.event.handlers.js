    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _toggle;
            var _selectedID;  
            var _privilegeID;  
            var _selectRowObj;
            var count_open = 0;

            $('#div_list').show();
            $('#div_input').hide();
            $('#div_card_desc').hide();
            $('#div_privilege').hide();
            $('#div_input_photo').hide();

            $('#div_usage').hide();
            $('.summernote').summernote({ height: 200 });
            $('.summernote').summernote('color', '#27173e');

            $('#access_id').val(null).trigger('change');

            $('.select2').select2({
            //  selectOnClose: true,
              /*theme: "classic"*/
            });
            
            var loadCards = function(){

                $('#div_cards').html('');

                $.ajax({
                    "dataType" : "html",
                    "type"       : "GET",
                    "url"        : "membership-cards-list",
                    "beforeSend" : function(){ 
                    },
                    "success"    : function(htmlresponse){

                        $('#div_cards').html(htmlresponse);

                    }
                });


            }();//end loadTable


             var bindEventHandlers = (function(){


                $(document).on('click','#btn_add',function(){
                    _flag = "add";
                    $('#frm_promo')[0].reset();
                    $('img[name="promo_image"]').attr('src','assets/images/default/default-img.jpg');
                    showList('show_input');
                    $('.hide-input').hide();
                });

                $('#btn_cancel').click(function(){
                    showList('show_table');
                });

                $(document).on('click','.edit_info',function(){

                     _flag = "edit";
                    _selectedID    = $(this).data('id');


                    var _data = {promo_id : _selectedID};

                    $.ajax({
                        "dataType" : "JSON",
                        "type"       : "GET",
                        "url"        : "membership-cards-edit",
                        "data"   : _data,
                        "beforeSend" : function(){ 
                        },
                        "success"    : function(json){

                            //console.log(json)

                            $('#promo_code').val(json.data.promo_code);
                            $('#promo_amount').val(json.data.promo_amount);
                            $('#duration_id').val(json.data.duration_id);
                            $('#is_status').val(json.data.is_status);
                            $('img[name="promo_image"]').attr('src',json.data.promo_image);


                            $.each(json.data.cardpoints, function(key, val) {
                                $(".row_card_points").each(function() {
                                    let $row = $(this);

                                    let description = $row.find(".s_description").val();
                                    
                                    if (val.description === description) {
                                        $row.find(".s_id").val(val.id);
                                        $row.find(".s_card_points").val(val.points);
                                        $row.find(".s_card_amount").val(val.amount);
                                    }
                                });
                            });

                        }
                    });

                    showList('show_input');
                    $('.hide-input').show();

                });


                $(document).on('click','.remove_info',function(){

                    _selectedID   = $(this).data('id');

                    $('#modal_confirmation').modal('show');
                });


                $(document).on('click','.view_info',function(){

                    _selectedID   = $(this).data('id');

                    var _data = {promo_id : _selectedID};

                    $.ajax({
                        "dataType" : "html",
                        "type"       : "GET",
                        "url"        : "membership-cards-get-desc",
                        "data" : _data,
                        "beforeSend" : function(){ 
                        },
                        "success"    : function(htmlresponse){

                            $('#div_card_desc').html(htmlresponse);

                        }
                    });

                    showList('show_desc');

                    
                });

                $(document).on('click','#btn_back',function(){
                    showList('show_table');
                });


                $('#btn_save').click(function(){
                  
                    //if($("#frm_promo").validationEngine('validate',{scroll: false})){

                        var l = Ladda.create(this);
                        l.start();

                        if(_flag=="add"){
                            createPromo().done(function(response){
                                showNotification(response);
                                if(response.stat == 'success'){
                                    
                                    refreshCards();

                                    $('#frm_promo')[0].reset();
                                    showList('show_table');
                                }
                            }).always(function(){

                                l.stop();
                                clearInterval();
                                
                            });

                        }else{

                            updatePromo().done(function(response){
                                showNotification(response);
                                if(response.stat == 'success'){
                                    
                                    refreshCards();

                                    $('#frm_promo')[0].reset();
                                    showList('show_table');                             
                                }
                            }).always(function(){

                                l.stop();
                                clearInterval();
                                
                            });
                        }
                      
                    //}       
                  
                });

                $('#btn_yes').click(function(){
                    removePromo().done(function(response){
                        showNotification(response);

                        refreshCards();

                        $('#modal_confirmation').modal('hide');
                    });
                }); 
                
                $('#btn_close').click(function(){
                  $('#modal_confirmation').modal('hide');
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
                                $('img[name="promo_image"]').attr('src',response.path);
                            }else{
                                showNotification(response);
                            }
                            

                        }
                    });

                });



                $(document).on('change','#is_once_used',function(){

                    if($(this).val() == '3'){
                        $('#div_usage').show();
                    }else{
                        $('#div_usage').hide();
                    }
                    
                });

                $(document).on('change','#promo_id',function(){

                    var promo = $('select[name="promo_id"]').val();

                    if(promo == ""){

                      $('#top_id').html('<option value="">- Select Type -</option>');
                      return false;
                    }

                    getTypes().done(function(res){

                          if((res.data == '') || (res.data == null)){
                            $('#top_id').html('<option value="">- Select Type -</option>');
                            return false;
                          }

                          html = '';  

                          $.each(res.data, function(key, val) {

                              html += '<option value="'+val.id+'">'+val.type_of_privilege+'</option>';
                              $('#top_id').html('<option value="">- Select Type -</option>'+html);

                          });
                          return false;

                    });

                });


                $(document).on('click','#btn_add_privilege',function(){

                    _toggle = "add";

                    showList('show_privilege');

                    $('#tbl_preview tbody').html(''); 
                    $('#access_id').val(null).trigger('change');
                    $('#frm_listofprivilege')[0].reset();
                    $('.summernote').summernote('code','');

                    let card_id = $('#card_id').val();

                    $('#promo_id').val(card_id);

                    getTypes().done(function(res){

                          if((res.data == '') || (res.data == null)){
                            $('#top_id').html('<option value="">- Select Type -</option>');
                            return false;
                          }

                          html = '';  

                          $.each(res.data, function(key, val) {

                              html += '<option value="'+val.id+'">'+val.type_of_privilege+'</option>';
                              $('#top_id').html('<option value="">- Select Type -</option>'+html);

                          });
                          return false;

                    });


                });


                /*$('#btn_browse_photo').click(function(event){
                    event.preventDefault();
                    $('input[name="file_upload_privilege_image[]"]').click();
                });*/

                $('input[name="file_upload_privilege_image[]"]').change(function(event){
                    var _files = event.target.files;

                    $('#div_img_loader_user').show();

                    var data = new FormData();
                    $.each(_files, function(key, value){
                        data.append('file_upload_privilege_image[]', value); // name must match controller
                    });

                    $.ajax({
                        url : "privilege-images-upload",
                        type : "POST",
                        data : data,
                        cache : false,
                        processData : false,
                        contentType : false,
                        headers   : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                        success : function(response){
                            $("#tbl_preview tbody").append(response);

                            if(response.stat == "error"){
                                showNotification(response);
                            }

                            $('#div_img_loader_user').hide();
                        }
                    });
                });

                $('#tbl_preview').on('click','button.btn_remove_photox',function(){

                    var oRow=$('#tbl_preview > tbody tr');
                    $(this).closest('tr').remove();

                });

                $(document).on('click','#btn_save_privilege',function(){

                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');

                    var l = Ladda.create(this);
                        l.start();

                    if(_toggle=="add"){
                        createLop().done(function(response){
                            showNotification(response);
                            if(response.stat == 'success'){

                                $('#frm_listofprivilege')[0].reset();
                                // showList('show_table');


                                var _data = {promo_id : response.row_added.promo_id};

                                $.ajax({
                                    "dataType" : "html",
                                    "type"       : "GET",
                                    "url"        : "membership-cards-get-desc",
                                    "data" : _data,
                                    "beforeSend" : function(){ 
                                    },
                                    "success"    : function(htmlresponse){

                                        $('#div_card_desc').html(htmlresponse);

                                    }
                                });

                                showList('show_desc');
                            }
                        }).always(function(){

                            l.stop();
                            clearInterval();
                            
                        });

                    }else{

                        updateLop().done(function(response){
                            showNotification(response);
                            if(response.stat == 'success'){
                                //dt.row(_selectRowObj).data(response.row_updated[0]).draw();
                                $('#frm_listofprivilege')[0].reset();
                                //showList('show_table');  


                                var _data = {promo_id : response.row_updated.promo_id};

                                $.ajax({
                                    "dataType" : "html",
                                    "type"       : "GET",
                                    "url"        : "membership-cards-get-desc",
                                    "data" : _data,
                                    "beforeSend" : function(){ 
                                    },
                                    "success"    : function(htmlresponse){

                                        $('#div_card_desc').html(htmlresponse);

                                    }
                                });

                                showList('show_desc');                          
                            }
                        }).always(function(){

                            l.stop();
                            clearInterval();
                            
                        });
                    }

                });

                $(document).on('click','.btn_edit_privilege',function(){

                    _toggle = "edit";

                    //let privilege_id = $(this).data('id');

                    _privilegeID = $(this).data('id');

                    showList('show_privilege');


                    var _data = {privilege_id : _privilegeID};

                    $.ajax({
                        "dataType" : "JSON",
                        "type"       : "GET",
                        "url"        : "privilege-edit",
                        "data" : _data,
                        "beforeSend" : function(){ 
                        },
                        "success"    : function(json){

                            console.log(json)

                            $('#promo_id').val(json.data.promo_id);

                            getTypes().done(function(res){

                                  if((res.data == '') || (res.data == null)){
                                    $('#top_id').html('<option value="">- Select Type -</option>');
                                    return false;
                                  }

                                  html = '';  
                                  sel = '';

                                  $.each(res.data, function(key, val) {

                                        if(json.data.top_id == val.id){
                                            sel = 'selected';
                                        }else{
                                            sel = '';
                                        }

                                        html += '<option value="'+val.id+'" '+sel+' >'+val.type_of_privilege+'</option>';
                                        $('#top_id').html('<option value="">- Select Type -</option>'+html);

                                  });
                                  return false;

                            });

                            //$('#top_id').val(json.data.top_id);
                            $('#privilege_name').val(json.data.privilege_name);
                            $('#is_once_used').val(json.data.is_once_used);
                            $('#number_of_usage').val(json.data.number_of_usage);
                            $(".summernote").summernote('code', json.data.lop_description);

                            getPrivilegesImages().done(function(htmlImage){

                              $("#tbl_preview tbody").html(htmlImage);
                              return false;

                            }); 



                            var names_arraccess = [];
                            var names_arrnotinaccess = [];
                            var htmlaccess = '';
                            var htmlnotinaccess = '';

                            $('#access_id').empty(); // clear select box first

                            // load selected roles
                            getSelectedAccess().done(function(resaccess) {
                                let htmlaccess = '';

                                if (resaccess.data && resaccess.data.length > 0) {
                                    $.each(resaccess.data, function(index, item) {
                                        names_arraccess.push(item.role_id);

                                        htmlaccess += `<option value="${item.role_id}" selected>
                                                            ${item.name}
                                                       </option>`;
                                    });
                                } else {
                                    htmlaccess = '<option disabled>No access available</option>';
                                }

                                $('#access_id').append(htmlaccess);

                                console.log('Selected role IDs:', names_arraccess);
                            });

                            // load not-in-selected roles
                            getRolesNotInSelectedAccess().done(function(resnotinaccess) {
                                if (resnotinaccess.data && resnotinaccess.data.length > 0) {
                                    $.each(resnotinaccess.data, function(_, valnotinaccess) {
                                        names_arrnotinaccess.push(valnotinaccess.id);
                                        htmlnotinaccess += `<option value="${valnotinaccess.id}">${valnotinaccess.name}</option>`;
                                    });
                                    $('#access_id').append(htmlnotinaccess);
                                }
                                console.log("Not In Roles:", names_arrnotinaccess);
                            });
                        }
                    });
                });

                $(document).on('click','#btn_cancel_privilege',function(){

                    showList('show_desc');

                });
                

                $(document).on('click','.btn_delete_privilege',function(){

                    _privilegeID = $(this).data('id');

                    $('#modal_confirmation_privilge').modal('show');

                });

                $(document).on('click','#btn_remove_privilege',function(){

                    removeLop().done(function(response){
                        showNotification(response);

                        $('#modal_confirmation_privilge').modal('hide');

                        setTimeout(function() {
                            showList('show_table');
                        }, 600);

                           
                    });

                });

                

            })();//bindEventHandlers    


            var createPromo = function(){

                initPost();

                var _data = $('#frm_promo').serializeArray();
                _data.push({name : "promo_image" ,value : $('img[name="promo_image"]').attr('src')});
                
                // Loop through each row_card_points
                $(".row_card_points").each(function(index) {
                    let $row = $(this);

                    _data.push({
                        name: "items_description[]",
                        value: $row.find(".s_description").val()
                    });
                    _data.push({
                        name: "items_points[]",
                        value: $row.find(".s_card_points").val()
                    });
                    _data.push({
                        name: "items_amount[]",
                        value: $row.find(".s_card_amount").val()
                    });
                });

                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "membership-cards-create",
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

            var updatePromo = function(){

                initPost();

                var _data=$('#frm_promo').serializeArray();
                _data.push({name : "promo_image" ,value : $('img[name="promo_image"]').attr('src')});
                _data.push({name : "promo_id" ,value : _selectedID});

                // Loop through each row_card_points
                $(".row_card_points").each(function(index) {
                    let $row = $(this);

                    _data.push({
                        name: "items_id[]",
                        value: $row.find(".s_id").val()
                    });

                    _data.push({
                        name: "items_description[]",
                        value: $row.find(".s_description").val()
                    });
                    _data.push({
                        name: "items_points[]",
                        value: $row.find(".s_card_points").val()
                    });
                    _data.push({
                        name: "items_amount[]",
                        value: $row.find(".s_card_amount").val()
                    });
                });

                return $.ajax({
                    "dataType"   : "JSON",
                    "type"       : "PUT",
                    "url"        : "membership-cards-update",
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

            var removePromo = function(){

                var _data={promo_id : _selectedID};

                return $.ajax({
                    "dataType"  : "JSON",
                    "type"      : "DELETE",
                    "url"       : "membership-cards-delete",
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
                    $('#div_card_desc').hide();
                    $('#div_privilege').hide();
                }else if(f == 'show_input'){
                    $('#div_list').hide();
                    $('#div_input').show();
                    $('#div_card_desc').hide();
                    $('#div_privilege').hide();
                }else if(f == 'show_desc'){
                    $('#div_list').hide();
                    $('#div_input').hide();
                    $('#div_card_desc').show();
                    $('#div_privilege').hide();
                }else if(f == 'show_privilege'){
                    $('#div_list').hide();
                    $('#div_input').hide();
                    $('#div_card_desc').hide();
                    $('#div_privilege').show();
                }
            }

            var refreshCards = function(){

                $('#div_cards').html('');

                $.ajax({
                    "dataType" : "html",
                    "type"       : "GET",
                    "url"        : "membership-cards-list",
                    "beforeSend" : function(){ 
                    },
                    "success"    : function(htmlresponse){

                        $('#div_cards').html(htmlresponse);

                    }
                });


            };

            var initPost = function(){

                items_images = [];
                $(".privilege_img").each(function( index ) { 
                  items_images.push($(this).attr('src'));
                });

                items_cover = [];
                $(".rdo_cover").each(function( index ) { 
                  items_cover.push($(this).prop('checked'));
                });

                items_description = [];
                $(".s_description").each(function( index ) { 
                  items_description.push($(this).val());
                });

                items_points = [];
                $(".s_card_points").each(function( index ) { 
                  items_points.push($(this).val());
                });

                items_amount = [];
                $(".s_card_amount").each(function( index ) { 
                  items_amount.push($(this).val());
                });

            };

            var createLop = function(){

                initPost();

                var desc = $('.summernote').summernote('code');
                var _data = $('#frm_listofprivilege').serializeArray();
                _data.push({name : "lop_description" ,value : desc });
                _data.push({name : "items_images" ,value : items_images });
                _data.push({name : "items_cover" ,value : items_cover });

                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "privilege-create",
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

            var getTypes = function(){

                var _data = {promo_id : $('select[name="promo_id"]').val()}; 

                return $.ajax({
                    "dataType" : "json",
                    "type"     : "GET",
                    "url"      : "privilege-types-get",
                    "data"     : _data,
                        success:function(response){

                    }
                });   

            };

            var getPrivilegesImages = function(){

                 var _data = {privilege_id : _privilegeID}; 

                return $.ajax({
                      "dataType" : "html",
                      "type"     : "GET",
                      "url"      : "privilege-get-images",
                      "data"     : _data,
                          success:function(response){

                      }
                });   

            };

            var getSelectedAccess = function(){
            
                  var _data = {privilege_id : _privilegeID};

                  return $.ajax({
                      "dataType" : "json",
                      "type"     : "GET",
                      "url"      : "privilege-selected-access",
                      "data"     : _data,
                          success:function(response){

                      }
                  });   

            };

            var getRolesNotInSelectedAccess = function(){
            
                  var _data = {privilege_id : _privilegeID};

                  return $.ajax({
                      "dataType" : "json",
                      "type"     : "GET",
                      "url"      : "roles-not-in-selected",
                      "data"     : _data,
                          success:function(response){

                      }
                  });   

            };

            var updateLop = function(){

                initPost();

                var desc = $('.summernote').summernote('code');
                var _data=$('#frm_listofprivilege').serializeArray();
                _data.push({name : "lop_description" ,value : desc });
                _data.push({name : "privilege_id" ,value : _privilegeID});
                _data.push({name : "items_images" ,value : items_images });
                _data.push({name : "items_cover" ,value : items_cover });

                return $.ajax({
                    "dataType"   : "JSON",
                    "type"       : "PUT",
                    "url"        : "privilege-update",
                    "data"       : _data,
                    "headers"    : {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    "beforeSend" : function(){

                    }

                });
            };

            var removeLop = function(){

                var _data={privilege_id : _privilegeID};

                return $.ajax({
                    "dataType"  : "JSON",
                    "type"      : "DELETE",
                    "url"       : "privilege-delete",
                    "data"      : _data,
                    "headers": {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')},
                    "beforeSend" : function(){

                    }
                });
            };



    });//document