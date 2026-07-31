@extends('main.layouts.app')
@section('content')

    <!-- <div class="flex items-center gap-5">
      <div class="relative">
        <span class="text-2xl">🛒</span>
        <span class="absolute -top-2 -right-2.5 bg-orange-500 text-white text-[11px] font-bold w-[18px] h-[18px] rounded-full flex items-center justify-center">2</span>
      </div>
      <img class="w-9 h-9 rounded-full object-cover bg-gray-200" src="https://i.pravatar.cc/72?img=47" alt="avatar">
      <span class="text-gray-400 text-xs">▾</span>
    </div>
  </div> -->

  <!-- PAGE -->
  <div class="flex flex-col lg:flex-row gap-6 px-10 py-8 items-start">

    <!-- LEFT PANEL -->
    <div class="flex-1 w-full border border-gray-200 rounded-md px-10 py-8">
      <h2 class="text-2xl font-extrabold mb-6">Customer Information</h2>

      <div class="flex flex-col sm:flex-row gap-6 mb-5">
        <div class="flex-1 flex flex-col">
          <label class="text-sm mb-2">Full Name</label>
            <input
                type="text"
                name="customer_name"
                value="{{ auth()->user()->full_name }}"
                readonly
                class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 w-full">
        </div>
        
        <div class="flex-1 flex flex-col">
          <label class="text-sm mb-2">Mobile Number</label>
          <input
                type="text"
                name="phone_number"
                value="{{ old('phone_number', $user->phone_number ?? '') }}"
                class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 w-full">       
        </div>
      </div>

      <div class="mb-5">
        <label class="text-sm mb-2 block">Email</label>
        <input
            type="email"
            name="email"
            value="{{ old('email', $user->email ?? '') }}"
            class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 w-full">
      </div>

      <p class="text-sm mb-3.5">
        If these details are incorrect,
        <a href="#" class="text-orange-500 font-semibold hover:underline">please click here to update your details</a>
      </p>

      <div class="flex items-center gap-2.5 mb-8">
        <input type="checkbox" class="w-4 h-4 accent-orange-500">
        <span class="text-sm font-bold">I Confirm these details are correct</span>
      </div>

        <h3 class="text-xl font-extrabold mb-5">
           Order Details
        </h3>

        @if($type == 'dine_in')

            @include('order.dinein')

        @elseif($type == 'take_away')

            @include('order.takeaway')

        @elseif($type == 'home_delivery')

            @include('order.homedelivery')

        @elseif($type == 'table_reservation')

            @include('order.tablereservation')

        @endif
    </div>

    <!-- RIGHT PANEL -->
    <div class="w-full lg:w-[380px] flex-shrink-0">
      <!-- <div class="border border-gray-200 rounded-md px-8 py-7 mb-6">
        <h2 class="text-[22px] font-extrabold mb-5">Order Summary</h2>

        <div class="flex justify-between text-[15px] mb-4.5">
          <span>Items Total</span>
          <span></span>
        </div>
        <div class="flex justify-between text-[15px] mb-4.5">
          <span>Delivery Fee</span>
          <span>$20.00</span>
        </div>
        <div class="flex justify-between text-[15px] mb-4.5">
          <span>Service Charge</span>
          <span>$1.00</span>
        </div>

        <hr class="border-0 border-t-2 border-orange-500 my-2.5 mb-1.5">
        <div class="flex justify-end text-[15px] mb-4.5">$2.00</div>

        <div class="text-xl font-extrabold mb-5">Total Amount</div>
        <div class="text-right text-3xl font-extrabold text-orange-500">$23.00</div>
      </div> -->

        <div class="flex justify-between mb-3">
            <span>Items Total</span>
            <span>Rs. {{ number_format($subtotal,2) }}</span>
        </div>

        <div class="flex justify-between mb-3">
            <span>Delivery Fee</span>
            <span>Rs. {{ number_format($deliveryFee,2) }}</span>
        </div>

        <div class="flex justify-between mb-3">
            <span>Service Charge</span>
            <span>Rs. {{ number_format($serviceCharge,2) }}</span>
        </div>

        <div class="flex justify-between mb-3">
            <span>Tax</span>
            <span>Rs. {{ number_format($tax,2) }}</span>
        </div>

        <hr class="my-4">

        <div class="flex justify-between text-2xl font-bold">
            <span>Total</span>

            <span class="text-orange-500">
                Rs. {{ number_format($total,2) }}
            </span>
        </div>

      <div class="text-orange-500 font-extrabold text-lg mb-4">Pay Here</div>

      <div class="flex items-center gap-4 border border-gray-200 rounded-md px-5 py-4 mb-4 font-bold text-base cursor-pointer shadow-[2px_2px_0_rgba(0,0,0,0.03)] hover:bg-orange-50">
        <span class="text-xl">💵</span>
        <span>Cash On Delivery</span>
      </div>
      <div class="flex items-center gap-4 border border-gray-200 rounded-md px-5 py-4 mb-4 font-bold text-base cursor-pointer shadow-[2px_2px_0_rgba(0,0,0,0.03)] hover:bg-orange-50">
        <span class="text-xl">💳</span>
        <span>Card Payment</span>
      </div>
      <div class="flex items-center gap-4 border border-gray-200 rounded-md px-5 py-4 mb-4 font-bold text-base cursor-pointer shadow-[2px_2px_0_rgba(0,0,0,0.03)] hover:bg-orange-50">
        <span class="text-xl">🖥️</span>
        <span>Online Payment</span>
      </div>
    </div>

  </div>

@endsection