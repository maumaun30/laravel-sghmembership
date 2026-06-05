@extends('layouts.mobile')

@section('content')  
    <main class="container relative min-h-screen bg-b50 dark:bg-n50">
      <img src="assets/mobile/images/top-bg-shape.png" alt="" class="absolute -top-28 left-0 right-0"/>
      <div class="relative z-10 px-6 pb-8 pt-6">
        <div class="flex items-center justify-start">
          <a class="flex items-center justify-center rounded-full bg-white p-2" href="welcome">
            <i class="ph ph-caret-left text-p1"></i>
          </a>
          <h1 class="w-full pr-8 text-center text-3xl font-bold text-white">
            Sign Up
          </h1>
        </div>
        <div class="pt-20">
          <p class="text-sm text-n400 dark:text-n500">
            Create your account now to access personalized features and start
            your journey with us today!
          </p>
          <form class="flex flex-col gap-4 pt-7" id="membershipForm">
            <div class="w-full">
              <p class="pb-2 text-sm font-semibold dark:text-white">First Name</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <input type="text" id="member_fname" name="member_fname" placeholder="Enter first name" class="placeholder:text-border-n400 w-full bg-transparent outline-none"/>
              </div>
              <div class="invalid-feedback" id="error-member_fname" style="color : red;"></div> 
            </div>
            <div class="w-full">
              <p class="pb-2 text-sm font-semibold dark:text-white">Last Name</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <input type="text" id="member_lname" name="member_lname" placeholder="Enter last name" class="placeholder:text-border-n400 w-full bg-transparent outline-none"/>
              </div>
              <div class="invalid-feedback" id="error-member_lname" style="color : red;"></div> 
            </div>
            <div class="w-full">
              <p class="pb-2 text-sm font-semibold dark:text-white">Email</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <input type="text" id="member_email" name="member_email" placeholder="Enter email address" class="placeholder:text-border-n400 w-full bg-transparent outline-none"/>
              </div>
              <div class="invalid-feedback" id="error-member_email" style="color : red;"></div> 
            </div>
            <div class="w-full">
              <p class="pb-2 text-sm font-semibold dark:text-white">Contact No</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <input type="text" id="member_contactno" name="member_contactno" placeholder="Enter contact no" class="placeholder:text-border-n400 w-full bg-transparent outline-none"/>
              </div>
              <div class="invalid-feedback" id="error-member_contactno" style="color : red;"></div> 
            </div>

            <div class="w-full">
              <p class="pb-2 text-sm font-semibold dark:text-white">Country</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <select class="form-select placeholder:text-border-n400 w-full bg-transparent outline-none" id="country_id" name="country_id">
                    <option value="">-Select-</option>
                    @foreach($countries as $country)
      
                      <option value="{{ $country->id }}">{{ $country->name }}</option>
                    @endforeach
                </select>
               
              </div>
               <div class="invalid-feedback" id="error-country_id"></div> 
            </div>
            <div class="w-full">
              <p class="pb-2 text-sm font-semibold dark:text-white">Province</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <select class="form-select placeholder:text-border-n400 w-full bg-transparent outline-none" id="province_id" name="province_id">
                    <option value="">-Select-</option>

                </select>
                
              </div>
              <div class="invalid-feedback" id="error-province_id" style="color : red;"></div> 
            </div>
            <div class="w-full">
              <p class="pb-2 text-sm font-semibold dark:text-white">City</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <select class="form-select placeholder:text-border-n400 w-full bg-transparent outline-none" id="city_id" name="city_id">
                    <option value="">-Select-</option>

                </select>
                
              </div>
              <div class="invalid-feedback" id="error-city_id" style="color : red;"></div> 
            </div>
            <div class="w-full">
              <p class="pb-2 text-sm font-semibold dark:text-white">ZIP Code</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <input class="form-control placeholder:text-border-n400 w-full bg-transparent outline-none" type="text" placeholder="ZIP Code" id="zip_code" name="zip_code" >
                            

              </div>
              <div class="invalid-feedback" id="error-zip_code" style="color : red;"></div> 
            </div>
            <div class="w-full ">
              <p class="pb-2 text-sm font-semibold dark:text-white">Address Line</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <textarea  placeholder="Enter address" id="member_address" name="member_address" class="placeholder:text-border-n400 w-full bg-transparent outline-none"/></textarea>
              </div>
              <div class="invalid-feedback" id="error-member_address" style="color : red;"></div> 
            </div>


            <div class="w-full mt-5">
              <p class="pb-2 text-sm font-semibold dark:text-white">Membership Card</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <select class="form-select placeholder:text-border-n400 w-full bg-transparent outline-none" name="card_id" id="card_id">                                           

                  <option value="">-- Select a Card --</option>
                  @foreach($cards as $promo)
                  <option value="{{ $promo->id }}">{{ $promo->promo_code }}</option>
                  @endforeach
                </select>
                

              </div>
              <div class="invalid-feedback" id="error-card_id" style="color : red;"></div>
            </div>
            <div class="w-full">
              <p class="pb-2 text-sm font-semibold dark:text-white">Amount</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <input class="form-control placeholder:text-border-n400 w-full bg-transparent outline-none" type="text" name="card_amount" id="card_amount" readonly>
                            
              </div>
              <div class="invalid-feedback" id="error-card_amount" style="color : red;"></div> 
            </div>
            <div class="w-full">
              <p class="pb-2 text-sm font-semibold dark:text-white">Validity</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <input class="form-control placeholder:text-border-n400 w-full bg-transparent outline-none" type="text" name="validity" id="validity"  readonly>
              </div>
            </div>




          </form>
          <div class="pt-12">


            <button id="btn_register" class="block w-full rounded-xl bg-p1 py-3 text-center font-semibold text-white ladda-button" data-style="expand-right" type="button"> Continue to payment </button>




            <div class="pt-4 text-center text-sm font-semibold text-n400 dark:text-n500">
              Already have an account?
              <a href="m-auth" class="text-p1">Sign In</a> here
            </div>
          </div>
        </div>
      </div>
    </main>



@endsection