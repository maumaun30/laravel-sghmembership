@extends('layouts.mobile')

@section('content')    
    <main class="container relative min-h-screen bg-b50 dark:bg-n50 dark:text-white">
      <img src="{{ url('assets/mobile//images/top-bg-shape2.png') }}" alt="" class="absolute left-0 right-0 top-0">
      <div class="relative z-10 px-6 pb-8 pt-6">
        <div class="flex items-center justify-start">
          <a href="{{ url('m-dashboard') }}" class="flex items-center justify-center rounded-full bg-white p-2">
            <i class="ph ph-caret-left text-p1"></i>
          </a>
          <h1 class="w-full pr-8 text-center text-3xl font-bold text-white">Cards</h1>
        </div>
        <div class="flex flex-col gap-2 pt-10">

          @foreach($cards->sortByDesc('promo_amount') as $card)
          <a href="{{ url('m-privileges/' . \Illuminate\Support\Facades\Crypt::encrypt($card->id)) }}" class="rounded-2xl bg-white p-5 dark:bg-n0">
            <div class="">
              <img src="{{ url($card->promo_image) }}" alt="" class="rounded-2xl" style="width: 100% !important;">
            </div>
            <div class="flex items-center justify-between pt-4">
              <p class="font-semibold">{{ $card->promo_code }}</p>
              <p class="font-semibold text-p1">₱ {{ number_format($card->promo_amount,2) }}</p>
            </div>
          </a>
          @endforeach

        </div>
      </div>

      <!--
      <div class="fixed bottom-0 left-0 right-0 z-10">
        <div class="container overflow-hidden pt-11">
          <div class="relative flex items-center justify-around bg-p1 pb-6 pt-8 text-white">
            <a href="#" class="text-3xl">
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
            <a href="Promotion.html" class="text-3xl">
              <i class="ph ph-bookmark-simple"></i>
            </a>
            <a href="bookings.html" class="text-3xl">
              <i class="ph ph-ticket"></i>
            </a>
            <a href="transaction.html" class="text-3xl">
              <i class="ph ph-wallet"></i>
            </a>
            <a href="account.html" class="text-3xl">
              <i class="ph ph-user"></i>
            </a>
          </div>
        </div>
      </div>
      -->
    </main>

@endsection