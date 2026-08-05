<div class="bg-white rounded-lg shadow-md p-6">
    {{-- Cart Items --}}
    <div class="space-y-4 mb-6">

        @forelse($cart as $item)

            <div class="flex justify-between items-center border-b pb-3">

                {{-- Item Details --}}
                <div class="flex-1">

                    <h4 class="font-semibold text-gray-800">
                        {{ $item['name'] }}
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Rs. {{ number_format($item['price'],2) }}
                        ×
                        {{ $item['qty'] }}
                    </p>

                </div>

                {{-- Item Total --}}
                <div class="text-right">

                    <span class="font-bold text-orange-500 whitespace-nowrap">
                        Rs. {{ number_format($item['price'] * $item['qty'],2) }}
                    </span>

                </div>

            </div>

        @empty

            <div class="text-center py-4 text-gray-500">
                Your cart is empty.
            </div>

        @endforelse

    </div>

    <hr class="my-5">

    <div class="space-y-3">

        <div class="flex justify-between">
            <span>Subtotal</span>
            <span>Rs. {{ number_format($subtotal,2) }}</span>
        </div>

        @if($deliveryFee > 0)
        <div class="flex justify-between">
            <span>Delivery Fee</span>
            <span>Rs. {{ number_format($deliveryFee,2) }}</span>
        </div>
        @endif

        @if($serviceCharge > 0)
        <div class="flex justify-between">
            <span>Service Charge</span>
            <span>Rs. {{ number_format($serviceCharge,2) }}</span>
        </div>
        @endif

        @if($tax > 0)
        <div class="flex justify-between">
            <span>Tax</span>
            <span>Rs. {{ number_format($tax,2) }}</span>
        </div>
        @endif

    </div>

    <hr class="my-5">

    <div class="flex justify-between text-xl font-bold">
        <span>Total</span>

        <span class="text-orange-500">
            Rs. {{ number_format($total,2) }}
        </span>
    </div>

    @if(isset($estimatedTime))
        <hr class="my-5">

        <div class="flex justify-between">
            <span>Estimated Time</span>
            <span class="font-semibold">{{ $estimatedTime }}</span>
        </div>
    @endif
    <!-- {{-- Cart Items --}}
    <div class="mb-6">

        <div class="space-y-4">

            @forelse($cart as $item)

            <div class="flex items-center justify-between border-b pb-4">

                {{-- Left Side --}}
                <div class="flex items-center gap-3">

                    <img
                        src="{{ asset('dumy/'.$item['image']) }}"
                        alt="{{ $item['name'] }}"
                        class="w-16 h-16 rounded-lg object-cover border">

                    <div>

                        <h4 class="font-semibold">
                            {{ $item['name'] }}
                        </h4>

                        <p class="text-sm text-gray-500">
                            Qty : {{ $item['qty'] }}
                        </p>

                        <p class="text-sm text-gray-500">
                            Unit Price :
                            <span class="font-medium">
                                Rs. {{ number_format($item['price'],2) }}
                            </span>
                        </p>

                    </div>

                </div>

                {{-- Right Side --}}
                <div class="text-right">

                    <p class="text-sm text-gray-500">
                        Item Total
                    </p>

                    <p class="font-bold text-orange-500 text-lg">
                        Rs. {{ number_format($item['price'] * $item['qty'],2) }}
                    </p>

                </div>

            </div>

            @empty

                <div class="text-center text-gray-500 py-6">
                    Your cart is empty.
                </div>

            @endforelse

        </div>

    </div> -->
    <!-- {{-- Cart Items --}}
    <div class="mb-6">

        <div class="grid grid-cols-12 font-semibold text-gray-600 border-b pb-2 mb-3">
            <div class="col-span-5">Item</div>
            <div class="col-span-2 text-center">Qty</div>
            <div class="col-span-2 text-right">Price</div>
            <div class="col-span-3 text-right">Total</div>
        </div>

        @forelse($cart as $item)

            <div class="grid grid-cols-12 items-center py-3 border-b">

                <div class="col-span-5 font-medium">
                    {{ $item['name'] }}
                </div>

                <div class="col-span-2 text-center">
                    {{ $item['qty'] }}
                </div>

                <div class="col-span-2 text-right">
                    Rs. {{ number_format($item['price'],2) }}
                </div>

                <div class="col-span-3 text-right font-semibold text-orange-500">
                    Rs. {{ number_format($item['price'] * $item['qty'],2) }}
                </div>

            </div>

        @empty

            <p class="text-center text-gray-500 py-4">
                Your cart is empty.
            </p>

        @endforelse

    </div> -->

    

    

    <!-- {{-- Cart Items --}}
    <div class="space-y-4 mb-6">

        @forelse($cart as $item)

            <div class="flex justify-between items-start">

                <div>

                    <p class="font-medium">
                        {{ $item['name'] }}
                    </p>

                    <small class="text-gray-500">
                        Qty : {{ $item['qty'] }}
                    </small>

                </div>

                <div class="font-semibold">
                    Rs. {{ number_format($item['price'] * $item['qty'],2) }}
                </div>

            </div>

        @empty

            <p class="text-gray-500">
                Cart is empty.
            </p>

        @endforelse

    </div> -->

    <!-- <hr class="my-4">

    <div class="space-y-3">

        <div class="flex justify-between">
            <span>Subtotal</span>

            <span>
                Rs. {{ number_format($subtotal,2) }}
            </span>
        </div>

        @if($deliveryFee > 0)

        <div class="flex justify-between">
            <span>Delivery Fee</span>

            <span>
                Rs. {{ number_format($deliveryFee,2) }}
            </span>
        </div>

        @endif

        @if($serviceCharge > 0)

        <div class="flex justify-between">
            <span>Service Charge</span>

            <span>
                Rs. {{ number_format($serviceCharge,2) }}
            </span>
        </div>

        @endif

        @if($tax > 0)

        <div class="flex justify-between">
            <span>Tax</span>

            <span>
                Rs. {{ number_format($tax,2) }}
            </span>
        </div>

        @endif

    </div>

    <hr class="my-5">

    <div class="flex justify-between text-xl font-bold">

        <span>Total</span>

        <span class="text-orange-500">
            Rs. {{ number_format($total,2) }}
        </span>

    </div>
    <hr class="my-5"> -->

    <!-- @if(isset($estimatedTime))
        <hr class="my-5">

        <div class="flex justify-between">
            <span>Estimated Time</span>

            <span class="font-semibold">
                {{ $estimatedTime }}
            </span>
        </div>
    @endif -->

</div>
<!-- <div class="flex justify-between mb-3">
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
    </div> -->