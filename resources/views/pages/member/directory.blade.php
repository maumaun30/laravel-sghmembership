@extends('layouts.default')

@section('content')
<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <div class="page-title-right">
            </div>
            <h4 class="page-title">Member Directory</h4>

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
                                <label class="form-label">Account No | First Name | Last Name | Complete Name</label>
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
                        <table id="tbl_directory_list" class="table table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th >Member ID</th>
                                    <th style="width: 5%;"></th>
                                    <th style="width: 10%;">Account No</th>
                                    <th style="width: 20%;">Name</th>
                                    <th style="width: 20%;">Card</th>
                                    <th style="width: 10%;">Status</th>
                                    <th style="width: 20%;">Total Earned Points</th>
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
@endsection
