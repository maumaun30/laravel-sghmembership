@extends('layouts.mobile')

@section('content')  
    
    <meta name="mproid" content="{{ $member_promo_id }}" />
    
    @foreach($optionskeys as $optionkey)
        
        @if($optionkey['value'] == 'Instapay QR')
            @php $instapayqrvalue = $optionkey['value']; @endphp
            @php $instapayqr = $optionkey['code']; @endphp
            @php $instapayqrimg = $optionkey['image']; @endphp
        @endif
        <?php /*
        @if($optionkey['value'] == 'QR Ph')
            @php $qrphvalue = $optionkey['value']; @endphp
            @php $qrph = $optionkey['code']; @endphp
            @php $qrphimg = $optionkey['image']; @endphp
        @endif
        */ ?>
        
        @if($optionkey['value'] == 'GCash')
            @php $gcashvalue = $optionkey['value']; @endphp
            @php $gcash = $optionkey['code']; @endphp
            @php $gcashimg = $optionkey['image']; @endphp
        @endif
        <?php /*
        @if($optionkey['value'] == 'GrabPay')
            @php $grabpayvalue = $optionkey['value']; @endphp
            @php $grabpay = $optionkey['code']; @endphp
            @php $grabpayimg = $optionkey['image']; @endphp
        @endif
        */ ?>

        @if($optionkey['value'] == 'Maya')
            @php $mayavalue = $optionkey['value']; @endphp
            @php $maya = $optionkey['code']; @endphp
            @php $mayaimg = $optionkey['image']; @endphp
         @endif
        
        

        @if($optionkey['value'] == 'MasterCard')
            @php $mastercardvalue = $optionkey['value']; @endphp
            @php $mastercard = $optionkey['code']; @endphp
            @php $mastercardimg = $optionkey['image']; @endphp
        @endif

        @if($optionkey['value'] == 'Visa')
            @php $visavalue = $optionkey['value']; @endphp
            @php $visa = $optionkey['code']; @endphp
            @php $visaimg = $optionkey['image']; @endphp
        @endif




    @endforeach
    <main class="container relative min-h-screen bg-b50 dark:bg-n50 dark:text-white">
      <img src="assets/mobile/images/top-bg-shape.png" alt="" class="absolute -top-28 left-0 right-0"/>
      <div class="relative z-10 px-6 pb-8 pt-6">
        <div class="flex items-center justify-start">
          <a href="{{ url('signup') }}" class="flex items-center justify-center rounded-full bg-white p-2">
            <i class="ph ph-caret-left text-p1"></i>
          </a>
          <h1 class="w-full pr-8 text-center text-3xl font-bold text-white">
            Payment Methods
          </h1>

        </div>

        <div class="paymentMethods flex flex-col gap-2 pt-20" >

          <div id="d-c-method">
            <a href="javascript:void(0)" class="option_name " data-name="Cash" >
              <div class=" item flex cursor-pointer items-center justify-between rounded-full border border-white bg-white p-4 dark:border-n0 dark:bg-n0">
                <div class="flex items-center justify-start gap-2">
                  <div class="flex size-8 items-center justify-center rounded-full bg-b50 dark:bg-n50">
                    <i class="ph ph-wallet text-p1"></i>
                  </div>
                  <p class="font-inter font-medium">Cash</p>
                </div>
                <div class="flex items-center justify-start gap-2">
                  <p class="font-semibold"></p>
                  <i class="ph ph-radio-button radioButton"></i>
                </div>
              </div>
            </a>
          </div>
          
          <div class="d-p-method">
            <?php /*
            <div style="display: none;">
            <a style="display: none;" href="javascript:void(0)" class="option_name b-transfer" data-code="{{ $instapayqr }}" data-name="{{ $instapayqrvalue }}" data-image="{{ $instapayqrimg }}">
              <div class="item flex cursor-pointer items-center justify-between rounded-full border border-white bg-white p-4 dark:border-n0 dark:bg-n0 mt-5">
                <div class="flex items-center justify-start gap-2">
                  <div class="flex size-8 items-center justify-center rounded-full bg-b50 dark:bg-n50">
                    <i><img src="{{ $instapayqrimg }}" /></i>
                  </div>
                  <p class="font-inter font-medium">{{ $instapayqrvalue }}</p>
                </div>
                <div class="flex items-center justify-start gap-2">
                  <i class="ph ph-radio-button radioButton"></i>
                </div>
              </div>
            </a>
            </div>

            <div style="display: none;">
            <a style="display: none;" href="javascript:void(0)" class="option_name b-transfer" data-code="{{ $qrph }}" data-name="{{ $qrphvalue }}" data-image="{{ $qrphimg }}">
              <div class="item flex cursor-pointer items-center justify-between rounded-full border border-white bg-white p-4 dark:border-n0 dark:bg-n0 mt-5">
                <div class="flex items-center justify-start gap-2">
                  <div class="flex size-8 items-center justify-center rounded-full bg-b50 dark:bg-n50">
                    <i><img src="{{ $qrphimg }}" /></i>
                  </div>
                  <p class="font-inter font-medium">{{ $qrphvalue }}</p>
                </div>
                <div class="flex items-center justify-start gap-2">
                  <i class="ph ph-radio-button radioButton"></i>
                </div>
              </div>
            </a>
            </div>
            */ ?>

            <a href="javascript:void(0)" class="option_name b-transfer" data-code="{{ $mastercard }}" data-name="{{ $mastercardvalue }}" data-image="{{ $mastercardimg }}">
              <div class="item flex cursor-pointer items-center justify-between rounded-full border border-white bg-white p-4 dark:border-n0 dark:bg-n0 mt-5">
                <div class="flex items-center justify-start gap-2">
                  <div class="flex size-8 items-center justify-center rounded-full bg-b50 dark:bg-n50">
                    <i><img src="{{ $mastercardimg }}" /></i>
                  </div>
                  <p class="font-inter font-medium">{{ $mastercardvalue }}</p>
                </div>
                <div class="flex items-center justify-start gap-2">
                  <i class="ph ph-radio-button radioButton"></i>
                </div>
              </div>
            </a>

            <a href="javascript:void(0)" class="option_name b-transfer" data-code="{{ $visa }}" data-name="{{ $visavalue }}" data-image="{{ $visaimg }}">
              <div class="item flex cursor-pointer items-center justify-between rounded-full border border-white bg-white p-4 dark:border-n0 dark:bg-n0 mt-5">
                <div class="flex items-center justify-start gap-2">
                  <div class="flex size-8 items-center justify-center rounded-full bg-b50 dark:bg-n50">
                    <i><img src="{{ $visaimg }}" /></i>
                  </div>
                  <p class="font-inter font-medium">{{ $visavalue }}</p>
                </div>
                <div class="flex items-center justify-start gap-2">
                  <i class="ph ph-radio-button radioButton"></i>
                </div>
              </div>
            </a>
            <?php /*
            <a href="javascript:void(0)" class="option_name e-wallet" data-code="{{ $gcash }}" data-name="{{ $gcashvalue }}" data-image="{{ $gcashimg }}">
              <div class="item flex cursor-pointer items-center justify-between rounded-full border border-white bg-white p-4 dark:border-n0 dark:bg-n0 mt-5">
                <div class="flex items-center justify-start gap-2">
                  <div class="flex size-8 items-center justify-center rounded-full bg-b50 dark:bg-n50">
                    <i><img src="{{ $gcashimg }}" /></i>
                  </div>
                  <p class="font-inter font-medium">{{ $gcashvalue }}</p>
                </div>
                <div class="flex items-center justify-start gap-2">
                  <i class="ph ph-radio-button radioButton"></i>
                </div>
              </div>
            </a>
            <div style="display: none;">
            <a style="display: none;" href="javascript:void(0)" class="option_name e-wallet" data-code="{{ $grabpay }}" data-name="{{ $grabpayvalue }}" data-image="{{ $grabpayimg }}">
              <div class="item flex cursor-pointer items-center justify-between rounded-full border border-white bg-white p-4 dark:border-n0 dark:bg-n0 mt-5">
                <div class="flex items-center justify-start gap-2">
                  <div class="flex size-8 items-center justify-center rounded-full bg-b50 dark:bg-n50">
                    <i><img src="{{ $grabpayimg }}" /></i>
                  </div>
                  <p class="font-inter font-medium">{{ $grabpayvalue }}</p>
                </div>
                <div class="flex items-center justify-start gap-2">
                  <i class="ph ph-radio-button radioButton"></i>
                </div>
              </div>
            </a>
            </div>
            <a href="javascript:void(0)" class="option_name e-wallet" data-code="{{ $maya }}" data-name="{{ $mayavalue }}" data-image="{{ $mayaimg }}">
              <div class="item flex cursor-pointer items-center justify-between rounded-full border border-white bg-white p-4 dark:border-n0 dark:bg-n0 mt-5">
                <div class="flex items-center justify-start gap-2">
                  <div class="flex size-8 items-center justify-center rounded-full bg-b50 dark:bg-n50">
                    <i><img src="{{ $mayaimg }}" /></i>
                  </div>
                  <p class="font-inter font-medium">{{ $mayavalue }}</p>
                </div>
                <div class="flex items-center justify-start gap-2">
                  <i class="ph ph-radio-button radioButton"></i>
                </div>
              </div>
            </a>
            */ ?>
          </div>



          <div id="d-transaction">
            
            <div class="flex flex-col gap-4 pt-7" >
                <div class="w-full">
                  <p class="pb-2 text-sm font-semibold dark:text-white">Transaction Details</p>
                  <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                    <div class="col-sm-8">
        
                        <label class="form-check-label font-16 fw-bold">Transaction Details</label>

                        <p class="mb-0  pt-1" id="p_card">{{ $memberPromoInfo->member_promo_code }}</p>
                        <p class="mb-0  pt-1" id="p_amount">{{ $memberPromoInfo->member_promo_amount }}</p>
                    </div>
                    <div class="col-sm-4">
                        <img id="imgPayment" src="" style="width: auto; height : 70px;" />
                        <p id="p_method" style="text-align : center;"></p>
                    </div>
                  </div>
                </div>

                <div class="w-full">
                  <p class="pb-2 text-sm font-semibold dark:text-white">Card Number</p>
                  <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                    <input type="text" id="card_number" class="form-control placeholder:text-border-n400 w-full bg-transparent outline-none" data-toggle="input-mask" data-mask-format="0000 0000 0000 0000" >
                  </div>
                  <div class="invalid-feedback" id="error-card_number" style="color : red;"></div> 
                </div>
                <div class="w-full">
                  <p class="pb-2 text-sm font-semibold dark:text-white">Card Holder</p>
                  <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                    <input type="text" id="card_holder" name="card_holder" placeholder="Enter card holder" class="placeholder:text-border-n400 w-full bg-transparent outline-none"/>
                  </div>
                  <div class="invalid-feedback" id="error-card_holder" style="color : red;"></div> 
                </div>
                <div class="w-full">
                  <p class="pb-2 text-sm font-semibold dark:text-white">Expiry date</p>
                  <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                    <input type="text" id="card_expiry" class="form-control placeholder:text-border-n400 w-full bg-transparent outline-none" data-toggle="input-mask" data-mask-format="00/00" placeholder="MM/YY">
                  </div>
                  <div class="invalid-feedback" id="error-card_expiry" style="color : red;"></div> 
                </div>
                <div class="w-full">
                  <p class="pb-2 text-sm font-semibold dark:text-white">CVV code</p>
                  <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                    <input type="text" id="card_cvv" class="form-control placeholder:text-border-n400 w-full bg-transparent outline-none" data-toggle="input-mask" data-mask-format="000">
                  </div>
                  <div class="invalid-feedback" id="error-card_cvv" style="color : red;"></div> 
                </div>
            </div>

          </div>

        </div>
      </div>
      
      
      <div class="container fixed bottom-0 left-0 right-0 z-10">
        <div class="flex items-center justify-between gap-10 rounded-t-3xl bg-white p-6 dark:bg-n6">

              <button  class="block w-full rounded-xl bg-p1 py-3 text-center font-semibold text-white ladda-button" id="btn_back_options">
                <i class="mdi mdi-arrow-left"></i> Back 
              </button>




          <button class="block w-full rounded-xl bg-p1 py-3 text-center font-semibold text-white ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l" id="btn_register">
                                         Register </button>

          <button class="block w-full rounded-xl bg-p1 py-3 text-center font-semibold text-white ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l" id="btn_next">
              <i class="mdi mdi-cash-multiple me-1"></i> Next </button>

          <button class="block w-full rounded-xl bg-p1 py-3 text-center font-semibold text-white ladda-button" data-style="expand-left" data-spinner-color="white" data-size="l" id="btn_pay">
              <i class="mdi mdi-cash-multiple me-1"></i> PAY {{ number_format($memberPromoInfo->member_promo_amount,2) }} PHP </button> 
             
        </div>
      </div>
              

    </main>



@endsection