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

       <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    @foreach($menuItems as $item)

        <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition p-4 flex items-center justify-between gap-4">

            <!-- Content -->
            <div class="flex-1">

                <a href="{{ route('productdetails', $item->id) }}"
                    class="!no-underline text-black">

                    <h3 class="text-lg font-bold text-gray-900 hover:text-orange-500 transition">
                        {{ $item->name }}
                    </h3>

                </a>

                <p class="text-gray-500 text-sm mt-2 line-clamp-3">
                    {{ $item->description }}
                </p>

                <div class="mt-3 flex items-center gap-3">

                    <span class="text-orange-500 font-bold text-xl">
                        Rs. {{ number_format($item->price,2) }}
                    </span>

                    @if($item->category)
                        <span class="text-xs bg-orange-100 text-orange-600 px-3 py-1 rounded-full">
                            {{ $item->category->name }}
                        </span>
                    @endif

                </div>

            </div>

            <!-- Image -->
            <div class="relative w-32 h-32 shrink-0 rounded-xl overflow-hidden">

                <a href="{{ route('productdetails', $item->id) }}">

                    <img
                        src="{{ $item->image ? asset('dumy/'.$item->image) : asset('images/no-image.png') }}"
                        alt="{{ $item->name }}"
                        class="w-full h-full object-cover hover:scale-110 transition duration-500">

                </a>

                <!-- Add Button -->
                <a href="{{ route('productdetails', $item->id) }}"
                    class="absolute bottom-2 right-2
                           bg-gray-900 hover:bg-orange-500
                           text-white w-10 h-10 rounded-full
                           flex items-center justify-center
                           text-xl font-bold transition
                           !no-underline">

                    +

                </a>

            </div>

        </div>

    @endforeach

</div>

    </div>

</section>