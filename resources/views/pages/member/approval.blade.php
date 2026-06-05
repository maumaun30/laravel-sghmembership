@extends('layouts.default')

@section('content')
@php use Carbon\Carbon; @endphp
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
            <h4 class="page-title">Approval Queue</h4>

        </div>
    </div>
</div>
<!-- end page title -->

<div class="row">
    <div class="col-12">
        <div class="board">
            <div class="tasks" style="width: 22rem !important;" data-plugin="dragula" data-containers='["task-list-one", "task-list-two", "task-list-three", "task-list-four"]'>

                <h5 class="mt-0 task-header text-uppercase">Mobile App 
                @if($mobiles->isEmpty())  

                (0)

                @else 

                ({{ $mobiles[0]->total_count }})

                @endif
                </h5>

                <div id="task-list-one" class="task-list-items">

                    @foreach($mobiles as $mobile)
                    <!-- Task Item -->
                    <div class="card mb-0 member-{{ $mobile->id }}">
                        <div class="card-body p-3">
                            <small class="float-end text-muted">@php $date = Carbon::parse($mobile->created_at) @endphp {{ $date->format('F j, Y') }}</small>
                            <span class="badge bg-secondary">{{ $mobile->member_promo_code }}</span>

                            <h5 class="mt-2 mb-2">
                                <a href="javascript:void(0);"  class="text-body btn_member_view" data-memberid="{{ $mobile->member_promo_id }}">{{ $mobile->member_fname }} {{ $mobile->member_lname }}</a>
                            </h5>

                            <div class="dropdown float-end">
                                <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical font-18"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <!-- item-->
                                    <a href="edit-member?m={{$mobile->encrypted_member_promo_id}}" class="dropdown-item"><i class="mdi mdi-pencil me-1"></i>Edit</a>
                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item btn_remove_member" data-memberid="{{ $mobile->id }}"><i class="mdi mdi-delete me-1"></i>Delete</a>
                                    <!-- item-->
                                    <a href="view-member?m={{$mobile->encrypted_member_promo_id}}" class="dropdown-item"><i class="mdi mdi-account-search me-1"></i>Approve</a>

                                </div>
                            </div>

                            <p class="mb-0">
                                
                            </p>
                        </div> <!-- end card-body -->
                    </div>
                    <!-- Task Item End -->
                    @endforeach

                </div> <!-- end company-list-1-->
            </div>

            <div class="tasks" style="width: 22rem !important;">
                <h5 class="mt-0 task-header text-uppercase">Website 
                @if($websites->isEmpty())  

                (0)
                
                @else 

                ({{ $websites[0]->total_count }})

                @endif
                </h5>

                <div id="task-list-two" class="task-list-items">

                    @foreach($websites as $web)
                    <!-- Task Item -->
                    <div class="card mb-0 member-{{ $web->id }}">
                        <div class="card-body p-3">
                            <small class="float-end text-muted">@php $date = Carbon::parse($web->created_at) @endphp {{ $date->format('F j, Y') }}</small>
                            <span class="badge bg-secondary">{{ $web->member_promo_code }}</span>

                            <h5 class="mt-2 mb-2">
                                <a href="javascript:void(0);"  class="text-body btn_member_view" data-memberid="{{ $web->member_promo_id }}">{{ $web->member_fname }} {{ $web->member_lname }}</a>
                            </h5>

                            <div class="dropdown float-end">
                                <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical font-18"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <!-- item-->
                                    <a href="edit-member?m={{$web->encrypted_member_promo_id}}" class="dropdown-item"><i class="mdi mdi-pencil me-1"></i>Edit</a>
                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item btn_remove_member" data-memberid="{{ $web->id }}"><i class="mdi mdi-delete me-1"></i>Delete</a>
                                    <!-- item-->
                                    <a href="view-member?m={{$web->encrypted_member_promo_id}}" class="dropdown-item"><i class="mdi mdi-account-search me-1"></i>Approve</a>

                                </div>
                            </div>

                            <p class="mb-0">
                                
                            </p>
                        </div> <!-- end card-body -->
                    </div>
                    <!-- Task Item End -->
                    @endforeach

                </div> <!-- end company-list-2-->
            </div>


            <div class="tasks" style="width: 22rem !important;">
                <h5 class="mt-0 task-header text-uppercase">Referral 
                
                @if($referrals->isEmpty())  

                (0)
                
                @else 

                ({{ $referrals[0]->total_count }})

                @endif
                </h5>
                <div id="task-list-three" class="task-list-items">

                    @foreach($referrals as $ref)
                    <!-- Task Item -->
                    <div class="card mb-0 member-{{ $ref->id }}">
                        <div class="card-body p-3">
                            <small class="float-end text-muted">@php $date = Carbon::parse($ref->created_at) @endphp {{ $date->format('F j, Y') }}</small>
                            <span class="badge bg-danger">{{ $ref->member_promo_code }}</span>

                            <h5 class="mt-2 mb-2">
                                <a href="javascript:void(0);"  class="text-body btn_member_view" data-memberid="{{ $ref->member_promo_id }}">{{ $ref->member_fname }} {{ $ref->member_lname }}</a>
                            </h5>

                            <div class="dropdown float-end">
                                <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical font-18"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <!-- item-->
                                    <a href="edit-member?m={{$ref->encrypted_member_promo_id}}" class="dropdown-item"><i class="mdi mdi-pencil me-1"></i>Edit</a>
                                    <!-- item-->
                                    <a href="javascript:void(0);" class="dropdown-item btn_remove_member" data-memberid="{{ $ref->id }}"><i class="mdi mdi-delete me-1"></i>Delete</a>
                                    <!-- item-->
                                    <a href="view-member?m={{$ref->encrypted_member_promo_id}}" class="dropdown-item"><i class="mdi mdi-account-search me-1"></i>Approve</a>

                                </div>
                            </div>

                            <p class="mb-0">
                               
                                <small>Referred by : </small><span class="align-middle">{{ $ref->referral_fname }} {{ $ref->referral_lname }}</span>
                         
                            </p>
                        </div> <!-- end card-body -->
                    </div>
                    <!-- Task Item End -->
                    @endforeach

                </div> <!-- end company-list-3-->
            </div>

            <div class="tasks" style="width: 22rem !important;">
                <h5 class="mt-0 task-header text-uppercase">Paid 
                
                @if($paids->isEmpty())  

                (0)
                
                @else 

                ({{ $paids[0]->total_count }})

                @endif
                </h5>
                <div id="task-list-three" class="task-list-items">

                    @foreach($paids as $paid)
                    <!-- Task Item -->
                    <div class="card mb-0 member-{{ $paid->id }}">
                        <div class="card-body p-3">
                            <small  class="float-end text-muted">@php $date = Carbon::parse($paid->created_at) @endphp {{ $date->format('F j, Y') }}</small>
                            <span class="badge bg-danger">{{ $paid->member_promo_code }}</span>

                            <h5 class="mt-2 mb-2">
                                <a href="javascript:void(0);"  class="text-body btn_member_view" data-memberid="{{ $paid->member_promo_id }}">{{ $paid->member_fname }} {{ $paid->member_lname }}</a>
                            </h5>

                            <div class="dropdown float-end">
                                <a href="#" class="dropdown-toggle text-muted arrow-none" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="mdi mdi-dots-vertical font-18"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <!-- item-->
                                    <a href="edit-member?m={{$paid->encrypted_member_promo_id}}" class="dropdown-item"><i class="mdi mdi-pencil me-1"></i>Edit</a>

                                    <!-- item-->
                                    <a href="javascript:void(0);" data-id="{{ $paid->encrypted_member_promo_id }}" class="dropdown-item btn_approve_paid"><i class="mdi mdi-account-search me-1"></i>Approve</a>

                                </div>
                            </div>

                            <p class="mb-0">
                                
                                @if($paid->added_by_referral_id == '34')
                                <small>Signed up using the website</small>
                                @else
                                <small>Referred by : </small><span class="align-middle">{{ $paid->referral_fname }} {{ $paid->referral_lname }}</span>
                                @endif

                                
                                
                                
                            </p>
                            <p class="mb-0 mt-3" style="display : none;">
                                <small>Payment Method : <b>{{ $paid->payment_method }}</b></small>
                            </p>
                            <p class="mb-0 mt-2" style="display : none;">
                                <small>Merchant Ref ID : <b>{{ $paid->merchant_reference_id }}</b></small>
                            </p>
                            <p class="mb-0 mt-2" style="display : none;">
                                <small>Transaction Ref ID : <b>{{ $paid->transaction_reference_id }}</b></small>
                            </p>

                        </div> <!-- end card-body -->
                    </div>
                    <!-- Task Item End -->
                    @endforeach

                </div> <!-- end company-list-3-->
            </div>

        </div> <!-- end .board-->
    </div> <!-- end col -->
