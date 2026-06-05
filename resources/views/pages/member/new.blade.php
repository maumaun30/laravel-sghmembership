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
            <h4 class="page-title">New Member</h4>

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
                                        <div class="mb-3" id="div_account_no">
                                            <label for="account_no" class="form-label">Account No</label>
                                            <input type="text" class="form-control" id="account_no" name="account_no" placeholder="[Auto-Generated]" readonly style="background-color: #e5e5e5;">

                                            <div class="invalid-feedback" id="error-account_no"></div>   
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_fname" class="form-label"><span style="color:red;">*</span>First Name</label>
                                            <input type="text" class="form-control validate[required]" id="member_fname" name="member_fname" placeholder="">

                                            <div class="invalid-feedback" id="error-member_fname"></div>   
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_mname" class="form-label">Middle Name (Optional)</label>
                                            <input type="text" class="form-control" id="member_mname" name="member_mname" placeholder="">
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_lname" class="form-label"><span style="color:red;">*</span>Last Name</label>
                                            <input type="text" class="form-control validate[required]" id="member_lname" name="member_lname" placeholder="">

                                            <div class="invalid-feedback" id="error-member_lname"></div>   
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_address" class="form-label">Address (Optional)</label>
                                            <textarea class="form-control" id="member_address" name="member_address"></textarea>

                                            <div class="invalid-feedback" id="error-member_address"></div>   
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_email" class="form-label"><span style="color:red;">*</span>Email</label>
                                            <input type="text" class="form-control validate[required]" id="member_email" name="member_email" placeholder="A valid and active email address must be provided.">

                                            <div class="invalid-feedback" id="error-member_email"></div>   
                                        </div>

                                        <div class="mb-3">
                                            <label for="member_contactno" class="form-label"><span style="color:red;">*</span>Contact No.</label>
                                            <input type="text" class="form-control validate[required]" id="member_contactno" name="member_contactno" placeholder="">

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

                                    </div>
                                    <div class="col-md-6 ps-4 border-start">
                                        
                                        <div class="mb-3">
                                            <label for="card_id" class="form-label"><span style="color:red;">*</span>Card</label>
                                            <select class="form-control" id="card_id" name="card_id">
                                                <option value="">-Select-</option>
                                                @foreach($cards as $card)
                                                <option value="{{ $card->id }}">{{ $card->promo_code }}</option>
                                                @endforeach
                                            </select>

                                            <div class="invalid-feedback" id="error-card_id"></div>   
                                        </div>

                                        <div class="mb-3" id="div_card_desc"></div>

                                        <div class="mb-3">
                                            <label for="card_amount" class="form-label"><span style="color:red;">*</span>Amount</label>
                                            <input type="text" class="form-control" id="card_amount" name="card_amount" placeholder="">

                                            <div class="invalid-feedback" id="error-card_amount"></div>   
                                        </div>




                                        <div class="text-end">
                                            <button type="button" class="btn btn-success mt-2 ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l" id="btn_save"><i class="mdi mdi-content-save"></i> Add Member</button>
                                        </div>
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
