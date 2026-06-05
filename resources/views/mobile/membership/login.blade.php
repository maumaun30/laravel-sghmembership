@extends('layouts.mobile')

@section('content')    
    <main class="container relative min-h-screen bg-b50 dark:bg-n50">
      <img src="assets/mobile/images/top-bg-shape.png" alt="" class="absolute -top-28 left-0 right-0"/>
      <div class="relative z-10 px-6 pb-8 pt-6">
        <div class="flex items-center justify-start">
          <a href="welcome" class="flex items-center justify-center rounded-full bg-white p-2">
            <i class="ph ph-caret-left text-p1"></i>
          </a>
          <h1 class="w-full pr-8 text-center text-3xl font-bold text-white">Log In</h1>
        </div>
        <div class="pt-20">
          <p class="text-sm text-n400 dark:text-n500">
            Please provide your contact number. This will be used for important
            updates and account verification.
          </p>
          <form class="pt-7" method="POST" action="{{ route('member.login.submit') }}">
            @csrf
            <div class="w-full">
              <p class="pb-2 text-sm font-semibold dark:text-white">Username</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <input type="text" name="username" placeholder="Enter username" class="placeholder:text-border-n400 w-full bg-transparent outline-none"/>
              </div>

              @error('username')
                  <p style="color:red">{{ $message }}</p>
              @enderror

            </div>
            <div class="w-full pt-4">
              <p class="pb-2 text-sm font-semibold dark:text-white">Password</p>
              <div class="w-full rounded-xl border-x border-b-2 border-t border-n50 bg-white p-3.5 text-n50 dark:border-n400 dark:bg-n0 dark:text-white">
                <input type="password" name="password" placeholder="" class="placeholder:text-border-n400 w-full bg-transparent outline-none"/>
              </div>
            </div>
            <a href="#" class="block pt-2 text-end text-base font-semibold text-p1">Forgot password?</a>
          
            <div class="pt-12">

              <button class=" block w-full rounded-xl bg-p1 py-3 text-center font-semibold text-white" type="submit">Sign In</button> <!--signInLoadingModalOpenButton-->

              <div class="pt-4 text-center text-sm font-semibold text-n400 dark:text-n500">Don’t have an account?
                <a href="signup" class="text-p1">Sign Up</a> here
              </div>

              <div class="pt-4 text-center text-sm font-semibold text-n400 dark:text-n500 " style="margin-top: 20px;">
                <a href="m-dashboard" class="text-p1 " style="text-decoration: underline;">Continue as Guest</a>
              </div>
            </div>
          </form>
        </div>
      </div>

    </main>

    <!-- Sign In Loading Modal Start 
    <div class="signInLoadingModal popup-modal container fixed inset-0">
      <div class="modalBg absolute inset-0 bg-black opacity-30 dark:bg-white"></div>
      <div class="modal relative z-10 flex h-full flex-col items-center justify-center px-6 text-center">
        <div class="rounded-2xl bg-b50 p-7 dark:bg-n50">
          <div class="flex w-full items-center justify-center">
            <div class="flex size-[140px] items-center justify-center rounded-full border border-dashed border-p1 bg-white dark:bg-n0">
              <div class="flex size-[100px] items-center justify-center rounded-full bg-p1 p-3 text-[40px] text-white">
                <i class="ph ph-check"></i>
              </div>
            </div>
          </div>
          <p class="pt-8 text-3xl font-bold dark:text-white">
            Sign In Successfully!
          </p>
          <p class="pt-3 text-sm font-semibold dark:text-white">
            Please wait...
          </p>
          <p class="pt-5 text-[13px] text-n400 dark:text-n500">
            You have successfully signed in! Explore your account and enjoy our
            features to the fullest.
          </p>
          <div class="flex items-center justify-center pt-8">
            <img src="assets/mobile/images/loader.png" alt="" class="circle" />
          </div>
        </div>
      </div>
    </div>
    -->
    <!-- Sign In Loading Modal End -->
@endsection