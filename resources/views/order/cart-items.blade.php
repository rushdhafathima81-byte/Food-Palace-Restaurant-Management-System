@if(count($cart) > 0)

    @foreach($cart as $id => $item)

        <div
            x-data="{ quantity: {{ $item['qty'] }} }"
            class="bg-white rounded-xl shadow p-4 md:p-6 flex flex-col md:flex-row gap-6 mb-6">

            <!-- Product Image -->
            <img
                src="{{ asset('dumy/'.$item['image']) }}"
                class="w-full md:w-48 h-56 md:h-48 rounded-xl object-cover">

            <!-- Product Details -->
            <div class="flex-1">

                <div class="flex flex-col md:flex-row md:justify-between gap-6">

                    <div class="flex-1">

                        <h2 class="text-xl md:text-2xl font-bold">
                            {{ $item['name'] }}
                        </h2>

                        <div class="mt-6 flex flex-col sm:flex-row sm:items-center gap-5">

                            <!-- <h3 class="text-2xl md:text-3xl font-bold text-orange-500">
                                Rs. {{ number_format($item['price'],2) }}
                            </h3> -->
                                <!-- total -->
                            <h3 class="text-xl md:text-2xl text-gray-500" style="color: orange;">
                            
                            <span x-text="({{ $item['price'] }} * quantity).toFixed(2)"></span>
                           </h3>

                            <div class="flex w-fit">

                                <button
                                    @click="quantity > 1 ? quantity-- : null; updateQty('{{ $id }}', quantity)"
                                    class="bg-orange-700 text-white px-5 py-3 rounded-l-lg">
                                    -
                                </button>

                                <div class="bg-orange-500 text-white px-6 flex items-center justify-center font-bold min-w-[60px]">
                                    <span x-text="quantity"></span>
                                </div>

                                <button
                                    @click="quantity++; updateQty('{{ $id }}', quantity)"
                                    class="bg-orange-700 text-white px-5 py-3 rounded-r-lg">
                                    +
                                </button>

                            </div>

                        </div>

                    </div>

                    <!--  Remove -->
                    <div class="flex flex-row md:flex-col justify-between md:items-end items-center gap-4">

                        <button
                            class="remove-cart-btn"
                            data-id="{{ $id }}">

                            <i class="fa-regular fa-trash-can text-xl text-gray-500 hover:text-red-500 transition"></i>

                        </button>

                    </div>

                </div>

            </div>

        </div>

    @endforeach

@else

    <div class="bg-white rounded-xl shadow p-10 text-center">

        <p class="text-lg text-gray-500">
            Your cart is empty.
        </p>

    </div>

@endif