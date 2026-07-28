@if(count($cart) > 0)

    @foreach($cart as $id => $item)

        <div class="bg-white rounded-xl shadow p-6 flex gap-6 mb-8">

            <img
                src="{{ asset('dumy/'.$item['image']) }}"
                class="w-48 h-48 rounded-xl object-cover">

            <div class="flex-1">

                <div class="flex justify-between">

                    <div>
                        <h2 class="text-2xl font-bold">
                            {{ $item['name'] }}
                        </h2>

                        <div class="mt-6 flex items-center gap-8">
                            <h3 class="text-3xl font-bold text-orange-500">
                                Rs. {{ number_format($item['price'],2) }}
                            </h3>

                            <div class="flex">
                                <button class="bg-amber-900 text-white px-5 py-3">
                                    <i class="fa-solid fa-minus"></i>
                                </button>

                                <div class="bg-orange-500 text-white px-6 py-3 font-bold">
                                    {{ $item['qty'] }}
                                </div>

                                <button class="bg-amber-900 text-white px-5 py-3">
                                    <i class="fa-solid fa-plus"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col justify-between items-end">
                        <!-- <h3 class="text-2xl text-gray-500">
                            Rs. {{ number_format($item['price'] * $item['qty'], 2) }}
                        </h3> -->

                        <button>
                            <i class="fa-regular fa-trash-can text-xl text-gray-500 hover:text-red-500"></i>
                        </button>
                    </div>

                </div>

            </div>

        </div>

    @endforeach

@else

    <p class="text-gray-500">Your cart is empty.</p>

@endif