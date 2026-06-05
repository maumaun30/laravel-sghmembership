@if (!isset($details->first()->promo->promo_amount) || empty($details->first()->promo->promo_amount)) 

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <div class="clearfix">
                    <div class="float-start mb-3">
                        <input type="hidden" id="card_id" value="{{ $details->first()->promo->id ?? '' }}">
                        <h4 class="m-0 d-print-none ">{{ $details->first()->promo->promo_code ?? '' }}</h4>
                        <p class="text-muted font-13 "></p>
  
                    </div>
                    <div class="float-end">

                         <a href="privilege-types" class="btn btn-primary" style="margin-bottom:15px;"><i class="fa fa-plus" ></i> Add Category</a>  
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 20px;">Category</th>
                                        <th style="width: 30px;">Privilege</th>
                                        <th style="width: 20px;">Number of Usage</th>
                                        <th style="width: 20px;">Designated Access</th>
                                        <th style="width: 10px; text-align: center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="5" style="text-align: center;">No available record.</td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div> <!-- end col -->
                </div>
                <!-- end row -->



                <div class="d-print-none mt-4">
                    <div class="text-end">
                        <a href="javascript: void(0);" class="btn btn-info" id="btn_back" type="button">Back</a>
                    </div>
                </div>
                <!-- end buttons -->

            </div> <!-- end card-body-->
        </div> <!-- end card -->
    </div> <!-- end col-->
</div>
@else
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <div class="clearfix">
                    <div class="float-start mb-3">
                        <input type="hidden" id="card_id" value="{{ $details->first()->promo->id ?? '' }}">
                        <h4 class="m-0 d-print-none ">{{ $details->first()->promo->promo_code ?? '' }}</h4>
                        <p class="text-muted font-13 ">{{ number_format($details->first()->promo->promo_amount,2) ?? '' }}</p>
  
                    </div>
                    <div class="float-end">

                         <button id="btn_add_privilege" type="button" class="btn btn-primary" style="margin-bottom:15px;"><i class="fa fa-plus"></i> Add Privilege</button>   
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="table-responsive">
                            
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 20px;">Category</th>
                                        <th style="width: 30px;">Privilege</th>
                                        <th style="width: 20px;">Number of Usage</th>
                                        <th style="width: 20px;">Designated Access</th>
                                        <th style="width: 10px; text-align: center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    

                                    @php $previousTypeId = null; @endphp

                                    @foreach($details as $item)
                                        @if(!empty($item->access))
                                        <tr>
                                            <td>
                                                @if($item->top_id !== $previousTypeId)
                                                    {{ $item->typeOfPrivilege->type_of_privilege }}
                                                    @php $previousTypeId = $item->top_id; @endphp
                                                @endif
                                            </td>
                                            <td>{{ strip_tags($item->lop_description) }}</td>
                                            <td>
                                                @switch($item->is_once_used)
                                                    @case(1) one-time use @break
                                                    @case(2) unlimited @break
                                                    @case(3) {{ $item->number_of_usage }} @break
                                                    @case(4) once a day @break
                                                    @case(5) one-time use per outlet @break
                                                    @case(6) once a day per outlet @break
                                                    @default <span class="text-danger">Please contact MIS Department.</span>
                                                @endswitch
                                            </td>
                                            <td>
                                                
                                                @forelse($item->access as $da)
                                                    {{ $loop->iteration }}. {{ $da->role->name ?? 'Unknown Role' }} <br>
                                                @empty
                                                    <em>No Access Assigned</em>
                                                @endforelse
                                                
                                            </td>
                                            <td class="table-action" style="text-align: center;">
                                                <a href="javascript: void(0);" class="action-icon btn_edit_privilege" data-id="{{ $item->id }}"> <i class="mdi mdi-pencil"></i></a>
                                                <a href="javascript: void(0);" class="action-icon btn_delete_privilege" data-id="{{ $item->id }}"> <i class="mdi mdi-delete"></i></a>
                                            </td>
                                        </tr>
                                        @endif
                                    @endforeach

                                    
                                </tbody>
                            </table>
                        </div> <!-- end table-responsive-->
                    </div> <!-- end col -->
                </div>
                <!-- end row -->



                <div class="d-print-none mt-4">
                    <div class="text-end">
                        <a href="javascript: void(0);" class="btn btn-info" id="btn_back" type="button">Back</a>
                    </div>
                </div>
                <!-- end buttons -->

            </div> <!-- end card-body-->
        </div> <!-- end card -->
    </div> <!-- end col-->
</div>
@endif
<!-- end row -->
