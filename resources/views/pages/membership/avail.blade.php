@php
    use Carbon\Carbon;

    $memberInfo = $details->first();

    // Arrays defined for usage tracking
    $once = [];
    $unli = [];
    $limited = [];
    $onceaday = [];
    $onceperoutlet = [];
    $onceadayperoutlet = [];

    $datetoday = date('Y-m-d');

    // Style helper (used below)
    function privilegeStyle($id, $once, $unli, $limited, $onceaday, $onceadayperoutlet, $onceperoutlet) {

        if (in_array($id, $once) || in_array($id, $limited) ) {
            return 'background-color:#EE4B2B!important; color:#FFFFFF!important;';
        }

        if (in_array($id, $onceperoutlet)) {
            return 'background-color:#05DF72!important; color:#FFFFFF!important;';
        }

        if (in_array($id, $onceadayperoutlet) ) {
            return 'background-color:#DFF2FE!important; color:#6c757d!important;';
        }

        if (in_array($id, $unli)) {
            return 'background-color:#B2BEB5!important; color:#6c757d!important;';
        }
        return '';
    }

    function privilegeHideStyle($id, $once, $limited, $onceadayperoutlet, $onceperoutlet) {
        if (in_array($id, $once) || in_array($id, $limited) || in_array($id, $onceadayperoutlet) || in_array($id, $onceperoutlet)) {
            return 'display:none !important;';
        }
        return '';
    }

    // Usage type mapping
    $usageLabels = [
        1 => 'one-time use',
        2 => 'unlimited',
        3 => null, // handled separately (number_of_usage)
        4 => 'once a day',
        5 => 'one-time use per outlet',
        6 => 'once a day per outlet',
    ];
