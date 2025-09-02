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
            <h4 class="page-title">Privilege Types</h4>

        </div>
    </div>
</div>
<div id="div_list">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title"></h4>

                    <div class="tab-content">
                        <div class="row" id="">

                            <div class="col-9">
                                <div class="mb-3">
                                    <label class="form-label">Cards</label>
                                    <select id="s_card" class="form-control">
                                        <option value="">All</option>
                                        @foreach($cards as $card)
                                        <option value="{{ $card->id }}">{{ $card->promo_code }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <!-- Date Range Picker With Times -->
                            <div class="col-3">
                                <div class="mb-3 mt-3">
                                    <div class="d-grid">
                                        <button id="btn_refresh" type="button" class="btn btn-lg btn-primary btn-default ladda-button" style="border : 1px solid #4c4c4c;" data-style="expand-left" data-spinner-color="white" data-size="l"><span class=""></span>Refresh List</button>
                                    </div>
                                </div>
                            </div>
               

                        </div> <!-- end preview-->

                    </div> <!-- end tab-content-->  

                </div> <!-- end card body-->
            </div> <!-- end card -->
        </div><!-- end col-->
    </div> <!-- end row-->

    <!-- end page title -->
    <div class="row" >
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h4 class="header-title"></h4>

                    <div class="tab-content">
                        <div class="tab-pane show active" id="alt-pagination-preview">
                            <table id="tbl_privilege_types_list" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Card</th>
                                        <th>Image</th>
                                        <th>Action</th>
                                        <th>Privilege Type ID</th>
                                        <th>Card ID</th>
                                        <th>Image</th>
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
</div>

<!-- Form row -->
<div class="row" id="div_input">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title"></h4>

                <div class="tab-content">
                    <div class="tab-pane show active" id="form-row-preview">
                        <form id="frm_privilegetype">

                            <div class="mb-3">
                                <label for="promo_id" class="form-label">Card</label>
                                <select class="form-control validate[required]" id="promo_id" name="promo_id">
                                    <option value="">- Select Card -</option>
                                    @foreach ($cards as $promo)
                                        <option value="{{ $promo->id }}">{{ $promo->promo_code }}</option>
                                    @endforeach-
                                </select>    
                                <div class="invalid-feedback" id="error-promo_id"></div>                           
                            </div>

                            <div class="mb-3">
                                <label for="type_of_privilege" class="form-label">Type</label>
                                <input type="text" class="form-control validate[required]" id="type_of_privilege" name="type_of_privilege" placeholder="">
                                <div class="invalid-feedback" id="error-type_of_privilege"></div>
                            </div>


                            <div class="mb-3" style="display:none;">
                                <label for="partner_id" class="form-label">Description</label>
                                <textarea name="type_of_privilege_desc" class="form-control summernote" data-error-msg="Description is required!" placeholder="Description" ></textarea>                               
                            </div>

                            <div class="mb-3">
                                <label for="type_of_privilege" class="form-label">Image</label>
                                <div class="input-group">
                                    <div class="" style="border:1px solid black;height: 142px;width: 150px;vertical-align: middle;">
                                        <div id="div_img_user" style="position:relative;">
                                            <img name="type_of_privilege_image" src="assets/images/default/default-img.jpg" style="object-fit: fill; !important; height: 140px;width: 100%;" />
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
