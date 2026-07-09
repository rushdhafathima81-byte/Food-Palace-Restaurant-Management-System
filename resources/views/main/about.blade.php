

@extends('main.layouts.app')
@section('content')
<section class="max-w-7xl mx-auto py-16 px-6">

    <div class="grid md:grid-cols-2 items-center gap-14">

        <!-- Left Image -->
        <div class="relative flex justify-center">

            <!-- Orange Circle -->
            <div class="absolute w-40 h-40 bg-orange-500 rounded-full left-0 top-2 z-0"></div>

            <!-- Black Circle -->
            <div class="absolute w-48 h-48 bg-black rounded-full left-6 -top-4 z-0"></div>

            <!-- Food Image -->
            <img src="{{ asset('dummy/food.jpg') }}"
                 alt="Food"
                 class="relative z-10 w-[350px] h-[350px] rounded-full object-cover border-8 border-white shadow-xl">

        </div>

        <!-- Right Content -->
        <div>

          <!-- <h1 class="text-5xl font-bold text-orange-500 font-orelega">
                Welcome to Food Palace
          </h1> -->

          <!-- <h1 class="font-orelega">
                Welcome to Food Palace
          </h1> -->

          <h1 class="font-orelega text-5xl font-bold text-orange-500">
             Welcome to Food Palace 
          </h1>

           <h3 class="font-taprom mt-2 text-2xl italic font-semibold text-black">
             Feast Your Senses, Taste and Fresh
           </h3>

            <p class="font-ponomar mt-8 text-gray-700 text-lg leading-9 text-justify">
                Welcome to Food Palace, where great food meets warm hospitality.
                We are passionate about serving freshly prepared local and
                international dishes made with high-quality ingredients to satisfy
                every taste. Whether you're visiting for a family dinner, a casual
                lunch, celebrating a special occasion, or enjoying a meal from the
                comfort of your home, we are committed to delivering exceptional
                quality and friendly service. With dine-in, takeaway, home
                delivery, online ordering, and party reservations, Food Palace
                makes every dining experience convenient, enjoyable, and memorable.
                We look forward to welcoming you and making every visit a delightful one.
            </p>

        </div>

    </div>

</section>
@endsection()

