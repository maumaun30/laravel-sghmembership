@extends('layouts.default')

@section('content')

<style>
.box {
  position: relative;
  background: #ffffff;
  width: 100%;
}
.box-header {
  color: #444;
  display: block;
  padding: 10px;
  position: relative;
  margin-bottom: 10px;
}
.box-tools {
  position: absolute;
  right: 10px;
  top: 5px;
}
.dropzone-wrapper {
  border: 2px dashed #91b0b3;
  color: #92b0b3;
  position: relative;
  height: 150px;
}
.dropzone-desc {
  position: absolute;
  margin: 0 auto;
  left: 0;
  right: 0;
  text-align: center;
  width: 40%;
  top: 60px;
  font-size: 16px;
}
.dropzone,
.dropzone:focus {
  position: absolute;
  outline: none !important;
  width: 100%;
  height: 150px;
  cursor: pointer;
  opacity: 0;
}
.dropzone-wrapper:hover,
.dropzone-wrapper.dragover {
  background: #ecf0f5;
}
.preview-zone {
  text-align: center;
}
.preview-zone .box {
  box-shadow: none;
  border-radius: 0;
  margin-bottom: 0;
}
</style>

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
                <!--<ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                    <li class="breadcrumb-item active">Departments</li>
                </ol>-->
            </div>
            <h4 class="page-title">Membership Cards</h4>

        </div>
    </div>
</div>
<!-- end page title -->

<div class="row" id="div_list">
    <div class="col-xxl-12">
        <div class="row" id="div_cards">



            
        </div> <!-- end row -->

    </div>
</div>



<!-- Form row -->
<div class="row" id="div_input">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title"></h4>

                <div class="tab-content">
                    <div class="tab-pane show active" id="form-row-preview">
                        <form id="frm_promo">
                            <div class="row">
                                <div class="col-md-6"><h5 class="mb-4 text-uppercase"><i class="mdi mdi-cards me-1"></i> Card Info</h5></div>
                                <div class="col-md-6"><h5 class="mb-4 text-uppercase"><i class="mdi mdi-cards me-1"></i> Referral System</h5></div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="promo_code" class="form-label"><span style="color:red;">*</span>Card</label>
                                        <input type="text" class="form-control validate[required]" id="promo_code" name="promo_code" placeholder="">

                                        <div class="invalid-feedback" id="error-promo_code"></div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="promo_amount" class="form-label"><span style="color:red;">*</span>Amount</label>
                                        <input type="number" min="1" class="form-control validate[required]" id="promo_amount" name="promo_amount" onkeypress="return checkNumber(event)">

                                        <div class="invalid-feedback" id="error-promo_amount"></div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="duration_id" class="form-label"><span style="color:red;">*</span>Duration</label>
                                        <select class="form-control validate[required]" id="duration_id" name="duration_id">
                                            <option value="">- Select Duration -</option>
                                            @foreach($durations as $duration)
                                                <option value="{{ $duration->id }}">{{ $duration->duration }}</option>
                                            @endforeach
                                        </select>

                                        <div class="invalid-feedback" id="error-duration_id"></div>
                                    </div>
                                    
                                    <div class="mb-3 hide-input" >
                                        <label for="is_status" class="form-label"><span style="color:red;">*</span>Status</label>
                                        <select class="form-control validate[required]" id="is_status" name="is_status">
                                            <option value="0">Inactive</option>
                                            <option value="1">Active</option>
                                        </select>

                                        <div class="invalid-feedback" id="error-is_status"></div>
                                    </div>
         

                                     <div class="mb-3">
                                        <label for="promo_image" class="form-label">Card Image</label>
                                        <div class="input-group">
                                            <div class="" style="border:1px solid black;height: 200px;width: 132px;vertical-align: middle;">
                                                <div id="div_img_user" style="position:relative;">
                                                    <img name="promo_image" src="assets/images/default/default-img.jpg" style="object-fit: fill; !important; height: 198px;width: 100%;" />
                                                    <input type="file" name="file_upload_photo[]" class="hidden d-none">
                                                </div>

                                                <div id="div_img_loader" style="display: none; margin-top: -100px;">
                                                    <img name="img_loader" src="assets/images/loader/ajax-loader-sm.gif" style="display: block;margin:40% auto auto auto; " />
                                                </div>
                                            </div>

                                            
                                        </div>
                                    </div>                            

                                    <div class="mb-3" style="margin-top: -15px;">
                                        <button type="button" id="btn_browse_photo" class="btn btn-green "  style="margin-left : 1%;text-transform: capitalize;font-family: Tahoma, Georgia, Serif; border: 1px solid black;">Browse Photo</button>
                                    </div>
                                </div>
                                <div class="col-md-6">

                                    <div class="row_card_points">
                                        <div class="mb-3" style="display: none;">
                                            <label class="form-label"><span style="color:red;">*</span>ID</label>
                                            <input type="text" class="form-control s_id">
                                            <div class="invalid-feedback error-id"></div>
                                        </div>

                                        <div class="mb-3" style="display: none;">
                                            <label class="form-label"><span style="color:red;">*</span>Description</label>
                                            <input type="text" class="form-control s_description"  value="Employee">
                                            <div class="invalid-feedback error-card_points"></div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label"><span style="color:red;">*</span>Card Points (Employee)</label>
                                            <input type="text" class="form-control s_card_points"  placeholder="" value="0">
                                            <div class="invalid-feedback error-card_points"></div>
                                        </div>

                                        <div class="mb-3" style="display: none;">
                                            <label class="form-label">Card Amount (Partner)</label>
                                            <input type="text" class="form-control s_card_amount" value="0">
                                            <div class="invalid-feedback error-card_amount"></div>
                                        </div>
                                    </div>

                                    <div class="row_card_points">
                                        <div class="mb-3" style="display: none;">
                                            <label class="form-label"><span style="color:red;">*</span>ID</label>
                                            <input type="text" class="form-control s_id">
                                            <div class="invalid-feedback error-id"></div>
                                        </div>
                                        <div class="mb-3" style="display: none;">
                                            <label class="form-label"><span style="color:red;">*</span>Description</label>
                                            <input type="text" class="form-control s_description"  value="External"  >
                                            <div class="invalid-feedback error-card_points"></div>
                                        </div>

                                        <div class="mb-3" style="display: none;">
                                            <label class="form-label"><span style="color:red;">*</span>Card Points (Employee)</label>
                                            <input type="text" class="form-control s_card_points"  placeholder="" value="0">
                                            <div class="invalid-feedback error-card_points"></div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Card Amount (Partner)</label>
                                            <input type="text" class="form-control s_card_amount" value="0" readonly="">
                                            <div class="invalid-feedback error-card_amount"></div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            


                            <button id="btn_save" type="button" class="btn btn-primary ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l"><span class=""></span>Save</button>

                            <button id="btn_cancel" type="button" class="btn btn-light">Cancel</button>
                        </form>                      
                    </div> <!-- end preview-->

                </div> <!-- end tab-content-->

            </div> <!-- end card-body -->
        </div> <!-- end card-->
    </div> <!-- end col -->
