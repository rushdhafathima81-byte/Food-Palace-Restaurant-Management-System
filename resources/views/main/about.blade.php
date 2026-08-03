@extends('main.layouts.app')

@section('content')

@forelse($aboutitems as $items)

<section class="max-w-7xl mx-auto py-16 px-6">

    <div class="grid md:grid-cols-2 items-center gap-14">

    @if(!empty($items->getImage()))
            <div class="relative flex justify-center">

                <!-- Orange Circle -->
                <!-- <div class="absolute w-40 h-40 bg-orange-500 rounded-full left-0 top-2 z-0"></div> -->

                <!-- Black Circle -->
                <!-- <div class="absolute w-48 h-48 bg-black rounded-full left-6 -top-4 z-0"></div> -->

                <!-- About Image -->
                <img src="{{ $items->getImage() }}"
                    alt="About Image"
                 class="relative z-10 w-[600px] h-[600px] rounded-full object-cover border-1 border-white shadow-xl"
                            data-aos="fade-in">

            </div>
    @endif

        <div>
            <h1 class="font-orelega text-5xl font-bold" style="color: orange;">
                {{ $items->name1 }}
            </h1>

            <h3 class="font-taprom mt-2 text-2xl italic font-semibold text-black">
                {{ $items->name2 }}
            </h3>

            <p class="font-ponomar mt-8 text-gray-700 text-lg leading-9 text-justify">
                 {{ $items->description }}
            </p>
        </div>

    </div>

</section>

@empty

<h2 class="text-center text-red-500 text-2xl">
    No records found
</h2>

@endforelse

@endsection