@extends('layouts.default')

@section('content')

<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box">
            <h4 class="page-title">Dashboard</h4>
        </div>
    </div>
</div>

<!-- Year Selection -->
<div class="row mb-4" >
    <div class="col-md-3">
        <label for="s_year" class="form-label fw-bold">Select Year:</label>
        <select class="form-select" name="s_year" id="s_year">
            <option value="" selected disabled>Select Year</option>
            @foreach($allyears as $allyear)
                <option value="{{ $allyear->allyears }}" 
                    @selected((int) date('Y') === (int) $allyear->allyears)>
                    {{ $allyear->allyears }}
                </option>
            @endforeach
        </select>        
    </div>
</div>



<div class="row mb-4" id="div_membership_stat" style="display: block;">
    <div class="col-12">
        <div class="card" >
            <div class="card-body">
                <div class="d-flex card-header justify-content-between align-items-center mb-3">
                    <h4 class="header-title">
                         <span class="selected_year"></span> Total Sales 
                        <span id="span_grand_total"></span>
                    </h4>
                </div>

                <!-- Color Labels / Legend -->
                <div class="p-2 mb-3" id="chart-legend-membership" style="display:flex; flex-wrap:wrap; gap:10px;"></div>
                <div class="chart">
                    <canvas id="barChartMembership" style="height:230px"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@can('get-membership-stats')
<script>
    $('#div_membership_stat').css('display','block');
</script>
@endcan


<!-- Total Sales Chart -->
<div class="row mb-4" >

    <div class="col-6" id="div_sales_report" style="display: block;">
        <div class="card" >
            <div class="card-body">
                <div class="d-flex card-header justify-content-between align-items-center mb-3">
                    <h4 class="header-title">
                        <span class="selected_year"></span> Total Sales 
                        <span id="span_grand_total"></span>
                    </h4>
                </div>

                <!-- Color Labels / Legend -->
                <div class="p-2 mb-3" id="chart-legend" style="display:flex; gap:10px;">
                    <span class="badge" style="background-color: rgba(255,99,132,0.7);">Previous Year</span>
                    <span class="badge" style="background-color: rgba(60,141,188,0.9);">Current Year</span>
                </div>

                <div class="chart">
                    <canvas id="barChart" style="height:230px"></canvas>
                </div>
            </div>
        </div>
    </div>
    @can('get-sales-report')
    <script>
        $('#div_sales_report').css('display','block');
    </script>
    @endcan


    <div class="col-6" id="div_top_report" style="display: block;">
        <div class="card" >
            <div class="card-body">
                <div class="d-flex card-header justify-content-between align-items-center mb-3">
                    <h4 class="header-title">
                        Top 10 Referrals for {{ \Carbon\Carbon::now()->format('F Y') }} 
                    </h4>
                </div>

                <!-- Color Labels / Legend -->
                <div class="p-2 mb-3" id="chart-legend" style="display:flex; gap:10px;">
                    <span class="badge" style="background-color: rgba(75,192,192,0.9);">Total Monthly Points</span>
                    <span class="badge" style="background-color: rgba(255,159,64,0.9);">Total Current Points</span>
                    <span class="badge" style="background-color: rgba(54,162,235,0.9);">Total Referral Points</span>   
                </div>

                <div class="chart">
                    <canvas id="barChartPoints" style="height:230px"></canvas>
                </div>
            </div>
        </div>
    </div>
    @can('get-top-referrals')
    <script>
        $('#div_top_report').css('display','block');
    </script>
    @endcan
</div>









@endsection
