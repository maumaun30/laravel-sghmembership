@extends('layouts.mobile')

@section('content')  
	<style>
	    .contentxxx {
	        display: none;
	    }

	</style>
	<main class="container relative min-h-screen bg-b50 dark:bg-n50 dark:text-white">
      <img src="{{ url('assets/mobile//images/top-bg-shape2.png') }}" alt="" class="absolute -top-20 left-0 right-0"/>

      <div class="relative z-10 px-6 pb-28 pt-6">
        <div class="flex items-center justify-start ">
          <a href="{{ url('member/m-dashboard') }}" class="flex items-center justify-center rounded-full bg-white p-2">
            <i class="ph ph-caret-left text-p1"></i>
          </a>
          <h1 class="w-full pr-8 text-center text-3xl font-bold text-white">Transaction </h1>


        </div>

        <div class="mt-8" style="padding-top: 30px;">
          <div class="flex items-center justify-between border-b border-dashed border-n100 pb-4 dark:border-n70">
            <p class="text-xl font-semibold">Transaction History</p>
            <!--<a href="" class="text-sm text-p1 underline">View All</a>-->
          </div>

            <div class="d-flex align-items-center mt-5">
              <a href="#" class="block rounded-xl bg-p1 py-3 text-center font-semibold text-white" id="loadMore" style="display: none;">View Previous</a>
          </div>

          <div class="mt-4 flex flex-col gap-4 text-sm" style="margin-bottom: 50px;">
                @foreach($claims as $claim)
                <a href="{{ url('member/transaction-details/' . \Illuminate\Support\Facades\Crypt::encrypt($claim->id)) }}" class="rounded-3xl bg-white p-5 dark:bg-n0 block mb-3">
                   <div class="flex items-center justify-between  border-dashed border-n100 py-4 dark:border-n70">
                          <div>   
                            <img src="{{ url($claim->member_privilege_photo) }}" alt="" style="max-width: 70px; height: 70px; border-radius: 50%;">
                          </div>
                             
                      <div class="pl-4 flex-1">
                           <p class="text-xs text-n400 dark:text-n500">
                            {{ $claim->organization }}
                            </p>

                        @php 
                          $date = \Carbon\Carbon::parse($claim->date_claimed);
                        @endphp
                       <div class="flex items-center justify-between text-xs dark:text-n500 ">
                          <p class="">{{ $date->format('F d, Y') }} <span class="px-1 text-p1">•</span> {{ $date->format('h:i:s A') }}</p>
                        </div>
                        
                       </div>
                       <i class="ph ph-caret-right text-p4"></i>                          
                   </div>
                 </a>
                 @endforeach
          </div>
        </div>


        <div class="mt-8" style="padding-top: 30px; display: none;">
          <div class="flex items-center justify-between border-b border-dashed border-n100 pb-4 dark:border-n70">
            <p class="text-xl font-semibold">Transaction History</p>
            <!--<a href="" class="text-sm text-p1 underline">View All</a>-->
          </div>

          	<div class="d-flex align-items-center mt-5" >
            	<a href="#" class="block rounded-xl bg-p1 py-3 text-center font-semibold text-white" id="loadMore" >View Previous</a>
        	</div>

          <div class="mt-4 flex flex-col gap-4 text-sm" style="margin-bottom: 50px;">
          	@foreach($claims as $claim)
          	<div class="contentxxx border-b border-dashed border-n100 pb-4 dark:border-n70">
            <div class=" mb-5 mt-4">
              <div class="flex items-center justify-between pb-1 text-sm font-semibold ">
                <p class="">{{ $claim->member_lop_description }}</p>
              </div>
              <div class="flex items-center justify-between text-xs dark:text-n500 ">
                <p class="">
                @php 
                	$date = \Carbon\Carbon::parse($claim->date_claimed);
                @endphp
                  {{ $date->format('F d, Y') }} <span class="px-1 text-p1">•</span> {{ $date->format('h:i:s A') }}
                </p>
                <p>Total Bill :{{ number_format($claim->total_amount,2) }} </p>
                <p>Total Earned Points :{{ $claim->points_earned }} </p>
                <p>{{ $claim->organization }}</p>
              </div>
            </div>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      <div class="fixed bottom-0 left-0 right-0 z-10">
        <div class="container overflow-hidden pt-11">
          <div class="relative flex items-center justify-around bg-p1 pb-6 pt-8 text-white">
            <a href="{{ url('member/m-dashboard') }}" class="text-3xl">
              <i class="ph ph-house"></i>
            </a>
            <a href="javascript:void(0)" class="text-3xl">
              <i class="ph ph-bookmark-simple"></i>
            </a>
            <a href="javascript:void(0)" class="text-3xl">
              <i class="ph ph-ticket"></i>
            </a>
            <a href="{{ url('member/transaction-history/'. \Illuminate\Support\Facades\Crypt::encrypt(Auth::guard('member')->user()->id)) }}">
              <div class="absolute -top-11 right-[26px] flex flex-col items-center justify-center">
                <img src="{{ url('assets/mobile/images/menu-bg.png') }}" alt="" class="">
                <div class="-mt-[72px] flex size-[52px] items-center justify-center rounded-full bg-white text-3xl text-p1">
                  <i class="ph-fill ph-wallet"></i>
                </div>
              </div>
              <div class="flex flex-col items-center justify-center gap-1">
                <p class="text-base font-semibold">Transaction</p>
                <span class="block size-1 rounded-full bg-white"></span>
              </div>
            </a>
            <a href="{{ url('member/m-personal-info/'. \Illuminate\Support\Facades\Crypt::encrypt(Auth::guard('member')->user()->id)) }}" class="text-3xl">
              <i class="ph ph-user"></i>
            </a>
          </div>
        </div>
      </div>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>

	    var visibleCount = 10;

	    function updateList() {
	      let items = $(".contentxxx");
	      items.hide(); // hide all
	      items.slice(-visibleCount).show(); // show last 'visibleCount' items


	        if(items.length  < 11){
	            $("#loadMore").hide();
	        }
	    }

	    updateList(); // Initial display

	    $("#loadMore").on("click", function (e) {
	      e.preventDefault();
	      let totalItems = $(".contentxxx").length;
	      if (visibleCount < totalItems) {
	        visibleCount++;
	        updateList();
	      }else{
	        $("#loadMore").hide();
	      }
	    });

	</script>
@endsection