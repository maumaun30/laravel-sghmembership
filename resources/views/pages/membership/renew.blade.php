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
            <h4 class="page-title">Renew Membership</h4>

        </div>
    </div>
</div>
<div id="div_list">
    <div class="row" >
        <div class="col-xl-12 col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="tab-content">

                        <div class="tab-pane active show" id="settings" role="tabpanel">
                            <form id="frm_member">
                                <div class="row">
                                    <div class="col-md-6"><h5 class="mb-4 text-uppercase"><i class="mdi mdi-account-circle me-1"></i> Personal Info</h5></div>
                                    <div class="col-md-6"><h5 class="mb-4 text-uppercase"><i class="mdi mdi-cards me-1"></i> Card Info</h5></div>
                                </div>
                                <div class="row">
                                    
                                    <div class="col-md-6 pe-4">

                                        <div class="mb-3" style="display: none;">
                                            <label for="member_promo_id" class="form-label">Member Promo ID</label>
                                            <input type="text" class="form-control" id="member_promo_id" name="member_promo_id" placeholder="Member Promo ID" readonly value="{{ $member_promo_id }}">

                                            <div class="invalid-feedback" id="error-member_promo_id"></div>   
                                        </div>

                                        <div class="mb-3" style="display: none;">
                                            <label for="new_member_promo_id" class="form-label">New Member Promo ID</label>
                                            <input type="text" class="form-control" id="new_member_promo_id" name="new_member_promo_id" placeholder="Member Promo ID" readonly value="{{ $new_member_promo_id }}">

                                            <div class="invalid-feedback" id="error-new_member_promo_id"></div>   
                                        </div>

                                        <div class="mb-3" style="display: none;">
                                            <label for="old_member_promo_id" class="form-label">Old Member Promo ID</label>
                                            <input type="text" class="form-control" id="old_member_promo_id" name="old_member_promo_id" placeholder="Member Promo ID" readonly value="{{ $old_member_promo_id }}">

                                            <div class="invalid-feedback" id="error-old_member_promo_id"></div>   
                                        </div>


                                        <div class="mb-3" style="display: none;">
                                            <label for="member_id" class="form-label">Member ID</label>
                                            <input type="text" class="form-control" id="member_id" name="member_id" placeholder="Member Promo ID" readonly value="{{ $info[0]->member_id }}">

                                            <div class="invalid-feedback" id="error-member_id"></div>   
                                        </div>

                                        

                                        <div class="mb-3" id="div_account_no">
                                            <label for="account_no" class="form-label">Account No</label>
                                            <input type="text" class="form-control" id="account_no" name="account_no" placeholder="[Auto-Generated]" readonly value="{{ $info[0]->account_no }}">

                                            <div class="invalid-feedback" id="error-account_no"></div>   
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_fname" class="form-label"><span style="color:red;">*</span>First Name</label>
                                            <input type="text" class="form-control validate[required]" id="member_fname" name="member_fname" placeholder="" value="{{ $info[0]->member_fname }}">

                                            <div class="invalid-feedback" id="error-member_fname"></div>   
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_mname" class="form-label">Middle Name (Optional)</label>
                                            <input type="text" class="form-control" id="member_mname" name="member_mname" placeholder="" value="{{ $info[0]->member_mname }}">
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_lname" class="form-label"><span style="color:red;">*</span>Last Name</label>
                                            <input type="text" class="form-control validate[required]" id="member_lname" name="member_lname" placeholder="" value="{{ $info[0]->member_lname }}">

                                            <div class="invalid-feedback" id="error-member_lname"></div>   
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_address" class="form-label">Address</label>
                                            <textarea class="form-control" id="member_address" name="member_address">{{ $info[0]->member_address }}</textarea>

                                            <div class="invalid-feedback" id="error-member_address"></div>   
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_email" class="form-label"><span style="color:red;">*</span>Email</label>
                                            <input type="text" class="form-control validate[required]" id="member_email" name="member_email" placeholder="Please provide an active email address " value="{{ $info[0]->member_email }}">

                                            <div class="invalid-feedback" id="error-member_email"></div>   
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_contactno" class="form-label"><span style="color:red;">*</span>Contact No.</label>
                                            <input type="text" class="form-control validate[required]" id="member_contactno" name="member_contactno" placeholder="" value="{{ $info[0]->member_contactno }}">

                                            <div class="invalid-feedback" id="error-member_contactno"></div>   
                                        </div>

                                        <div class="mb-3" style="display: none;">
                                            <label for="type_of_privilege" class="form-label">Photo</label>
                                            <div class="input-group">
                                                <div class="" style="border:1px solid black;height: 142px;width: 150px;vertical-align: middle;">
                                                    <div id="div_img_user" style="position:relative;">
                                                        <img name="member_photo" src="assets/images/default/default-user.png" style="object-fit: fill; !important; height: 140px;width: 100%;" />
                                                        <input type="file" name="file_upload_photo[]" class="hidden d-none">
                                                    </div>

                                                    <div id="div_img_loader_user" style="display: none; margin-top: -100px;">
                                                        <img name="img_loader" src="assets/images/loader/ajax-loader-sm.gif" style="display: block;margin:40% auto auto auto; " />
                                                    </div>
                                                </div>

                                                
                                            </div>
                                        </div>                            

                                        <div class="mb-3" style="margin-top: -15px; display: none;">
                                            <button type="button" id="btn_browse_photo" class="btn btn-green "  style="margin-left : 1%;text-transform: capitalize;font-family: Tahoma, Georgia, Serif; border: 1px solid black;">Browse Photo</button>
                                        </div> 

                                        <h5 class="mt-5 mb-4 text-uppercase"><i class="mdi mdi-lock me-1"></i> Login Credential</h5>
                                        
                                        <div class="mb-3 update_user">
                                            <label for="member_username" class="form-label">Username</label>
                                            <input type="text" class="form-control validate[required]" id="member_username" name="member_username" placeholder="[Auto-Generated]"  value="{{ $info[0]->member_username }}">

                                            <div class="invalid-feedback" id="error-member_username"></div>   
                                        </div>

                                        <div class="mb-3 update_user">
                                            <label for="memberpassword" class="form-label">Password  <span style="font-size: 12px; font-style: italic; color : red;"> ( Note : Leave blank if you don't want to change the password )</span></label>
                                            <input type="password" class="form-control" id="memberpassword" name="memberpassword" placeholder="" >
                                        </div>

                                        <div class="mb-3 update_user">
                                            <label for="c_memberpassword" class="form-label">Confirm Password  <span style="font-size: 12px; font-style: italic; color : red;"> ( Note : Leave blank if you don't want to change the password )</span></label>
                                            <input type="password" class="form-control" id="c_memberpassword" name="c_memberpassword" placeholder="" >
                                        </div>


                                        <h5 class="mt-5 mb-4 text-uppercase"><i class="mdi mdi-account-circle me-1"></i> Referral</h5>
                                        
                                        <div class="mb-3 update_user">
                                            <label for="member_username" class="form-label">Referred By</label>
                                            <input type="hidden" class="form-control validate[required]" id="referral_id" name="referral_id"   value="{{ $info[0]->added_by_referral_id }}">
                                            <input type="text" class="form-control validate[required]" id="referral_code" name="referral_code"   value="{{ $info[0]->referral_code }}" readonly="">

                                            <div class="invalid-feedback" id="error-member_username"></div>   
                                        </div>

                                    </div>
                                    <div class="col-md-6 ps-4 border-start">
                                        
                                        <div class="mb-3">
                                            <label for="card_id" class="form-label"><span style="color:red;">*</span>Card <span id="s_note" style="font-size: 10px; color : red; font-style: italic;"></span></label>
                                            <select class="form-control" id="card_id" name="card_id">
                                                <option value="">-Select-</option>
                                                @foreach($cards as $card)
                                                <option value="{{ $card->id }}" {{ $info[0]->promo_id == $card->id ? 'selected' : '' }} >{{ $card->promo_code }}</option>
                                                @endforeach
                                            </select>

                                            <div class="invalid-feedback" id="error-card_id"></div>   
                                        </div>

                                        <div class="mb-3" id="div_card_desc"></div>

                                        <div class="mb-3">
                                            <label for="card_amount" class="form-label"><span style="color:red;">*</span>Amount</label>
                                            <input type="text" class="form-control" id="card_amount" name="card_amount" placeholder="" value="{{ $info[0]->member_promo_amount }}">

                                            <div class="invalid-feedback" id="error-card_amount"></div>   
                                        </div>



                                        @if($old_member_promo_id == $new_member_promo_id)
                                        <div class="text-end">
                                            <button type="button" class="btn btn-success mt-2 ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l" id="btn_renew"><i class="mdi mdi-autorenew"></i> Renew Membership</button>
                                        </div>
                                        @else
                                        <div class="text-end">
                                            <a href="edit-view-member?m={{ $encrypted_new_member_promo_id }}" class="btn btn-success mt-2 ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l" ><i class="mdi mdi-autorenew"></i> Renewal is pending. Proceed to payment</a>
                                        </div>
                                        @endif


                                    </div> <!-- end col -->
                                </div> <!-- end row -->

                                
                            </form>
                        </div>
                        <!-- end settings content-->

                    </div> <!-- end tab-content -->
                </div> <!-- end card body -->
            </div> <!-- end card -->
        </div>
    </div> <!-- end row-->
</div>


@endsection
