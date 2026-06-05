@extends('layouts.mobile')

@section('content')    
    <main class="container relative min-h-screen bg-b50 pb-28 dark:bg-n50">
      	<img src="{{ url('assets/mobile/images/top-bg-shape2.png') }}" alt="" class="absolute left-0 right-0 top-0"/>
  		<div class="relative z-10 px-6 pb-8 pt-6">
      	@if (Auth::guard('member')->check())

      	@else
      	<div class="flex items-center justify-start">
          <a href="{{ url('welcome') }}" class="flex items-center justify-center rounded-full bg-white p-2">
            <i class="ph ph-caret-left text-p1"></i>
          </a>
          
          <p class="text-1xl font-semibold" style="color : #ffffff; margin-left : 20px !important; font-size : 18px;">Explore as a Guest and enjoy the app</p>
		</div>
		@endif
        <div class="flex items-center justify-between">
        	@if (Auth::guard('member')->check())
          	<div class="flex items-center justify-start gap-5">
	            <img
	              src="{{ url('assets/images/default/default-user.png') }}"
	              alt=""
	              class="size-14 rounded-full"/>
	            <div class="text-white">
				    @php $member = Auth::guard('member')->user(); @endphp
				    <p class="text-2xl font-semibold">{{ $member->member_fname }} {{ $member->member_lname }}</p>
            @foreach($pointsbypromo as $pbp)
            <p class="text-1xl font-semibold">{{ $pbp->promo_code }} : {{ $pbp->total_points }} Points</p>
            @endforeach
	            </div>
	        </div>
	        <a href="javascript:void(0)" class="flex items-center justify-center rounded-full border border-white p-2 text-white"> <i class="ph ph-bell"></i></a>
        </div>
        @endif 
        
        

        <div class="homeTab">
          	<div class="tab-button flex items-center justify-between gap-2 pt-10">
            	<div class="home-tab-item relative w-full cursor-pointer rounded-3xl bg-white p-1 dark:bg-n0">
              		<div class="absolute bottom-0 left-0 right-0 flex items-center justify-center"></div>
	              	<div class="b flex w-full items-center justify-center rounded-3xl bg-b50 py-2 dark:bg-n50">
	                	<a href="{{ url('m-membership-cards') }}">
	                		<img src="{{ url('assets/mobile/images/cards.png') }}" style="width: 95% !important; border-radius: 5% !important; padding: 1%;" alt="" />
	                	</a>
	              	</div>          
            	</div>
          	</div>
          	
          	@if (Auth::guard('member')->check())
                
                @else
          	<div class="mt-4 flex  text-sm mb-3">
                    <a class="rounded-3xl bg-white dark:bg-n0 block p-4 w-full max-w-xs">
                        <div class="flex flex-col items-center text-center">
                            
                            <img src="https://scontent.fmnl17-8.fna.fbcdn.net/v/t39.30808-6/590499706_830844393170180_2930654632168204331_n.jpg?_nc_cat=107&ccb=1-7&_nc_sid=127cfc&_nc_ohc=_tLIlsOQcXQQ7kNvwH87oan&_nc_oc=Adkf8yuAWL8W-1Ptvvqvr9SUDl-dYAEIFwXseDXGvykuxB6UEXyvS9vkYkTn7wbvWyA&_nc_zt=23&_nc_ht=scontent.fmnl17-8.fna&_nc_gid=-IS4SKh6b4rlKRCjQbM3kQ&oh=00_Afhp3D1u048adp0OdSgvli7YTtJlREqUHZByajTanfFzsQ&oe=6931B5A6"
                                 alt=""
                                 class="max-w-full h-36 rounded-md mb-2 object-contain justify-center" />
        
                            <p class="text-xs font-bold" style="margin-top: 30px;">
                                    Experience a taste of Pinoy comfort this Christmas! 🎄

                                    Book your holiday staycation for as low as ₱7,990 net and enjoy festive treats, cozy comforts, and ₱2,000 dining credits.
                            </p>
        
                            <div class="text-sm mt-3 " style="text-align: left !important;">
                                <div class="pb-2">
          
                                </div>
        
                                <p class="text-xs font-bold"></p>

                            </div>
        
                        </div>
                    </a>
                </div>
                
                
                    <div class="pt-4 text-center text-sm font-semibold text-n400 dark:text-n500 " style="margin-top: 20px;">
                        <a href="signup" class="text-p1 " style="text-decoration: underline;">Become a Member</a>
                    </div>
                    
                @endif
                
                
                
                
                
                
                
                
            @if (Auth::guard('member')->check())
            <div class="hotelTab mt-7 rounded-3xl bg-white p-5 dark:bg-n0">
            	 
	            <ul class="tab-button flex items-center justify-between gap-2  border-n100 pb-4 text-sm font-semibold dark:border-n70">
	                <!--<li class="tab-item w-full cursor-pointer rounded-full border border-p1 bg-p1 py-2 text-center text-white">Booking</li>-->
	                <li class="tab-item w-full cursor-pointer rounded-full border border-b75 bg-b50 py-2 text-center text-p1 dark:border-n70 dark:bg-n75 dark:text-white" >
	                  Booking 
	                </li>
	                <li class="tab-item w-full cursor-pointer rounded-full border border-b75 bg-b50 py-2 text-center text-p1 dark:border-n70 dark:bg-n75 dark:text-white">
	                    Rooms
	                </li>
                  <li class="tab-item w-full cursor-pointer rounded-full border border-p1 bg-p1 py-2 text-center text-white">My Card</li>
	            </ul>
	            
              
              
	            <!--*BADJAO-->
              	<!--booking-->
                
                <div class="animationOne content hidden dark:text-white" id="booking">
                  	<div class="flex flex-col gap-4">
                     	<a href="javascript:void(0)" class="block w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                        	<p class="text-sm text-n400">Location</p>
                      	</a>

                		<div class="w-full">
                      		<p class="pb-2 text-sm font-semibold dark:text-white">
                        		Check-In
                      		</p>
                      		<div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                        		<input type="date" class="w-full bg-transparent text-n400 outline-none placeholder:text-n400"/>
                      		</div>
                    	</div>
                    <div class="w-full">
                      <p class="pb-2 text-sm font-semibold dark:text-white">
                        Check-out
                      </p>
                      <div
                        class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                        <input
                          type="date"
                          class="w-full bg-transparent text-n400 outline-none placeholder:text-n400"/>
                      </div>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                      <div class="w-full">
                        <p class="pb-2 text-sm font-semibold dark:text-white">Guests</p>
                        <div
                          class="passengerModalOpenButton w-full cursor-pointer rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                          <p class="text-sm text-n400">Guests</p>
                        </div>
                      </div>
                      <div class="w-full">
                        <p class="pb-2 text-sm font-semibold dark:text-white">Room type</p>
                        <div class="seatClassModalOpenButton w-full cursor-pointer rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                          <p class="text-sm text-n400">Class</p>
                        </div>
                      </div>
                    </div>
                    <a href="javascript:void(0)" class="flex items-center justify-between rounded-xl bg-p1 p-3 text-white">
                      <span>Search Room</span>
                      <i class="ph ph-arrow-right text-xl !leading-none"></i>
                    </a>
                  </div>
                </div>
                <!--/*BADJAO-->




                <!--**BADJAO-->
                <!--Hotel Room-->
                <div class="animationTwo content hidden dark:text-white" id="rooms">
                
                    <div class="flex flex-col gap-2 pt-8">
                        <div class="flex items-center justify-between pb-2">
                          <p class="text-lg font-semibold">Rooms Not Available</p><br>
                            
                        </div>
                        <p class="text-lg font-semibold">Under Construction</p>
                    </div>
                    
                    
                    
                  <div class="flex flex-col gap-2 pt-8" style="display : none;">
                    <div class="flex items-center justify-between pb-2">
                      <p class="text-lg font-semibold">Rooms</p>
                      <a href="javascript:void(0)" class="text-sm font-semibold text-p1">View All</a>
                    </div>
                    <a href="javascript:void(0)" class="rounded-2xl bg-white p-5 dark:bg-n0">
                      <div class="">
                        <img src="{{ url('assets/mobile/images/deluxe twin.webp') }}" alt="" class="rounded-2xl" style="width: 100% !important;"/>
                      </div>
                      <div class="flex items-center justify-between pt-4">
                        <p class="font-semibold">Deluxe Twin</p>
                        <p class="font-semibold text-p1">
                          $120
                          <span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
                        </p>
                      </div>
                    </a>
                    <a href="javascript:void(0)" class="rounded-2xl bg-white p-5 dark:bg-n0">
                      <div class="">
                        <img src="{{ url('assets/mobile/images/Grand-Deluxe-Twin-4.webp') }}" alt="" class="rounded-2xl"/>
                      </div>
                      <div class="flex items-center justify-between pt-4">
                        <p class="font-semibold">Grand Deluxe Twin</p>
                        <p class="font-semibold text-p1">
                          $180
                          <span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
                        </p>
                      </div>
                    </a>
                    <a href="javascript:void(0)" class="rounded-2xl bg-white p-5 dark:bg-n0">
                      <div class="">
                        <img src="{{ url('assets/mobile/images/Presidential-Suite-1.webp') }}" alt="" class="rounded-2xl"/>
                      </div>
                      <div class="flex items-center justify-between pt-4">
                        <p class="font-semibold">Presidential Suite</p>
                        <p class="font-semibold text-p1">
                          $150
                          <span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
                        </p>
                      </div>
                    </a>
      
                    <a href="javascript:void(0)" class="rounded-2xl bg-white p-5 dark:bg-n0">
                    <div class="">
                      <img src="{{ url('assets/mobile/images/Deluxe-King4.webp') }}" alt="" class="rounded-2xl"/>
                    </div>
                    <div class="flex items-center justify-between pt-4">
                      <p class="font-semibold">Deluxe King</p>
                      <p class="font-semibold text-p1">
                        $150
                        <span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
                      </p>
                    </div>
                  </a>
      
                  		<a href="javascript:void(0)" class="rounded-2xl bg-white p-5 dark:bg-n0">
                    		<div class="">
                      			<img src="{{ url('assets/mobile/images/Deluze-Queen-4-scaled.webp') }}" alt="" class="rounded-2xl"/>
                    		</div>
                    		<div class="flex items-center justify-between pt-4">
                      			<p class="font-semibold">Deluxe Queen</p>
                      			<p class="font-semibold text-p1"> $150
                        			<span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
                      			</p>
                    		</div>
                  		</a>
      
                  		<a href="javascript:void(0)" class="rounded-2xl bg-white p-5 dark:bg-n0">
		                  	<div class="">
		                    	<img src="{{ url('assets/mobile/images/Junior-Suite-1.webp') }}" alt="" class="rounded-2xl"/>
		                  	</div>
		                  	<div class="flex items-center justify-between pt-4">
		                    	<p class="font-semibold">Junior Suite</p>
		                    	<p class="font-semibold text-p1"> $150
		                      	<span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
		                    	</p>
		                  	</div>
		                </a>
      
                		<a href="javascript:void(0)" class="rounded-2xl bg-white p-5 dark:bg-n0">
			                <div class="">
			                  <img src="{{ url('assets/mobile/images/Executive-Suite-2.webp') }}" alt="" class="rounded-2xl"/>
			                </div>
			                <div class="flex items-center justify-between pt-4">
			                  	<p class="font-semibold">Executive Suite</p>
			                  	<p class="font-semibold text-p1"> $150
			                    	<span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
			                  	</p>
                			</div>
              			</a>
          			</div>
        		</div>
            @endif
        		<!--/**BADJAO-->

        		<!--***BADJAO-->
        		<!--ALL ROOMS-->
          		<div class="animationTwo content hidden dark:text-white" id="hotel">
		            <div class="flex flex-col gap-2 pt-8">
		              <div class="flex items-center justify-between pb-2">
		                <p class="text-lg font-semibold">Rooms</p>
		                <a href="all-hotel.html" class="text-sm font-semibold text-p1">View All</a>
		              </div>
		              <a href="Deluxetwin.html" class="rounded-2xl bg-white p-5 dark:bg-n0">
		                <div class="">
		                  <img src="{{ url('assets/mobile/images/deluxe twin.webp') }}" href="Deluxetwin.html" alt="" class="rounded-2xl" style="width: 100% !important;">
		                </div>
		                <div class="flex items-center justify-between pt-4">
		                  <p class="font-semibold" href="Deluxetwin.html">Deluxe Twin</p>
		                  <p class="font-semibold text-p1">
		                    $120
		                    <span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
		                  </p>
		                </div>
		              </a>
		              <a href="GrandDeluxeTwin.html" class="rounded-2xl bg-white p-5 dark:bg-n0">
		                <div class="">
		                  <img src="{{ url('assets/mobile/images/Grand-Deluxe-Twin-4.webp') }}" alt="" class="rounded-2xl"/>
		                </div>
		                <div class="flex items-center justify-between pt-4">
		                  <p class="font-semibold" href="GrandDeluxeTwin.html">Grand Deluxe Twin</p>
		                  <p class="font-semibold text-p1">
		                    $180
		                    <span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
		                  </p>
		                </div>
		              </a>
		              <a href="PresidentialSuite.html" class="rounded-2xl bg-white p-5 dark:bg-n0">
		                <div class="">
		                  <img src="{{ url('assets/mobile/images/Presidential-Suite-1.webp') }}" alt="" class="rounded-2xl"/>
		                </div>
		                <div class="flex items-center justify-between pt-4">
		                  <p class="font-semibold" href="PresidentialSuite.html">Presidential Suite</p>
		                  <p class="font-semibold text-p1">
		                    $150
		                    <span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
		                  </p>
		                </div>
		              </a>

		              <a href="DeluxeKing.html" class="rounded-2xl bg-white p-5 dark:bg-n0">
		              <div class="">
		                <img src="{{ url('assets/mobile/images/Deluxe-King4.webp') }}" alt="" class="rounded-2xl"/>
		              </div>
		              <div class="flex items-center justify-between pt-4">
		                <p class="font-semibold" href="DeluxeKing.html">Deluxe King</p>
		                <p class="font-semibold text-p1">
		                  $150
		                  <span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
		                </p>
		              </div>
		            </a>

		            <a href="DeluxeQueen.html" class="rounded-2xl bg-white p-5 dark:bg-n0">
		              <div class="">
		                <img src="{{ url('assets/mobile/images/Deluze-Queen-4-scaled.webp') }}" alt="" class="rounded-2xl"/>
		              </div>
		              <div class="flex items-center justify-between pt-4">
		                <p class="font-semibold" href="DeluxeQueen.html">Deluxe Queen</p>
		                <p class="font-semibold text-p1"> $150
		                  <span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
		                </p>
		              </div>
		            </a>

		            <a href="JuniorSuite.html" class="rounded-2xl bg-white p-5 dark:bg-n0">
		            <div class="">
		              <img src="{{ url('assets/mobile/images/Junior-Suite-1.webp') }}" alt="" class="rounded-2xl"/>
		            </div>
		            <div class="flex items-center justify-between pt-4">
		              <p class="font-semibold" href="JuniorSuite.html">Junior Suite</p>
		              <p class="font-semibold text-p1"> $150
		                <span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
		              </p>
		            </div>
		          </a>

		          <a href="ExecutiveSuite.html" class="rounded-2xl bg-white p-5 dark:bg-n0">
		          <div class="">
		            <img src="{{ url('assets/mobile/images/Executive-Suite-2.webp') }}" alt="" class="rounded-2xl"/>
		          </div>
		          <div class="flex items-center justify-between pt-4">
		            <p class="font-semibold" href="ExecutiveSuite.html">Executive Suite</p>
		            <p class="font-semibold text-p1"> $150
		              <span class="text-xs font-normal text-n400 dark:text-n500">/night</span>
		            </p>
		          </div>
		        </a>
		            </div>
		          </div>
          		<!--/***BADJAO-->



		        <style>
		        	.card-container {
    					  position: relative;
    					  width: 300px; /* adjust to match your actual card width */
    					}

    					.card-image {
    					  width: 100%;
    					  display: block;
    					  border-radius: 12px;
    					}

    					/* Text overlay */
    					.card-info {
    					  position: absolute;
    					  bottom: 10px;
    					  right: 25px;             /* adjust how far from the right edge */
    					  left: 15px;              /* prevents text overflow from right */
    					  text-align: right;
    					  color: #000000;
    					  text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.6);
    					  padding: 5px;            /* small inner padding for spacing */
    					  box-sizing: border-box;
    					  max-width: 90%;          /* keep text within card boundaries */
    					  word-wrap: break-word;   /* break long names gracefully */
    					  overflow: hidden;        /* prevents text from spilling out */
    					}

    					.member-name {
    					  font-size: clamp(12px, 2vw, 16px); /* responsive font size */
    					  font-weight: bold;
    					  margin: 0;
    					}

    					.member-number {
    					  font-size: clamp(10px, 1.5vw, 14px); /* responsive font size */
    					  margin: 0;
    					  opacity: 0.9;
    					}

    					.member-validity {
    					  font-size: clamp(10px, 1.5vw, 14px); /* responsive font size */
    					  margin: 0;
    					  opacity: 0.9;
    					}
		        </style>

		        <!--card-->
		        @if (Auth::guard('member')->check())
		        <!--<div class="animationTwo content hidden dark:text-white" id="my-card">-->
                <div class="animationTwo content" id="my-card">
		        	@foreach($membershipcards as $mc)
			        <div class="flex flex-col gap-2 pt-8">
			            <a href="{{ url('member/card-privileges/'. \Illuminate\Support\Facades\Crypt::encrypt($mc->id)) }}" class="rounded-2xl bg-white p-5 dark:bg-n0">
			              <div class="card-container">
			                <img src="{{ url($mc->member_promo_image) }}" alt="" class="rounded-2xl" style="width: 100% !important;"/>
			                <div class="card-info">
						    	<p class="member-name">{{ strtoupper($mc->member->member_fname) }} {{ strtoupper($mc->member->member_lname) }}</p>
						    	<p class="member-number">{{ $mc->member->account_no }}</p>
						    	<p class="member-validity">VALID UNTIL {{ strtoupper(\Carbon\Carbon::parse($mc->date_exp)->format('F d, Y')) }}</p>
						  	</div>

			              </div>
			            </a>
			        </div>
			        @endforeach
		        </div>
		        @else
		        
		        @endif

			    @if (Auth::guard('member')->check())
			    <div class="fixed bottom-0 left-0 right-0 z-10">
			        <div class="container overflow-hidden pt-11">
			          <div class="relative flex items-center justify-around bg-p1 pb-6 pt-8 text-white">
			            <a href="" class="text-3xl">
			              <div class="absolute -left-[54px] -top-11 flex flex-col items-center justify-center">
			                <img src="{{ url('assets/mobile/images/menu-bg.png') }}" alt="" class="" />
			                <div class="-mt-[72px] flex size-[52px] items-center justify-center rounded-full bg-white text-3xl text-p1">
			                  <i class="ph-fill ph-house"></i>
			                </div>
			              </div>
			              <div class="flex flex-col items-center justify-center gap-1">
			                <p class="text-base font-semibold">Home</p>
			                <span class="block size-1 rounded-full bg-white"></span>
			              </div>
			            </a>
			            <a href="javascript:void(0)" class="text-3xl">
			              <i class="ph ph-bookmark-simple"></i>
			            </a>
			            <a href="javascript:void(0)" class="text-3xl">
			              <i class="ph ph-ticket"></i>
			            </a>
			            <a href="{{ url('member/transaction-history/'. \Illuminate\Support\Facades\Crypt::encrypt(Auth::guard('member')->user()->id)) }}" class="text-3xl">
			              <i class="ph ph-wallet"></i>
			            </a>
			            <a href="{{ url('member/m-personal-info/'. \Illuminate\Support\Facades\Crypt::encrypt(Auth::guard('member')->user()->id)) }}" class="text-3xl">  
			              <i class="ph ph-user"></i>
			            </a>
			          </div>
			        </div>
			    </div>
			    @else


			    @endif
			    
			    
			    
			    
    		</main>

    <!-- Number of Passenger Modal Start  -->
    <div class="passengerModal popup-modal container fixed inset-0 z-30">
      <div class="modalBg absolute inset-0 bg-black opacity-30 dark:bg-white"></div>
      <div class="modal relative z-10 flex h-full flex-col items-center justify-center px-6 text-center">
        <div class="w-full rounded-2xl bg-b50 p-7 dark:bg-n50">
          <div class="pb-5">
            <p class="text-3xl font-bold dark:text-white">Number of Guest</p>
            <p class="pt-3 text-sm text-n400 dark:text-n500">Select your preferred seat class for this booking.</p>
          </div>
          <div class="passenger-area flex justify-between border-y border-dashed border-n100 py-5 dark:border-n70">
            <div class="flex flex-col items-center justify-center">
              <div class="flex items-center justify-center rounded-full bg-white p-2.5 text-xl text-p1 dark:bg-n0">
                <i class="ph ph-user"></i>
              </div>
              <p class="pt-2 text-sm font-semibold">Adult</p>
              <p class="pb-4 text-sm text-n400 dark:text-n500">12+ Years</p>

              <div class="relative h-[100px]">
                <div class="absolute -left-3.5 top-[34px] h-[30px] w-10 border-y border-dashed border-p1"></div>
                <div class="swiper adult-count-slider h-full">
                  <div class="swiper-wrapper dark:text-white">
                    <div class="swiper-slide">0</div>
                    <div class="swiper-slide">1</div>
                    <div class="swiper-slide">2</div>
                    <div class="swiper-slide">3</div>
                    <div class="swiper-slide">4</div>
                    <div class="swiper-slide">5</div>
                    <div class="swiper-slide">6</div>
                    <div class="swiper-slide">7</div>
                  </div>
                </div>
              </div>
            </div>
            <div class="h-[200px] w-px border-r border-dashed border-n100 dark:border-n70"></div>
            <div class="flex flex-col items-center justify-center">
              <div class="flex items-center justify-center rounded-full bg-white p-2.5 text-xl text-p1 dark:bg-n0">
                <i class="ph ph-users"></i>
              </div>
              <p class="pt-2 text-sm font-semibold">Child</p>
              <p class="pb-4 text-sm text-n400 dark:text-n500">2-12 Years</p>

              <div class="relative h-[100px]">
                <div class="absolute -left-3.5 top-[34px] h-[30px] w-10 border-y border-dashed border-p1"></div>
                <div class="swiper child-count-slider h-full">
                  <div class="swiper-wrapper dark:text-white">
                    <div class="swiper-slide">0</div>
                    <div class="swiper-slide">1</div>
                    <div class="swiper-slide">2</div>
                    <div class="swiper-slide">3</div>
                    <div class="swiper-slide">4</div>
                    <div class="swiper-slide">5</div>
                    <div class="swiper-slide">6</div>
                    <div class="swiper-slide">7</div>
                  </div>
                </div>
              </div>
            </div>
            <div class="h-[200px] w-px border-r border-dashed border-n100 dark:border-n70"></div>
            <div class="flex flex-col items-center justify-center">
              <div class="flex items-center justify-center rounded-full bg-white p-2.5 text-xl text-p1 dark:bg-n0">
                <i class="ph ph-baby"></i>
              </div>
              <p class="pt-2 text-sm font-semibold">Infant</p>
              <p class="pb-4 text-sm text-n400 dark:text-n500">Below age 2</p>

              <div class="relative h-[100px]">
                <div class="absolute -left-3.5 top-[34px] h-[30px] w-10 border-y border-dashed border-p1"></div>
                <div class="swiper child-count-slider h-full">
                  <div class="swiper-wrapper dark:text-white">
                    <div class="swiper-slide">0</div>
                    <div class="swiper-slide">1</div>
                    <div class="swiper-slide">2</div>
                    <div class="swiper-slide">3</div>
                    <div class="swiper-slide">4</div>
                    <div class="swiper-slide">5</div>
                    <div class="swiper-slide">6</div>
                    <div class="swiper-slide">7</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="flex gap-2 pt-6">
            <button class="passengerModalCloseButton block w-full rounded-lg border border-p1 py-3 text-center font-semibold dark:text-white">
              Cancel
            </button>
            <a href="#" class="block w-full rounded-lg bg-p1 py-3 text-center font-semibold text-white">Confirm</a>
          </div>
        </div>
      </div>
    </div>
    <!-- Noumber of Passenger Modal End -->
    <!-- Seat Class Modal Start -->
    <div class="seatClassModal popup-modal container fixed inset-0 z-30">
      <div class="modalBg absolute inset-0 bg-black opacity-30 dark:bg-white"></div>
      <div class="modal relative z-10 flex h-full flex-col items-center justify-center px-6 text-center">
        <div class="w-full rounded-2xl bg-b50 p-7 dark:bg-n50">
          <div class="pb-5">
            <p class="text-3xl font-bold dark:text-white">Rooms</p>
            <p class="pt-3 text-sm text-n400 dark:text-n500">Choose your preferred room class for the journey.</p>
          </div>
          <div class="flex flex-col gap-4 rounded-xl bg-white p-4 dark:bg-n0">
            <div class="item flex cursor-pointer items-center justify-between ">
              <p class="text-n400 dark:text-n500">Deluxe Queen</p>
              <i class="ph-fill ph-radio-button radioButton text-xl !leading-none text-p1">
              </i>
            </div>
            <div class="item flex cursor-pointer items-center justify-between ">
              <p class="text-n400 dark:text-n500">Deluxe King</p>
              <i class="ph ph-radio-button radioButton text-xl !leading-none text-n100">
              </i>
            </div>
            <div class="item flex cursor-pointer items-center justify-between">
              <p class="text-n400 dark:text-n500">Deluxe Twin</p>
              <i class="ph ph-radio-button radioButton text-xl !leading-none text-n100">
              </i>
            </div>
            <div class="item flex cursor-pointer items-center justify-between">
              <p class="text-n400 dark:text-n500">Grand Deluxe Twin</p>
              <i class="ph ph-radio-button radioButton text-xl !leading-none text-n100">
              </i>
            </div>
            <div class="item flex cursor-pointer items-center justify-between">
              <p class="text-n400 dark:text-n500">Junior Suite</p>
              <i class="ph ph-radio-button radioButton text-xl !leading-none text-n100">
              </i>
            </div>
            <div class="item flex cursor-pointer items-center justify-between">
              <p class="text-n400 dark:text-n500">Executive Suite</p>
              <i class="ph ph-radio-button radioButton text-xl !leading-none text-n100">
              </i>
            </div>
            <div class="item flex cursor-pointer items-center justify-between">
              <p class="text-n400 dark:text-n500">Presidential Suite</p>
              <i class="ph ph-radio-button radioButton text-xl !leading-none text-n100">
              </i>
            </div>
          </div>

          <div class="flex gap-2 pt-6">
            <button class="seatClassModalCloseButton block w-full rounded-lg border border-p1 py-3 text-center font-semibold dark:text-white">
              Cancel
            </button>
            <a href="#" class="block w-full rounded-lg bg-p1 py-3 text-center font-semibold text-white">Confirm</a>
          </div>
        </div>
      </div>
    </div>
@endsection