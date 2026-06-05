@extends('layouts.default')

@section('content')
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
            <h4 class="page-title">Users</h4>

        </div>
    </div>
</div>
<!-- end page title -->
<div class="row" id="div_list">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title"></h4>

                <div class="tab-content">
                    <div class="tab-pane show active" id="alt-pagination-preview">
                        <table id="tbl_user_list" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th style="width: 20%;">Name</th>
                                    <th style="width: 10%;">Role</th>
                                    <th style="width: 10%;">Department</th>
                                    <th style="width: 10%;">Position</th>
                                    <th style="width: 10%;">Email</th>
                                    <th style="width: 10%;">Username</th>
                                    <th style="width: 10%;">Photo</th>
                                    <th style="width: 10%;">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>                                           
                    </div> <!-- end preview-->
                </div> <!-- end tab-content-->

            </div> <!-- end card body-->
        </div> <!-- end card -->
    </div><!-- end col-->
</div> <!-- end row-->

<!-- Form row -->
<div class="row" id="div_input">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title"></h4>

                <div class="tab-content">
                    <div class="tab-pane show active" id="form-row-preview">
                        <form id="frm_user">

                            <div class="mb-3">
                                <label for="roles" class="form-label">Role<span style="color : red;">*</span></label>
                                <select class="form-control validate[required]" id="roles" name="roles">
                                    <option value="">- Select Role -</option>
                                    
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach                                    
                         
                                </select>

                                <div class="invalid-feedback" id="error-roles"></div>
                            </div>

                            <div class="mb-3 update_user">
                                <label for="user_name" class="form-label">Username</label>
                                <input type="text" class="form-control validate[required]" id="user_name" name="user_name" placeholder="">

                                <div class="invalid-feedback" id="error-user_name"></div>
                            </div>

                            <div class="mb-3 update_user">
                                <label for="password" class="form-label">Password  <span style="font-size: 12px; font-style: italic; color : red;"> ( Note : Leave blank if you don't want to change the password )</span></label>
                                <input type="password" class="form-control" id="password" name="password" placeholder="">
                            </div>

                            <div class="mb-3 update_user">
                                <label for="c_password" class="form-label">Confirm Password  <span style="font-size: 12px; font-style: italic; color : red;"> ( Note : Leave blank if you don't want to change the password )</span></label>
                                <input type="password" class="form-control" id="c_password" name="c_password" placeholder="">
                            </div>

                            <div class="update_user"><hr></div>

                            <div class="mb-3">
                                <label for="user_fname" class="form-label">First Name<span style="color : red;">*</span></label>
                                <input type="text" class="form-control validate[required]" id="user_fname" name="user_fname" placeholder="">
                                <div class="invalid-feedback" id="error-user_fname"></div>
                            </div>

                            <div class="mb-3">
                                <label for="user_lname" class="form-label">Last Name<span style="color : red;">*</span></label>
                                <input type="text" class="form-control validate[required]" id="user_lname" name="user_lname" placeholder="">
                                <div class="invalid-feedback" id="error-user_lname"></div>
                            </div>

                            <div class="mb-3">
                                <label for="user_email" class="form-label">Email</label>
                                <input type="text" class="form-control" id="user_email" name="user_email" placeholder="">
                            </div>
                        
                            <div class="mb-3">
                                <label for="department_id" class="form-label">Department<span style="color : red;">*</span></label>
                                <select class="form-control " id="department_id" name="department_id">
                                    <option value="">- Select Department -</option>
                     
                                    @foreach ($departments as $department)
                                        <option value="{{ $department->id }}">{{ $department->department_name }}</option>
                                    @endforeach                                      
                         
                                </select>
                                <div class="invalid-feedback" id="error-department_id"></div>
                            </div>

                            <div class="mb-3">
                                <label for="position_id" class="form-label">Position</label>
                                <select class="form-control " id="position_id" name="position_id">
                                    <option value="">- Select Position -</option>
                     
                                    
                         
                                </select>
                            </div>
                            

                            <div class="mb-3">
                                <label for="user_photo" class="form-label">Photo</label>
                                <div class="input-group">
                                    <div class="" style="border:1px solid black;height: 142px;width: 150px;vertical-align: middle;">
                                        <div id="div_img_user" style="position:relative;">
                                            <img name="user_photo" src="assets/images/default/default-user.png" style="object-fit: fill; !important; height: 140px;width: 100%;" />
                                            <input type="file" name="file_upload_photo[]" class="hidden d-none">
                                        </div>

                                        <div id="div_img_loader_user" style="display: none; margin-top: -100px;">
                                            <img name="img_loader" src="assets/images/loader/ajax-loader-sm.gif" style="display: block;margin:40% auto auto auto; " />
                                        </div>
                                    </div>

                                    
                                </div>
                            </div>                            

                            <div class="mb-3" style="margin-top: -15px;">
                                <button type="button" id="btn_browse_photo" class="btn btn-green "  style="margin-left : 1%;text-transform: capitalize;font-family: Tahoma, Georgia, Serif; border: 1px solid black;">Browse Photo</button>
                            </div>


                            <br>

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
@endsection