@endphp
<style>
.box {
  position: relative;
  background: #ffffff;
  width: 100%;
}
.box-header {
  color: #444;
  display: block;
  padding: 10px;
  position: relative;
  margin-bottom: 10px;
}
.box-tools {
  position: absolute;
  right: 10px;
  top: 5px;
}
.dropzone-wrapper {
  border: 2px dashed #91b0b3;
  color: #92b0b3;
  position: relative;
  height: 150px;
}
.dropzone-desc {
  position: absolute;
  margin: 0 auto;
  left: 0;
  right: 0;
  text-align: center;
  width: 40%;
  top: 60px;
  font-size: 16px;
}
.dropzone,
.dropzone:focus {
  position: absolute;
  outline: none !important;
  width: 100%;
  height: 150px;
  cursor: pointer;
  opacity: 0;
}
.dropzone-wrapper:hover,
.dropzone-wrapper.dragover {
  background: #ecf0f5;
}
.preview-zone {
  text-align: center;
}
.preview-zone .box {
  box-shadow: none;
  border-radius: 0;
  margin-bottom: 0;
}
</style>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                {{-- Member Info --}}
                <div class="clearfix mb-3">
                    <div class="float-start">
                        
                        <input type="hidden" name="member_id" id="member_id" placeholder="member_id" value="{{ $memberInfo->memberPromo->member->id }}">
                        <h4 class="m-0 d-print-none">Account Number : {{ $memberInfo->memberPromo->member->account_no }}</h4>
                        <p class="text-muted mt-2">Name : {{ $memberInfo->memberPromo->member->member_fname }} {{ $memberInfo->memberPromo->member->member_lname }}</p>
                        <p class="text-muted">Membership Card : {{ $memberInfo->memberPromo->member_promo_code }}</p>
                        @if($memberInfo->memberPromo->id == 2114 || $memberInfo->memberPromo->id == 2115 || $memberInfo->memberPromo->id == 2116)
                           <p class="text-muted">Amount : ₱ 4,888.00</p> 
                        @else
                           <p class="text-muted">Amount : ₱ {{ number_format($memberInfo->memberPromo->member_promo_amount,2) }}</p> 
                        @endif
                        
                        
                        <p class="text-muted">Registration Date : {{ Carbon::parse($memberInfo->memberPromo->date_reg)->format('F d, Y') }}</p>
                        <p class="text-muted">Expiration Date : {{ Carbon::parse($memberInfo->memberPromo->date_exp)->format('F d, Y') }}</p>
                    </div>
                    <div class="float-end">
                        <img src="{{ $memberInfo->memberPromo->member_promo_image }}" style="height: 150px; width: auto;" class="img-fluid">
                    </div>
                </div>

                {{-- Privileges Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 10px; text-align:center;">Action</th>
                                <th style="width: 10px;">Category</th>
                                <th style="width: 10px;">Image</th>
                                <th style="width: 50px;">Privilege</th>
                                <th style="width: 10px;">Number of Usage</th>
                                <th style="width: 10px;">Date Claimed</th>
                                <th style="width: 10px;">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($claims as $claim)

                                {{-- Categorize privilege --}}
                                @switch($claim->member_is_once_used)
                                    @case('1') @php $once[] = $claim->member_lop_id; @endphp @break
                                    @case('2') @php $unli[] = $claim->member_lop_id; @endphp @break
                                    @case('3') @if ($claim->count_claimed >= 2) @php $limited[] = $claim->member_lop_id; @endphp @endif @break
                                    @case('4') @if ($claim->count_once_a_claimed > 0) @php $onceaday[] = $claim->member_lop_id; @endphp @endif @break
                                    @case('5') 
                                        @php 
                                            $roleIds = explode(',', $claim->claimed_role_ids ?? '');
                                        @endphp
                                        @if(in_array(Auth::user()->role_id, $roleIds))
                                            @php $onceperoutlet[] = $claim->member_lop_id; @endphp
                                        @endif
                                        @break
                                    @case('6') 
                                        @php 
                                            $todayRoleIds = explode(',', $claim->claimed_today_role_ids ?? '');
                                        @endphp
                                        @if(in_array(Auth::user()->role_id, $todayRoleIds))
                                            @php $onceadayperoutlet[] = $claim->member_lop_id; @endphp
                                        @endif
                                        @break
                                @endswitch

                            @endforeach



                            @php $previousTypeId = null; @endphp

                            @foreach($details as $item)

                                @if(!empty($item->access))
                                    <tr>
                                        @if($memberInfo->memberPromo->is_expired == true)
                                        <td>
                                            <a href="javascript:void(0);" 
                                               class="text-danger fw-semibold d-inline-flex align-items-center px-2 py-1 rounded hover:bg-light"
                                               title="Membership has expired."
                                               aria-label="Membership has expired."
                                               >
                                                <i class="mdi mdi-close-circle me-1"></i> Membership has expired.
                                            </a>
                                        </td>
                                        @else
                                        <td class="table-action text-center" style="width: 10px; ">
                                            <a href="javascript:void(0);" 
                                               class="text-primary fw-semibold btn_use_privilege d-inline-flex align-items-center px-2 py-1 rounded hover:bg-light"
                                               data-memberprivilegeid="{{ $item->id }}"
                                               title="Click to avail this privilege"
                                               data-description="{{ strip_tags($item->member_lop_description) }}"
                                               aria-label="Avail this privilege"

                                               style="{{ privilegeHideStyle($item->id, $once, $limited, $onceadayperoutlet, $onceperoutlet) }}"

                                               >
                                                <i class="mdi mdi-check-circle-outline me-1"></i> Avail Privilege
                                            </a>
                                        </td>
                                        @endif

                                        <td style="width: 10px;">
                                            @if($item->member_top_id !== $previousTypeId)
                                                <b>{{ $item->typeOfMemberPrivilege->member_type_of_privilege }}</b>
                                                @php $previousTypeId = $item->member_top_id; @endphp
                                            @endif
                                        </td>

                                        <td style="width: 10px; {{ privilegeStyle($item->id, $once, $unli, $limited, $onceaday, $onceadayperoutlet, $onceperoutlet) }}">
                                            <img src="{{ $item->coverMemberImage->member_privilege_photo ?? 'assets/images/default/no_available_image.jpg' }}" style="width: 50px; height : 50px;">
                                        </td>

                                        <td style="width: 50px; {{ privilegeStyle($item->id, $once, $unli, $limited, $onceaday, $onceadayperoutlet, $onceperoutlet) }}">

                                        {!! strip_tags($item->member_lop_description) !!}</td>
                                        
                                        <td style="width: 10px;{{ privilegeStyle($item->id, $once, $unli, $limited, $onceaday, $onceadayperoutlet, $onceperoutlet) }}">
                                            {{ $usageLabels[$item->member_is_once_used] ?? $item->number_of_usage ?? 'N/A' }}
                                        </td>



                                        @php
                                            $entries = $item->claims;
                                            $chunkSize = 5;
                                        @endphp
                                        
                                        <td  style="width: 10px;{{ privilegeStyle($item->id, $once, $unli, $limited, $onceaday, $onceadayperoutlet, $onceperoutlet) }}">
                                            @foreach($entries->chunk($chunkSize) as $chunkIndex => $chunk)
                                                <div class="claim-chunk {{ $chunkIndex > 0 ? 'd-none' : '' }}" data-chunk="{{ $chunkIndex }}">
                                                    @foreach($chunk as $claim)
                                                        <div class="claim-entry">
                                                            <span style="font-weight:600;">{{ $claim->user->role->name ?? 'N/A' }}</span><br>
                                                            {{ \Carbon\Carbon::parse($claim->date_claimed)->format('F j, Y g:i A') }}
                                                            <br><br>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endforeach

                                            @if($entries->count() > $chunkSize)
                                                <a href="javascript:void(0);" class="toggle-chunks text-primary fw-semibold" data-current="0">See More</a>
                                            @endif
                                        </td>
                                        <td style="width: 10px;{{ privilegeStyle($item->id, $once, $unli, $limited, $onceaday, $onceadayperoutlet, $onceperoutlet) }}">
                                            @foreach($entries->chunk($chunkSize) as $chunkIndex => $chunk)
                                                <div class="claim-chunk {{ $chunkIndex > 0 ? 'd-none' : '' }}" data-chunk="{{ $chunkIndex }}">
                                                    @foreach($chunk as $claimpts)
                                                        <div class="claim-entry">
                                                            <span style="font-weight:600;">Earned Points : {{ $claimpts->points_earned }}</span><br>
                                                            Total Amount: {{ number_format($claimpts->total_amount,2) }}<br>
                                                            Receipt : <a href="view-receipt?claimed_id={{ $claimpts->id }}" target="_blank">{{ $claimpts->receipt_no }}</a>
                                                            <br><br>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endforeach

                                            @if($entries->count() > $chunkSize)
                                                <a href="javascript:void(0);" class="toggle-chunks text-primary fw-semibold" data-current="0">See More</a>
                                            @endif
                                        </td>
                                  </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Back Button --}}
                <div class="d-print-none mt-4">
                    <div class="text-end">
                        <a href="member-directory" class="btn btn-info" >Close</a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<div id="modal_use_privilege" 
     class="modal fade" 
     tabindex="-1" 
     role="dialog" 
     aria-labelledby="modalPrivilegeLabel" 
     aria-hidden="true">
     
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg rounded-3 border-0">
            
            <!-- Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="modalPrivilegeLabel">
                    <i class="mdi mdi-alert-circle-outline me-2"></i> Confirmation
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body -->
            <div class="modal-body">
                <p class="fs-6 text-muted mb-3" id="modal-body-message">
                    Are you sure you want to avail this privilege?
                </p>

                <div class="p-3 bg-light rounded border">
                    <strong>Privilege:</strong>
                    <p id="p_desc" class="mt-3 mb-0 text-dark fw-semibold"></p>
                </div>

                <div class="mb-2 mt-3" >
                    <label for="receipt_no" class="form-label"><span style="color:red;">*</span>Receipt No</label>
                    <input type="text" class="form-control " id="receipt_no" name="receipt_no"  >  

                    <div class="invalid-feedback" id="error-receipt_no"></div>                             
                </div>

                <div class="mb-2 mt-3" >
                    <label for="total_amount" class="form-label"><span style="color:red;">*</span>Total Amount</label>
                    <input type="text" class="form-control " id="total_amount" name="total_amount"  onkeypress="return isNumberKey(event)">  

                    <div class="invalid-feedback" id="error-total_amount"></div>                             
                </div>


                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="">
                      <div class="">
                        <div class="mb-3 mt-3">
                        <label for="partner_id" class="form-label">Upload receipt with manager's signature</label>
                          <div class="form-group">
                            <label class="control-label"></label>
                            <div class="preview-zone hidden">
                              <div class="box box-solid">
                                <div class="box-header with-border">

                                  <div class="box-tools pull-right">

                                  </div>
                                </div>
                                <div class="box-body"></div>
                              </div>
                            </div>
                            <div class="dropzone-wrapper" style="margin-top: -40px;">
                              <div class="dropzone-desc">
                                <i class="glyphicon glyphicon-download-alt"></i>
                                <div>Choose an image file or drag it here.</div>
                              </div>
                              <input type="file" id="fileInput"  class=" dropzone" name="file_upload_receipt_image[]" multiple>
         
                              <div class="invalid-feedback" id="error-file_upload_receipt_image" style="margin-top : 10rem; display: block;"></div> 

                            </div>


                          </div>
                        </div>
                      </div>
                    </div>
                </form> 



                <div class="mb-3">
                    <div  style="padding-bottom: 40px;">
                        
                        <table id="tbl_preview">
                            <thead>
                                <tr>
                                    <th style="min-width: 100px"></th>
                                    <th style="min-width: 200px" class=""></th>
                                    <th style="min-width: 200px"></th>
 
                                </tr>
                            </thead>
                            <tbody>
                            
                            </tbody>
                        </table>
                    </div>                            
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer">
                <button id="btn_yes_avail" 
                        type="button" 
                        class="btn btn-success px-4 ladda-button"
                        data-style="expand-left" data-spinner-color="white" data-size="l">
                    <i class="mdi mdi-check-circle-outline me-1"></i> Yes, Avail
                </button>
                <button id="btn_close_avail" 
                        type="button" 
                        class="btn btn-outline-secondary px-4 " 
                        data-bs-dismiss="modal">
                    <i class="mdi mdi-close-circle-outline me-1"></i> Cancel
                </button>
            </div>
        </div>
    </div>
</div>