@extends('main.layouts.app')
@section('content')

  <!-- PAGE -->
  <div class="flex flex-col lg:flex-row gap-6 px-10 py-8 items-start">

    <!-- LEFT PANEL -->
    <div class="flex-1 w-full border border-gray-200 rounded-md px-10 py-8">
      <h2 class="text-2xl font-extrabold mb-6">Customer Information</h2>

      <div class="flex flex-col sm:flex-row gap-6 mb-5">
        <div class="flex-1 flex flex-col">
          <label class="text-sm mb-2">Full Name</label>
          <input type="text" placeholder="Fathima Rushdha"
            class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 text-[15px] text-gray-400 w-full focus:outline-none focus:ring-1 focus:ring-orange-500">
        </div>
        <div class="flex-1 flex flex-col">
          <label class="text-sm mb-2">Mobile Number</label>
          <input type="tel" placeholder="+94 785256896"
            class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 text-[15px] text-gray-400 w-full focus:outline-none focus:ring-1 focus:ring-orange-500">
        </div>
      </div>

      <div class="mb-5">
        <label class="text-sm mb-2 block">Email</label>
        <input type="email" placeholder="fathima@gmail.com"
          class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 text-[15px] text-gray-400 w-full focus:outline-none focus:ring-1 focus:ring-orange-500">
      </div>

      <p class="text-sm mb-3.5">
        If these details are incorrect,
        <a href="#" class="text-orange-500 font-semibold hover:underline">please click here to update your details</a>
      </p>

      <div class="flex items-center gap-2.5 mb-8">
        <input type="checkbox" class="w-4 h-4 accent-orange-500">
        <span class="text-sm font-bold">I Confirm these details are correct</span>
      </div>

      <h3 class="text-2xl font-extrabold mb-5">Reservation Details</h3>

      <div class="flex flex-col sm:flex-row gap-6 mb-5">
        <div class="flex-1 flex flex-col">
          <label class="text-sm mb-2">Number of Guests</label>
          <select class="appearance-none border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 text-[15px] text-gray-400 w-full cursor-pointer focus:outline-none focus:ring-1 focus:ring-orange-500
            bg-[url('data:image/svg+xml;utf8,%3Csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20width=%2712%27%20height=%278%27%3E%3Cpath%20d=%27M1%201l5%205%205-5%27%20stroke=%27%23666%27%20stroke-width=%271.5%27%20fill=%27none%27/%3E%3C/svg%3E')]
            bg-no-repeat bg-[right_14px_center]">
            <option>2 Guests</option>
            <option>1 Guest</option>
            <option>3 Guests</option>
            <option>4 Guests</option>
            <option>5 Guests</option>
            <option>6 Guests</option>
            <option>7 Guests</option>
            <option>8 Guests</option>
            <option>9 Guests</option>
            <option>10 Guests</option>
          </select>
        </div>
        <div class="flex-1 flex flex-col">
          <label class="text-sm mb-2">Select Table</label>
          <select class="appearance-none border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 text-[15px] text-gray-400 w-full cursor-pointer focus:outline-none focus:ring-1 focus:ring-orange-500
            bg-[url('data:image/svg+xml;utf8,%3Csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20width=%2712%27%20height=%278%27%3E%3Cpath%20d=%27M1%201l5%205%205-5%27%20stroke=%27%23666%27%20stroke-width=%271.5%27%20fill=%27none%27/%3E%3C/svg%3E')]
            bg-no-repeat bg-[right_14px_center]">
            <option>Table5</option>
            <option>Table1</option>
            <option>Table2</option>
            <option>Table3</option>
            <option>Table4</option>
          </select>
        </div>
      </div>

      <div class="flex flex-col sm:flex-row gap-6 mb-5">
        <div class="flex-1 flex flex-col">
          <label class="text-sm mb-2">Reservation Date</label>
          <input type="date"
            class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 text-[15px] text-gray-400 w-full focus:outline-none focus:ring-1 focus:ring-orange-500">
        </div>
        <div class="flex-1 flex flex-col">
          <label class="text-sm mb-2">Reservation Time</label>
          <input type="time"
            class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 text-[15px] text-gray-400 w-full focus:outline-none focus:ring-1 focus:ring-orange-500">
        </div>
      </div>

      <div>
        <label class="text-sm mb-2 block">Special Request</label>
        <textarea placeholder="Type here" rows="4"
          class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 text-[15px] text-gray-400 w-full resize-y focus:outline-none focus:ring-1 focus:ring-orange-500"></textarea>
      </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="w-full lg:w-[380px] flex-shrink-0">
      <div class="border border-gray-200 rounded-md px-8 py-7 mb-6">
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