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
            <h4 class="page-title">Active Membership</h4>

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

                            <div class="col-4">
                                <div class="mb-3">
                                    <label class="form-label">Cards</label>
                                    <select id="s_card" class="form-control">
                                        <option value="">All</option>
                                        @foreach ($cards as $promo)
                                        <option value="{{ $promo->id }}">{{ $promo->promo_code }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-4">
                                <div class="mb-3">
                                    <label class="form-label">Keyword</label>
                                    <input type="text" class="form-control" id="keyword" placeholder="Search...">
                                </div>
                            </div>

                            <div class="col-4">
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
                            <table id="tbl_active_membership_list" class="table table-striped table-bordered" cellspacing="0" width="100%">
                                <thead>
                                    <!--<tr>
                                        <th >Member ID</th>
                                        <th style="width: 5%;"></th>
                                        <th style="width: 10%;">Account No</th>
                                        <th style="width: 20%;">Name</th>
                                        <th style="width: 20%;">Card</th>
                                        <th style="width: 10%;">Receipt</th>
                                        <th style="width: 20%;">Remarks</th>
                                        <th style="width: 10%;">Action</th>
                                    </tr>-->
                                    <tr>
                                        <th >Member ID</th>
                                        <th style="width: 5%;"></th>
                                        <th style="width: 10%;">Account No</th>
                                        <th style="width: 20%;">Name</th>
                                        <th style="width: 10%;">Card</th>
                                        <th style="width: 10%;">Receipt</th>
                                        <th style="width: 10%;">Remarks</th>
                                        <th style="width: 20%;">Total Earned Points</th>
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
</div>
@endsection
