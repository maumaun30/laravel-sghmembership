@extends('layouts.mobile')

@section('content')  

	@php $memberInfo = $membershipPrivileges->first(); @endphp
    <main
      class="container relative min-h-screen bg-b50 dark:bg-n50 dark:text-white"
    >
      	<img
        src="{{ url('assets/mobile//images/top-bg-shape.png') }}"
        alt=""
        class="absolute -top-16 left-0 right-0"
      />
      	<div class="relative z-10 px-6 pb-36">
        	<div class="helpCenterTab pt-8">
          		<div class="flex items-center justify-start">
          			<a href="{{ url('m-dashboard') }}" class="flex items-center justify-center rounded-full bg-white p-2">
            			<i class="ph ph-caret-left text-p1"></i>
          			</a>
          			<h1 class="w-full pr-8 text-center text-3xl font-bold text-white">Privileges</h1>


        		</div>
          		<div class="pt-10 dark:text-white">
            		<div class="animationOne content " >

              			<div class="flex flex-col gap-2" style="margin-top: 50px;">
			                <h6 class="w-full pr-8 text-center text-3xl font-bold text-black">{{ $memberInfo->memberPromo->member_promo_code }}</h6>
			                @php 
			                    $previousTypeId = null; 
			                @endphp

			                @foreach($membershipPrivileges as $item)
			                    {{-- Show type title once per group --}}
			                    @if($item->member_top_id !== $previousTypeId)
			                        <p class="font-semibold mt-5 mb-2">
			                            {{ $item->typeOfMemberPrivilege->member_type_of_privilege }}
			                        </p>
			                        @php 
			                            $previousTypeId = $item->member_top_id; 
			                        @endphp
			                    @endif

			                    <a href="#" class="rounded-3xl bg-white p-5 dark:bg-n0 block mb-3">
			                        <div class="flex items-center justify-between  border-dashed border-n100 py-4 dark:border-n70">
			                            
			                            {{-- Image --}}
			                            @if(!isset($item->coverMemberImage->member_privilege_photo))
			                            <div>
			                                <img src="{{ url('assets/images/default/no_available_image.jpg') ?? '' }}" alt="" style="max-width: 60px; height: 60px;" />
			                            </div>
			                            @else
			                            <div>
			                                <img src="{{ url($item->coverMemberImage->member_privilege_photo) ?? '' }}" alt="" style="max-width: 60px; height: 60px;" />
			                            </div>
			                            @endif

			                            {{-- Description --}}
			                            <div class="pl-4 flex-1">
			                                <p class="text-xs text-n400 dark:text-n500">
			                                    {!! $item->member_lop_description !!}
			                                </p>
			                            </div>

			                        </div>
			                    </a>
			                @endforeach

			                
			              </div>
			            </div>
   

          			</div>
        		</div>
      	</div>


    </main>
@endsection