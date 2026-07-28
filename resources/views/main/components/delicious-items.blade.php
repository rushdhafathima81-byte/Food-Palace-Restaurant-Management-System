<section class="py-20 bg-white">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Title -->
        <div class="text-center mb-12">

            <h2 class="text-4xl font-bold text-gray-900">
                Our Delicious Items
            </h2>

        </div>

        
        <!-- <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-6">

            
            @foreach($menuItems as $item)

                <a href="{{ route('productdetails', $item->id) }}"
                class="bg-gray-100 rounded-xl overflow-hidden hover:shadow-lg transition duration-300 block ">

                    <img
                        src="{{ $item->image ? asset('dumy/'.$item->image) : asset('images/no-image.png') }}"
                        alt="{{ $item->name }}"
                        class="w-full h-52 object-cover">

                    <div class="p-4">

                        <h3 class="font-semibold text-lg">
                            {{ $item->name }}
                        </h3>

                        <span class="text-lg font-bold text-orange-600">
                            Rs. {{ number_format($item->price, 2) }}
                        </span>

                    </div>

                </a>

            @endforeach

            
        </div> -->

        <!-- <div class="grid md:grid-cols-4 gap-6">

            
            @foreach($menuItems as $item)
                <div class="bg-white rounded-xl shadow overflow-hidden">

                    <img
                            src="{{ $item->image ? asset('dumy/'.$item->image) : asset('images/no-image.png') }}"
                            alt="{{ $item->name }}"
                            class="w-full h-48 object-cover">

                    <div class="p-5">

                        <h3 class="text-xl font-bold">
                            {{ $item->name }}
                        </h3>

                        <p class="text-gray-500 text-sm mt-2">
                            {{ $item->description }}.
                        </p>

                        <div class="flex justify-between items-center mt-5">

                            <span class="text-2xl font-bold text-orange-500">
                                Rs. {{ number_format($item->price, 2) }}
                            </span>

                            <button class="bg-orange-500 text-white px-4 py-2 rounded-lg">
                                Add
                            </button>

                        </div>

                    </div>

                </div>
            @endforeach  

            
        </div> -->

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">

            @foreach($menuItems as $item)

                <div class="group bg-white rounded-2xl shadow-md overflow-hidden 
                            hover:shadow-xl transition duration-300">

                    <!-- Image -->
                    <a href="{{ route('productdetails', $item->id) }}">

                        <div class="overflow-hidden">

                            <img
                                src="{{ $item->image ? asset('dumy/'.$item->image) : asset('images/no-image.png') }}"
                                alt="{{ $item->name }}"
                                class="w-full h-64 object-cover 
                                    group-hover:scale-110 transition duration-500">

                        </div>

                    </a>


                    <!-- Content -->
                    <div class="p-5">

                        <a href="{{ route('productdetails', $item->id) }}" class="!no-underline text-black">

                            <h3 class="text-xl font-bold text-gray-900 
                                    hover:text-orange-500 transition !no-underline">

                                {{ $item->name }}

                            </h3>

                        </a>


                        <p class="text-gray-500 text-sm mt-2 line-clamp-2">

                            {{ $item->description }}

                        </p>


                        <div class="flex justify-between items-center mt-5">


                            <span class="text-xl font-bold text-orange-500">

                                Rs. {{ number_format($item->price,2) }}

                            </span>



                            <a href="{{ route('productdetails', $item->id) }}"
                                class="bg-orange-500 hover:bg-orange-600 
                                        text-white px-5 py-2 rounded-full 
                                        font-semibold transition !no-underline">

                                    Add 

                            </a>


                        </div>


                    </div>

                </div>


            @endforeach

        </div>

    </div>

</section>