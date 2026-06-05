@extends('layouts.mobile')

@section('content')    
    <main class="container relative min-h-screen bg-b50 dark:bg-n50">
      <img src="{{ url('assets/mobile/images/top-bg-shape2.png') }}" alt="" class="absolute -top-8 left-0 right-0">
      @php $member = Auth::guard('member')->user(); @endphp

      <div class="relative z-10 px-6 pb-8 pt-6 mb-5" style="padding-bottom: 170px !important;">
        <div class="flex items-center justify-start">
          <a href="{{ url('member/m-dashboard') }}" class="flex items-center justify-center rounded-full bg-white p-2">
            <i class="ph ph-caret-left text-p1"></i>
          </a>
          <h1 class="w-full pr-8 text-center text-3xl font-bold text-white">Personal Info</h1>
        </div>
        <div class="flex items-center justify-center pt-10">
          <div class="flex flex-col gap-3">
            <div class="">
              <img src="{{ url('assets/images/default/default-user.png') }}" alt="" class="rounded-full" />
            </div>
            <div class="text-center">
              <p class="text-2xl font-semibold dark:text-white">{{ $info->member_fname }} {{ $info->member_lname }}</p>
              <p class="font-semibold text-n400 dark:text-n500">{{ $info->account_no }}</p>
            </div>
          </div>
        </div>
        <div class="flex flex-col gap-4 pt-7">
          <div class="w-full">
            <p class="pb-2 text-sm font-semibold dark:text-white">Full Name</p>
            <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
              <input type="text" placeholder="Enter name" class="placeholder:text-border-n400 w-full bg-transparent outline-none" value="{{ $info->member_fname }} {{ $info->member_lname }}" disabled="">
            </div>
          </div>
          <div class="w-full">
            <p class="pb-2 text-sm font-semibold dark:text-white">Phone Number</p>
            <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
              <input type="tel" placeholder="Enter number" class="placeholder:text-border-n400 w-full bg-transparent outline-none" value="{{ $info->member_contactno }}" disabled="">
            </div>
          </div>
          <div class="w-full">
            <p class="pb-2 text-sm font-semibold dark:text-white">Email</p>
            <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
              <input type="tel" placeholder="Enter number" class="placeholder:text-border-n400 w-full bg-transparent outline-none" value="{{ $info->member_email }}" disabled="">
            </div>
          </div>
          <div class="w-full">
            <p class="pb-2 text-sm font-semibold dark:text-white">Address</p>
            <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
              <textarea type="tel" placeholder="Enter number" class="placeholder:text-border-n400 w-full bg-transparent outline-none" style="height: 70px; overflow-y: hidden !important;" disabled="">
              {{ $info->member_address }}
              {{ $info->city }}
              {{ $info->province }}
              {{ $info->country }}
              {{ $info->zip_code }}
              </textarea>
            </div>
          </div>
          
          <div class="flex cursor-pointer items-center justify-between rounded-full bg-white p-3 dark:bg-n0 mt-8">
              <div class="flex items-center justify-start gap-2">
                <div class="bg- flex items-center justify-center rounded-full bg-b50 p-2 text-p1 dark:bg-n50">
                  <i class="ph ph-sign-out"></i>
                </div>
                <a href="{{ route('member.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><p class="font-semibold text-p1">Logout</p></a>
              </div>
            </div>

            <form id="logout-form" action="{{ route('member.logout') }}" method="POST" style="display: none;">
                @csrf
            </form>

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
            <a href="{{ url('member/transaction-history/'. \Illuminate\Support\Facades\Crypt::encrypt(Auth::guard('member')->user()->id)) }}" class="text-3xl">
              <i class="ph ph-wallet"></i>
            </a>
            <a href="{{ url('member/m-personal-info/'. \Illuminate\Support\Facades\Crypt::encrypt(Auth::guard('member')->user()->id)) }}">
              <div class="absolute -right-[52px] -top-11 flex flex-col items-center justify-center">
                <img src="{{ url('assets/mobile/images/menu-bg.png') }}" alt="" class="">
                <div class="-mt-[72px] flex size-[52px] items-center justify-center rounded-full bg-white text-3xl text-p1">
                  <i class="ph-fill ph-user"></i>
                </div>
              </div>
              <div class="flex flex-col items-center justify-center gap-1">
                <p class="text-base font-semibold">Account</p>
                <span class="block size-1 rounded-full bg-white"></span>
              </div>
            </a>
          </div>
        </div>
      </div>
    </main>

@endsection