<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Cancelled</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

</head>


<body class="min-h-screen bg-gradient-to-br from-red-100 via-white to-orange-100">


    <!-- Main Container -->
    <div class="min-h-screen flex items-center justify-center px-4 py-6 sm:px-6">

        <!-- Card -->
        <div class="w-full max-w-3xl mx-auto">

            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">


                <!-- Header -->
                <div class="bg-gradient-to-r from-red-500 via-orange-500 to-pink-500
                            px-6 sm:px-10
                            py-8 sm:py-10
                            text-center text-white">

                    <!-- Cancel Icon -->
                    <div class="flex justify-center mb-4">

                        <div class="w-20 h-20
                                    rounded-full
                                    bg-white/20
                                    border-4 border-white/40
                                    flex items-center justify-center">

                            <span class="text-4xl">
                                ❌
                            </span>

                        </div>

                    </div>


                    <h1 class="text-2xl sm:text-3xl font-bold">

                        Payment Cancelled

                    </h1>


                    <p class="mt-2 text-white/90 text-sm sm:text-base">

                        Your payment was not completed.

                    </p>

                </div>


                <!-- Content -->
                <div class="p-5 sm:p-8 lg:p-10">


                    @if($order)

                        <!-- Order Details -->
                        <div class="bg-gradient-to-r from-red-50 to-orange-50
                                    border border-red-100
                                    rounded-2xl
                                    p-5 sm:p-6">


                            <!-- Order ID -->
                            <div class="flex flex-col
                                        sm:flex-row
                                        sm:justify-between
                                        sm:items-center
                                        gap-1
                                        pb-4
                                        border-b border-red-100">

                                <span class="text-gray-500 text-sm sm:text-base">

                                    Order ID

                                </span>

                                <span class="font-bold
                                             text-gray-800
                                             text-sm sm:text-base
                                             break-all">

                                    #{{ $order->order_id }}

                                </span>

                            </div>


                            <!-- Total -->
                            <div class="flex justify-between items-center pt-4">

                                <span class="text-gray-500 text-sm sm:text-base">

                                    Total Amount

                                </span>

                                <span class="text-xl sm:text-2xl
                                             font-extrabold
                                             text-red-600">

                                    Rs. {{ $order->total }}

                                </span>

                            </div>

                        </div>


                        <!-- Message -->
                        <div class="mt-6
                                    bg-yellow-50
                                    border border-yellow-200
                                    rounded-2xl
                                    p-4 sm:p-5
                                    text-center">

                            <div class="text-2xl mb-2">
                                ⚠️
                            </div>

                            <p class="text-gray-700 text-sm sm:text-base">

                                Your payment was not completed.
                                <br class="sm:hidden">

                                Please try again.

                            </p>

                        </div>

                    @else

                        <!-- No Order -->
                        <div class="text-center py-4">

                            <div class="text-5xl mb-4">
                                😕
                            </div>

                            <p class="text-gray-600">

                                Order details are not available.

                            </p>

                        </div>

                    @endif


                    <!-- Try Again Button -->
                    <a href="{{ route('checkout') }}"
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
                              flex items-center
                              justify-center
                              gap-3">

                        <span class="text-xl">
                            ↻
                        </span>

                        Try Again

                    </a>


                    <!-- Bottom Message -->
                    <div class="mt-5
                                text-center
                                text-xs sm:text-sm
                                text-gray-400">

                        You can retry your payment anytime.

                    </div>

                </div>


                <!-- Footer -->
                <div class="bg-gray-50
                            px-5 sm:px-8
                            py-4
                            text-center
                            border-t">

                    <p class="text-xs sm:text-sm text-gray-400">

                        Thank you for ordering with us ❤️

                    </p>

                </div>

            </div>

        </div>

    </div>

</body>

</html>