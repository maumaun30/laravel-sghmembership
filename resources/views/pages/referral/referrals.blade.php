@extends('layouts.default')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
            </div>
            <h4 class="page-title">Referrals</h4>

        </div>
    </div>
</div>


<!-- end page title -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title"></h4>

                <div class="tab-content">
                    <div class="row" id="">

                        <div class="col-9">
                            <div class="mb-3">
                                <label class="form-label">Referral Code | First Name | Last Name | Complete Name</label>
                                <input type="text" id="keyword" class="form-control " placeholder="Search..." >
                            </div>
                        </div>

                        <div class="col-3">
                            <div class="mb-3 mt-3">
                                <div class="d-grid">
                                    <button id="btn_refresh" type="button" class="btn btn-lg btn-primary btn-default ladda-button" style="border : 1px solid #4c4c4c;" data-style="expand-left" data-spinner-color="white" data-size="l"><span class=""></span><i class="fa fa-search" aria-hidden="true"></i> Search</button>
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
<div class="row" id="div_list">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title"></h4>

                <div class="tab-content">
                    <div class="tab-pane show active" id="alt-pagination-preview">
                        <table id="tbl_referrals_list" class="table table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th >Referral ID</th>
                                    <th style="width: 5%;"></th>
                                    <th style="width: 15%;">Referral Code</th>
                                    <th style="width: 20%;">QR Code / Link</th>
                                    <th style="width: 20%;">Name</th>
                                    <th style="width: 20%;">Department</th>
                                    <th style="width: 10%;">Remaining Points</th>
                                    <th style="width: 10%;">Action</th>
                                    <th style="width: 10%;">Is Employee?</th>
                                    <th style="width: 10%;">First Name</th>
                                    <th style="width: 10%;">Last Name</th>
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

<div class="row" id="div_input">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title"></h4>

                <div class="tab-content">
                    <div class="tab-pane show active" id="form-row-preview">
                        <form id="frm_referral">
                            
                            <div class="mb-3" style="display: none;">
                                <label for="referral_fname" class="form-label">Type</label>
                                <select class="form-control validate[required]" id="is_employee" name="is_employee">
                                    <option value="">-Select Type-</option>
                                    <option value="1" selected>Employee</option>
                                    <option value="0">External (Partner)</option>
                                </select>
                            </div>
                            
                            <div class="mb-3" style="display: none;">
                                <label for="referral_code" class="form-label">Referral Code (Auto Generated)</label>
                                <input type="text" class="form-control validate[required]" id="referral_code" name="referral_code" placeholder="" readonly="">

                                <div class="invalid-feedback" id="error-referral_code"></div>
                            </div>
                            
                            <div class="mb-3 employee">
                                <label for="referral_fname" class="form-label">First Name</label>
                                <input type="text" class="form-control " id="referral_fname" name="referral_fname" placeholder=""><!--validate[required]-->

                                <div class="invalid-feedback" id="error-referral_fname"></div>
                            </div>
                            

                            <div class="mb-3 employee">
                                <label for="referral_lname" class="form-label">Last Name</label>
                                <input type="text" class="form-control " id="referral_lname" name="referral_lname" placeholder=""><!--validate[required]-->

                                <div class="invalid-feedback" id="error-referral_lname"></div>
                            </div>

                            <div class="mb-3 employee">
                                <label for="referral_org" class="form-label">Department | Organization</label>
                                <input type="text" class="form-control " id="referral_org" name="referral_org" placeholder=""><!--validate[required]-->

                                <div class="invalid-feedback" id="error-referral_org"></div>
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