</div>
<!-- end row -->


<div id="div_card_desc">
    
</div>


<div class="row" id="div_privilege">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title"></h4>

                <div class="tab-content">
                    <div class="tab-pane show active" id="form-row-preview">
                        <form id="frm_listofprivilege">

                            <div class="mb-3" style="display:none;">
                                <label for="promo_id" class="form-label"><span style="color:red;">*</span>Card</label>
                                <select class="form-control " id="promo_id" name="promo_id">
                                    <option value="">- Select Card -</option>
                                    @foreach ($cards as $promo)
                                        <option value="{{ $promo->id }}">{{ $promo->promo_code }}</option>
                                    @endforeach
                                </select> 

                                <div class="invalid-feedback" id="error-promo_id"></div>                              
                            </div>

                            <div class="mb-3">
                                <label for="top_id" class="form-label"><span style="color:red;">*</span>Category</label>
                                <select class="form-control " id="top_id" name="top_id">
                                    <option value="">- Select Category -</option>

                                </select>  

                                <div class="invalid-feedback" id="error-top_id"></div>                             
                            </div>

                            <div class="mb-3" style="display: none;">
                                <label for="privilege_name" class="form-label">Title (Optional)</label>
                                <input type="text" class="form-control" id="privilege_name" name="privilege_name" placeholder="">
                            </div>

                            <div class="mb-3">
                                <label for="is_once_used" class="form-label"><span style="color:red;">*</span>Uses</label>
                                <select class="form-control " id="is_once_used" name="is_once_used">
                                    <option value="1">One-time use</option>
                                    <option value="2">Unlimited</option>
                                    <option value="3">Other</option>
                                    <option value="4">Once a day</option>
                                    <option value="5">One-time use per outlet</option>
                                    <option value="6">Once a day per outlet</option>
                                </select>    

                                <div class="invalid-feedback" id="error-privilege_name"></div>                           
                            </div>

                            <div class="mb-3" id="div_usage">
                                <label for="is_once_used" class="form-label"><span style="color:red;">*</span>Number of Usage</label>
                                 <input type="number" class="form-control " id="number_of_usage" name="number_of_usage" min="0" onkeypress="return isNumberKey(event)">  

                                 <div class="invalid-feedback" id="error-number_of_usage"></div>                             
                            </div>

                            <div class="mb-3">
                                <label for="partner_id" class="form-label">Description</label>
                                <textarea name="lop_description" id="lop_description" class="form-control summernote" placeholder="Description" ></textarea>    

                                <div class="invalid-feedback" id="error-lop_description"></div>                           
                            </div>
                            <style type="text/css">
                                .select2-container--default .select2-selection--multiple .select2-selection__choice {
                                    background-color: #B2BEB5;
                                    border-color: #6c757d;
                                }
                            </style>
                            <div class="mb-3">
                                <label for="access_id" class="form-label"><span style="color:red;">*</span>Designated Access</label>
                                <select class="form-control validate[required] select2" id="access_id" name="access_id[]" multiple="multiple" >
                                    <!--<option value="">-Select Role-</option>-->
                                    @foreach($roles as $role)
                                    <option value="{{ $role->id }}" style="background-color : #000000;">{{ $role->name }}</option>
                                    @endforeach
                                </select> 

                                <div class="invalid-feedback" id="error-is_status"></div>                              
                            </div>           

                            <form action="" method="POST" enctype="multipart/form-data">
                                <div class="">
                                  <div class="">
                                    <div class="mb-3">
                                    <label for="partner_id" class="form-label">Add Image(s)</label>
                                      <div class="form-group">
                                        <label class="control-label"></label>
                                        <div class="preview-zone hidden">
                                          <div class="box box-solid">
                                            <div class="box-header with-border">

                                              <div class="box-tools pull-right">

                                              </div>
                                            </div>
                                            <div class="box-body"></div>
                                          </div>
                                        </div>
                                        <div class="dropzone-wrapper">
                                          <div class="dropzone-desc">
                                            <i class="glyphicon glyphicon-download-alt"></i>
                                            <div>Choose an image file or drag it here.</div>
                                          </div>
                                          <input type="file" id="fileInput"  class=" dropzone" name="file_upload_privilege_image[]" multiple>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                            </form>                           
                       

                            <div class="mb-3">
                                <div  style="padding-bottom: 40px;">
                                    
                                    <table id="tbl_preview">
                                        <thead>
                                            <tr>
                                                <th style="min-width: 100px"></th>
                                                <th style="min-width: 200px" class=""></th>
                                                <th style="min-width: 200px"></th>
             
                                            </tr>
                                        </thead>
                                        <tbody>
                                        
                                        </tbody>
                                    </table>
                                </div>                            
                            </div>

                            <div class="" style="margin-top:15px;">
                                <div class="mb-3">
                                    <div class="col-lg-12">
                                         <div class="">    
                                            <div class="input-group">
                                                <div>
                                                    <div id="div_input_photo" style="position:relative;">
                                                        <input type="file" id="fileInput" name="file_upload_privilege_image[]" multiple>
                                                    </div>

                                                    <div id="div_img_loader_user" style="display: none; margin-top: -100px;">
                                                        <!--<img name="img_loader" src="assets/images/loader/ajax-loader-sm.gif" style="display: block;margin:40% auto auto auto; " />-->
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button id="btn_save_privilege" type="button" class="btn btn-primary ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l"><span class=""></span>Save</button>

                            <button id="btn_cancel_privilege" type="button" class="btn btn-light">Cancel</button>
                        </form>                      
                    </div> <!-- end preview-->

                </div> <!-- end tab-content-->

            </div> <!-- end card-body -->
        </div> <!-- end card-->
    </div> <!-- end col -->
