<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Checkout</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- PayHere -->
    <script src="https://www.payhere.lk/lib/payhere.js"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-orange-100 via-white to-red-100">

    <!-- Main Container -->
    <div class="min-h-screen flex items-center justify-center px-4 py-6 sm:px-6">

        <!--
            WIDTH:
            Mobile  -> Full width
            Tablet  -> Responsive
            Laptop  -> max-w-3xl (768px)
        -->
        <div class="w-full max-w-3xl mx-auto">

            <!-- Payment Icon -->
            <div class="flex justify-center mb-[-38px] relative z-10">

                <div class="w-20 h-20
                            rounded-full
                            bg-gradient-to-r from-orange-500 to-red-500
                            flex items-center justify-center
                            shadow-xl
                            border-4 border-white">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-10 h-10 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">

                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M3 10h18M7 15h2m2 0h2m-8 4h12a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />

                    </svg>

                </div>

            </div>


            <!-- Checkout Card -->
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">


                <!-- Header -->
                <div class="bg-gradient-to-r from-orange-500 via-red-500 to-pink-500
                            px-6 sm:px-10
                            pt-14 pb-7
                            text-center text-white">

                    <p class="text-xs sm:text-sm uppercase tracking-widest opacity-90">
                        Restaurant Checkout
                    </p>

                    <h1 class="text-2xl sm:text-3xl
                               font-bold mt-2">

                        Complete Your Payment

                    </h1>

                    <p class="text-white/80 mt-2 text-sm">
                        Secure payment powered by PayHere
                    </p>

                </div>


                <!-- Content -->
                <div class="p-5 sm:p-8">


                    <!-- Amount -->
                    <div class="bg-gradient-to-r from-orange-50 to-red-50
                                rounded-2xl
                                p-5 sm:p-6
                                text-center
                                border border-orange-100">

                        <p class="text-gray-500 text-sm font-medium">
                            Total Amount
                        </p>

                        <div class="mt-2">

                            <span class="text-3xl sm:text-4xl
                                         font-extrabold text-gray-800">

                                Rs. {{ $amount }}

                            </span>

                        </div>

                        <div class="mt-2">

                            <span class="inline-block
                                         bg-orange-100
                                         text-orange-600
                                         px-3 py-1
                                         rounded-full
                                         text-xs
                                         font-semibold">

                                {{ $currency }}

                            </span>

                        </div>

                    </div>


                    <!-- Order Details -->
                    <div class="mt-6 space-y-4">


                        <!-- Order ID -->
                        <div class="flex flex-col
                                    sm:flex-row
                                    sm:justify-between
                                    sm:items-center
                                    gap-1
                                    pb-3
                                    border-b border-gray-100">

                            <span class="text-gray-500 text-sm">
                                Order ID
                            </span>

                            <span class="font-semibold
                                         text-gray-800
                                         text-sm
                                         break-all">

                                #{{ $order_id }}

                            </span>

                        </div>


                        <!-- Payment Method -->
                        <div class="flex justify-between items-center">

                            <span class="text-gray-500 text-sm">
                                Payment Method
                            </span>

                            <span class="flex items-center gap-2
                                         font-semibold
                                         text-gray-800
                                         text-sm">

                                <span class="w-2 h-2
                                             bg-green-500
                                             rounded-full">
                                </span>

                                PayHere

                            </span>

                        </div>

                    </div>


                    <!-- Pay Button -->
                    <button
                        onclick="pay()"
                        class="w-full
                               mt-7
                               py-4
                               px-6
                               bg-gradient-to-r
                               from-orange-500
                               to-red-500
                               hover:from-orange-600
                               hover:to-red-600
                               text-white
                               font-bold
                               text-base sm:text-lg
                               rounded-2xl
                               shadow-lg
                               shadow-orange-200
                               transition-all
                               duration-200
                               hover:-translate-y-1
                               hover:shadow-xl
                               active:translate-y-0">

                        <span class="flex items-center justify-center gap-3">

                            <!-- Lock Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-5 h-5"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor">

                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2V11a2 2 0 00-2-2H6a2 2 0 00-2 2v8a2 2 0 002 2zM8 9V7a4 4 0 118 0v2" />

                            </svg>

                            Pay Rs. {{ $amount }}

                        </span>

                    </button>


                    <!-- Security -->
                    <div class="mt-5
                                flex items-center justify-center
                                gap-2
                                text-gray-400
                                text-xs">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="w-4 h-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 15v2m-6 4h12a2 2 0 002-2V11a2 2 0 00-2-2H6a2 2 0 00-2 2v8a2 2 0 002 2zM8 9V7a4 4 0 118 0v2" />

                        </svg>

                        <span>
                            Secure & encrypted payment
                        </span>

                    </div>

                </div>


                <!-- Footer -->
                <div class="bg-gray-50
                            px-5 sm:px-8
                            py-4
                            text-center
                            border-t">

                    <p class="text-xs text-gray-400">
                        Thank you for ordering with us ❤️
                    </p>

                </div>

            </div>

        </div>

    </div>


    <!-- PayHere JavaScript -->
    <script>

        // Payment Completed
        payhere.onCompleted = function (orderId) {

            console.log(
                "Payment completed. OrderID:" + orderId
            );

        };


        // Payment Dismissed
        payhere.onDismissed = function () {

            console.log("Payment dismissed");

            window.location.href =
                "{{ route('payment.cancel', ['order_id' => $order_id]) }}";

        };


        // Payment Error
        payhere.onError = function (error) {

            console.log(
                "Error:" + error
            );

            window.location.href =
                "{{ route('payment.cancel', ['order_id' => $order_id]) }}";

        };


        // Start Payment
        function pay() {

            var payment = {

                sandbox: true,

                merchant_id: "{{ $merchant_id }}",

                return_url:
                    "{{ route('payment.success', ['order_id' => $order_id]) }}",

                cancel_url:
                    "{{ route('payment.cancel', ['order_id' => $order_id]) }}",

                notify_url:
                    "{{ route('payhere.notify') }}",

            // var payment = {
            //     sandbox: true,
            //     merchant_id: "{{ $merchant_id }}",
            //     return_url: "{{ route('payment.success', ['order_id' => $order_id]) }}",
            //     cancel_url: "{{ route('payment.cancel', ['order_id' => $order_id]) }}",
            //     notify_url: "{{ route('payhere.notify') }}",
            //     order_id: "{{ $order_id }}",
            //     items: "Restaurant Order",
            //     amount: "{{ $amount }}",
            //     currency: "{{ $currency }}",
            //     hash: "{{ $hash }}",
            //     first_name: "Saman",
            //     last_name: "Perera",
            //     email: "samanp@gmail.com",
            //     phone: "0771234567",
            //     address: "No.1, Galle Road",
            //     city: "Colombo",
            //     country: "Sri Lanka",
            // };
            var payment = {
                sandbox: @json($sandbox),
                merchant_id: "{{ $merchant_id }}",
                return_url: "{{ route('payment.success', ['order_id' => $order_id]) }}",
                cancel_url: "{{ route('payment.cancel', ['order_id' => $order_id]) }}",
                // notify_url: "{{ route('payhere.notify') }}",
                notify_url: "{{ $notify_url }}",
                order_id: "{{ $order_id }}",

                items: "Restaurant Order",

                amount: "{{ $amount }}",

                currency: "{{ $currency }}",

                hash: "{{ $hash }}",

                first_name: "Saman",

                last_name: "Perera",

                email: "samanp@gmail.com",

                phone: "0771234567",

                address: "No.1, Galle Road",

                city: "Colombo",

                country: "Sri Lanka",

            };

            payhere.startPayment(payment);

        }

    </script>

</body>
</html>