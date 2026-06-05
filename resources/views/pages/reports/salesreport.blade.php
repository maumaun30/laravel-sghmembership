@extends('layouts.default')

@section('content')

<style>
    #tbl_memberships_length {
        display: none !important;
    }

    #tbl_monthly_totals_length {
        display: none !important;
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
            <h4 class="page-title">Sales Report</h4>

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

                        <div class="col-3">
                            <div class="mb-3">
                                <label class="form-label">Payment Method</label>
                                <select class="form-control" id="payment_method">
                                    <option value="">-Select-</option>
                                    <option value="cash">Cash and Payment via Terminal</option>
                                    <option value="online-payments">Online Payments</option>
                                </select>
                            </div>
                        </div>
                        <!-- Date Range -->
                        <div class="col-3">
                            <div class="mb-3">
                                <label class="form-label">From</label>
                                <input type="text"  class="form-control start-datepicker" placeholder="{{  date('F d, Y', strtotime(date('Y-m-01'))) }}"> 
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="mb-3">
                                <label class="form-label">To</label>
                                <input type="text"  class="form-control end-datepicker" placeholder="{{  date('F d, Y', strtotime(date('Y-m-t'))) }}">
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
<div class="row" id="div_list">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title"></h4>
                <a href="#" ><button class="btn btn-success btn-sm btnmed"   id="btnexcel" data-toggle="tooltip" data-placement="left" title="Print Report" ><i class="fa fa-file"></i> Generate Excel</button></a>
                <div class="tab-content">
                    <div class="tab-pane show active" id="alt-pagination-preview">

                        <table id="tbl_monthly_totals" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Cards Sold</th>
                                    <th>Total Sales</th>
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

<div class="row" id="div_list">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="header-title"></h4>

                <div class="tab-content">
                    <div class="tab-pane show active" id="alt-pagination-preview">

                        <table id="tbl_memberships" class="table table-striped table-bordered" cellspacing="0" width="100%">
                            <thead>
                                <tr>
                                    <th>Member</th>
                                    <th>Promo</th>
                                    <th>OR Number</th>
                                    <th>Amount</th>
                                    <th>Payment Date</th>
                                    <th>Payment Method</th>
                                    <th>Merchant Ref ID</th>
                                    <th>Transaction Ref ID</th>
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