</div>


<div id="modal_confirmation" class="modal fade" tabindex="-1" role="dialog"><!--modal-->
    <div class="modal-dialog modal-sm">
        <div class="modal-content"><!--content-->
            <div class="modal-header">
                <h4 class="modal-title"><span id="modal_mode"> </span>Confirm Deletion</h4>

            </div>

            <div class="modal-body">
                <p id="modal-body-message">Are you sure ?</p>
            </div>

            <div class="modal-footer">
                <button id="btn_yes" type="button" class="btn btn-danger" data-dismiss="modal">Yes</button>
                <button id="btn_close" type="button" class="btn btn-default" data-dismiss="modal">No</button>
            </div>
        </div><!--content-->
    </div>
</div><!---modal-->

<div id="modal_confirmation_privilge" class="modal fade" tabindex="-1" role="dialog"><!--modal-->
    <div class="modal-dialog modal-sm">
        <div class="modal-content"><!--content-->
            <div class="modal-header">
                <h4 class="modal-title"><span id="modal_mode"> </span>Confirm Deletion</h4>

            </div>

            <div class="modal-body">
                <p id="modal-body-message">Are you sure ?</p>
            </div>

            <div class="modal-footer">
                <button id="btn_remove_privilege" type="button" class="btn btn-danger" data-dismiss="modal">Yes</button>
                <button id="btn_close" type="button" class="btn btn-default" data-dismiss="modal">No</button>
            </div>
        </div><!--content-->
    </div>
</div><!---modal-->



@endsection
