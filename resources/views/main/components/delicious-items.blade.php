<section class="py-20 bg-white">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Section Title -->
        <div class="text-center mb-12">

            <h2 class="text-4xl font-bold text-gray-900">
                Our Delicious Items
            </h2>

        </div>

        <!-- Food Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-6">

            <!-- Card 1 -->
            @foreach($menuItems as $item)

                <a href="{{ route('productdetails', $item->id) }}"
                class="bg-gray-100 rounded-xl overflow-hidden hover:shadow-lg transition duration-300 block">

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

            
        </div>

    </div>

</section>