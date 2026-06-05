    $(document).ready(function(){

            var dt; 
            var _flag; 
            var _toggle;
            var _selectedID;  
            var _redeemId;  
            var _selectRowObj;
            var count_open = 0;
            var _memberReferralRewardTotalpts;

            $('#tbl_claim_reward').show();
            $('#div_gc').hide();
            $('#div_btn_gc').hide();

            $('#div_input_photo').hide();
            $('#serial_no').val('');


            var loadCards = function(){


            }();//end loadTable


            var bindEventHandlers = (function(){

                $(document).on('click','.btn_claim_reward',function(){

                    _flag = "add";

                    _memberReferralRewardTotalpts = $(this).data('referralrewardtotalpts');

                    $('#div_btn_gc').show();
                    $('#tbl_claim_reward').hide();
                    $('#div_gc').show();

                });

                $(document).on('click','#btn_back_gc',function(){

                    _memberReferralRewardTotalpts = '';
                    _redeemId = '';

                    $('#div_btn_gc').hide();
                    $('#tbl_claim_reward').show();
                    $('#div_gc').hide();
                    $('#tbl_preview').hide();

                });


                $('#btn_browse_photo').click(function(event){
                    event.preventDefault();
                    $('input[name="file_upload_gc_image[]"]').click();
                });

                $('input[name="file_upload_gc_image[]"]').change(function(event){
                    var _files = event.target.files;

                    $('#div_img_loader_user').show();

                    $('#tbl_preview').show();

                    var data = new FormData();
                    $.each(_files, function(key, value){
                        data.append('file_upload_gc_image[]', value); 
                    });

                    $.ajax({
                        url : "upload-gc-images",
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



                $(document).on('click','#btn_save_redeem',function(){

                    $('.form-control').removeClass('is-invalid');
                    $('.invalid-feedback').text('');

                    var l = Ladda.create(this);
                    l.start();

                    if(_flag == 'add'){

                        createRedeem().done(function(response){
                            showNotification(response);
                            if(response.stat == 'success'){

                                setTimeout(function() {
                                    window.location.href = 'view-referral?r='+response.referral_id;
                                }, 1000);
                                
                            }
                        }).always(function(){

                            l.stop();
                            clearInterval();
                            
                        });

                    }else{

                        updateRedeem().done(function(response){
                            showNotification(response);
                            if(response.stat == 'success'){

                                setTimeout(function() {
                                    window.location.href = 'view-referral?r='+response.referral_id;
                                }, 1000);
                                
                            }
                        }).always(function(){

                            l.stop();
                            clearInterval();
                            
                        });
                    }

                });



                $(document).on('click','.btn_update_gc',function(e){

                    e.preventDefault();

                    _flag = "edit";

                    _redeemId = $(this).data('redeemid');

                    $('#tbl_preview').show();




                    var personalTabLink = $('a[href="#redeemreward"]')[0];

                    var tab = new bootstrap.Tab(personalTabLink);
                    tab.show();

                    $('#div_btn_gc').show();
                    $('#tbl_claim_reward').hide();
                    $('#div_gc').show();

                    $('#serial_no').val($(this).data('serial'));

                    //$(this).data('requestimg')

                    $("#tbl_preview tbody").html('');

                    html = '';

                    if($(this).data('requestimg') == 'new-feature'){

                        
                        getGCImages().done(function(htmlImage){

                          $("#tbl_preview tbody").html(htmlImage);
                          return false;

                        }); 

                    }else{

                        html = `<tr>
                            <td style="padding-bottom:10px;">
                                <img class="gc_image" style="height:150px;width:180px;" src="` + $(this).data('requestimg') + `">
                            </td>
                            <td style="padding-bottom:10px;">
                                <button type="button" style="margin-left:70px;" id="btn_remove_photo" 
                                    class="btn btn-default ladda-button btn_remove_photox asdfsss" 
                                    data-style="expand-left" data-spinner-color="white" data-size="l">
                                    Remove Photo
                                </button>
                            </td>
                        </tr>`;

                        $("#tbl_preview tbody").html(html);
                    }

                        

                });

            })();//bindEventHandlers    


            var createRedeem = function(){

                initPost();

                var _data = { redeem : _memberReferralRewardTotalpts, serial_no : $('#serial_no').val(), items_images : items_images};
                
                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "POST",
                    "url"       : "create-gc-images",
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

            var updateRedeem = function(){

                initPost();

                var _data = { redeem_id : _redeemId, redeem : _memberReferralRewardTotalpts, serial_no : $('#serial_no').val(), items_images : items_images};
                
                return $.ajax({
                    "dataType"  : "json",
                    "type"      : "PUT",
                    "url"       : "update-gc-images",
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

            var initPost = function(){

                items_images = [];
                $(".gc_image").each(function( index ) { 
                  items_images.push($(this).attr('src'));
                });

            };

            var getGCImages = function(){

                 var _data = {gc_id : _redeemId}; 

                return $.ajax({
                      "dataType" : "html",
                      "type"     : "GET",
                      "url"      : "redeem-get-images",
                      "data"     : _data,
                          success:function(response){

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




    });//document