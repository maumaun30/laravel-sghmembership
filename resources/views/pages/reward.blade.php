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
            <h4 class="page-title">Rewards</h4>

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
                        <table id="tbl_reward_list" class="table  table-bordered" cellspacing="0" width="100%"> <!-- table-striped -->
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Points</th>
                                    <th>Reward</th>
                                    <th>Action</th>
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
                        <form id="frm_reward">
                            
                            <div class="mb-3">
                                <label for="referral_fname" class="form-label">Type</label>
                                <select class="form-control validate[required]" id="is_employee" name="is_employee">
                                    <option value="">-Select Type-</option>
                                    <option value="1">Employee</option>
                                    <option value="0">External</option>
                                </select>
                                <div class="invalid-feedback" id="error-is_employee"></div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="total_points" class="form-label">Total Points</label>
                                <input type="text" class="form-control validate[required]" id="total_points" name="total_points" placeholder="">
                                <div class="invalid-feedback" id="error-total_points"></div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="department_name" class="form-label">Reward</label>
                                <input type="text" class="form-control validate[required]" id="reward" name="reward" placeholder="">
                                <div class="invalid-feedback" id="error-reward"></div>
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
