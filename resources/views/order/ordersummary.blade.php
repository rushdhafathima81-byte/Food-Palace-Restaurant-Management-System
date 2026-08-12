<div class="bg-white rounded-lg shadow-md p-6">

    {{-- Order Type --}}
    @if(!empty($type))

        <div class="flex justify-between items-center mb-5">

            <span class="text-gray-600">
                Order Type
            </span>

            <span class="font-semibold text-orange-500 capitalize">
                {{ str_replace('_', ' ', $type) }}
            </span>

        </div>

    @endif


    {{-- Items --}}
    <div class="space-y-4 mb-6">

        @forelse($cart as $item)

            <div class="flex justify-between items-center border-b pb-3">

                <div class="flex-1">

                    <h4 class="font-semibold text-gray-800">
                        {{ $item['name'] }}
                    </h4>

                    <p class="text-sm text-gray-500 mt-1">
                        Rs. {{ number_format($item['price'], 2) }}
                        ×
                        {{ $item['qty'] }}
                    </p>

                </div>

                <div class="text-right">

                    <span class="font-bold text-orange-500 whitespace-nowrap">
                        Rs.
                        {{ number_format(
                            $item['price'] * $item['qty'],
                            2
                        ) }}
                    </span>

                </div>

            </div>

        @empty

            <p class="text-center text-gray-500 py-4">
                Your cart is empty.
            </p>

        @endforelse

    </div>


    <hr class="my-5">


    {{-- Price Summary --}}
    <div class="space-y-3">

        {{-- Subtotal --}}
        <div class="flex justify-between">
            <span>Subtotal</span>

            <span>
                Rs. {{ number_format($subtotal, 2) }}
            </span>
        </div>


        {{-- Discount --}}
        @if($discount > 0)

            <div class="flex justify-between text-green-600">

                <span>Discount</span>

                <span class="font-semibold">
                    - Rs. {{ number_format($discount, 2) }}
                </span>

            </div>

        @endif


        {{-- Delivery --}}
        @if($deliveryFee > 0)

            <div class="flex justify-between">

                <span>Delivery Fee</span>

                <span>
                    Rs. {{ number_format($deliveryFee, 2) }}
                </span>

            </div>

        @endif


        {{-- Service Charge --}}
        @if($serviceCharge > 0)

            <div class="flex justify-between">

                <span>Service Charge</span>

                <span>
                    Rs. {{ number_format($serviceCharge, 2) }}
                </span>

            </div>

        @endif


        {{-- Tax --}}
        @if($tax > 0)

            <div class="flex justify-between">

                <span>Tax</span>

                <span>
                    Rs. {{ number_format($tax, 2) }}
                </span>

            </div>

        @endif

    </div>


    <hr class="my-5">


    {{-- Total --}}
    <div class="flex justify-between text-xl font-bold">

        <span>Total</span>

        <span class="text-orange-500">
            Rs. {{ number_format($total, 2) }}
        </span>

    </div>


    {{-- Estimated Time --}}
    @if(!empty($estimatedTime))

        <hr class="my-5">

        <div class="flex justify-between">

            <span>Estimated Time</span>

            <span class="font-semibold">
                {{ $estimatedTime }}
            </span>

        </div>

    @endif

</div>