</div>
<!-- end row-->
<div id="modal_confirmation" class="modal fade" tabindex="-1" role="dialog" data-bs-backdrop="static"><!--modal-->
    <div class="modal-dialog modal-md">
        <div class="modal-content"><!--content-->
            <div class="modal-header">
                <h4 class="modal-title"><span id="modal_mode"> </span>Confirm Deletion</h4>

            </div>

            <div class="modal-body">
                <p id="modal-body-message">Are you sure you want to delete this record? This can't be undone once you delete.</p>
            </div>

            <div class="modal-footer">
                <button id="btn_yes" type="button" class="btn btn-danger" data-dismiss="modal">Yes</button>
                <button id="btn_close" type="button" class="btn btn-default" data-bs-dismiss="modal">No</button>
            </div>
        </div><!--content-->
    </div>
</div><!---modal-->

<div id="modal_member_info" class="modal fade" tabindex="-1" role="dialog" data-bs-backdrop="static"><!--modal-->
    <div class="modal-dialog modal-md">
        <div class="modal-content"><!--content-->
            <div class="modal-header">
                <h4 class="modal-title"><span id="modal_mode"> </span>Member's Details</h4>

            </div>

            <div class="modal-body">
                <p >
                    Member's Name : <span id="span-member-name" style="font-weight: 600;"></span>
                </p>
                <p >
                    Email Address : <span id="span-member-email" style="font-weight: 600;"></span>
                </p>
                <p >
                    Contact No : <span id="span-member-contact" style="font-weight: 600;"></span>
                </p>
                <p >
                    Membership Card : <span id="span-membership-card" style="font-weight: 600;"></span>
                </p>
                <p >
                    Member's Name : <span id="span-membership-amount" style="font-weight: 600;"></span>
                </p>
                <br>
                <p class="paymentonline">
                    Payment Method : <span id="span-payment-method" style="font-weight: 600;"></span>
                </p>
                <p class="paymentonline">
                    Merchant Reference ID : <span id="span-payment-merchant" style="font-weight: 600;"></span>
                </p>
                <p class="paymentonline">
                    Transaction Reference ID : <span id="span-payment-transaction" style="font-weight: 600;"></span>
                </p>
            </div>

            <div class="modal-footer">
                <button id="btn_close" type="button" class="btn btn-default" data-bs-dismiss="modal">Close</button>
            </div>
        </div><!--content-->
    </div>
</div><!---modal-->
@endsection
