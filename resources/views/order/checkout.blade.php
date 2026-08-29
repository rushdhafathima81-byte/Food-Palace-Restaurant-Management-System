@extends('main.layouts.app')
@section('content')

    <!-- <div class="flex items-center gap-5">
          <div class="relative">
            <span class="text-2xl">🛒</span>
            <span class="absolute -top-2 -right-2.5 bg-orange-500 text-white text-[11px] font-bold w-[18px] h-[18px] rounded-full flex items-center justify-center">2</span>
          </div>
          <img class="w-9 h-9 rounded-full object-cover bg-gray-200" src="https://i.pravatar.cc/72?img=47" alt="avatar">
          <span class="text-gray-400 text-xs">▾</span>
        </div>
      </div> -->

    <!-- PAGE -->
    <form action="{{ route('order.store') }}" method="POST">
        @csrf
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="flex flex-col lg:flex-row gap-6 px-10 py-8 items-start">

            <!-- LEFT PANEL -->
            <div class="flex-1 w-full border border-gray-200 rounded-md px-10 py-8">
                <h2 class="text-2xl font-extrabold mb-6">Customer Information</h2>

                <div class="flex flex-col sm:flex-row gap-6 mb-5">
                    <div class="flex-1 flex flex-col">
                        <label class="text-sm mb-2">Full Name</label>
                        <input type="text" name="customer_name" value="{{ optional(auth()->user())->full_name }}" readonly
                            class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 w-full">
                    </div>

                    <div class="flex-1 flex flex-col">
                        <label class="text-sm mb-2">Mobile Number</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number ?? '') }}"
                            class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 w-full">
                    </div>
                </div>

                <div class="mb-5">
                    <label class="text-sm mb-2 block">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                        class="border border-gray-200 bg-gray-50 rounded-md px-3.5 py-3 w-full">
                </div>

                <p class="text-sm mb-3.5 ">
                    If these details are incorrect,
                    <a href="{{ route('profile.edit') }}" class="text-orange-500 font-semibold hover:underline"
                        style="color: orange;">please click here to update your details</a>
                </p>

                <div class="flex items-center gap-2.5 mb-8">
                    <input type="checkbox" class="w-4 h-4 accent-orange-500">
                    <span class="text-sm font-bold">I Confirm these details are correct</span>
                </div>

                <!-- <h3 class="text-xl font-extrabold mb-5">
                    Order Details
                </h3> -->

                @if($type == 'dine_in')

                    @include('order.dinein')

                @elseif($type == 'take_away')

                    @include('order.takeaway')

                @elseif($type == 'home_delivery')

                    @include('order.homedelivery')

                @elseif($type == 'table_reservation')

                    @include('order.treservation')

                @endif

                {{-- Payment Method --}}

                <div class="mt-8 pt-6 border-t border-gray-200">

                    <h3 class="text-lg font-extrabold text-orange-500 mb-4">
                        Payment Method
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                        {{-- Cash on Delivery --}}
                        <label
                            class="flex items-center gap-2 border border-gray-200 rounded-md px-4 py-4 cursor-pointer hover:border-orange-400 hover:bg-orange-50 transition">

                            <input type="radio" name="payment_method" value="cash_on_delivery"  id="cashOnDelivery" checked
                                class="w-4 h-4 accent-orange-500 flex-shrink-0">

                            <span class="text-xl">💵</span>

                            <span class="font-semibold text-sm">
                                Cash on Delivery
                            </span>

                        </label>
                        


                        {{-- Bank Transfer --}}
                        <label
                            class="flex items-center gap-2 border border-gray-200 rounded-md px-4 py-4 cursor-pointer hover:border-orange-400 hover:bg-orange-50 transition">

                            <input type="radio" name="payment_method" value="bank_transfer" id="bankTransfer"
                                class="w-4 h-4 accent-orange-500 flex-shrink-0">

                            <span class="text-xl">🏦</span>

                            <span class="font-semibold text-sm">
                                Bank Transfer
                            </span>

                        </label>

                        {{-- Card Payment --}}
                        <label
                            class="flex items-center gap-2 border border-gray-200 rounded-md px-4 py-4 cursor-pointer hover:border-orange-400 hover:bg-orange-50 transition">

                            <input type="radio" name="payment_method" value="card" id="cardPayment"
                                class="w-4 h-4 accent-orange-500 flex-shrink-0">

                            <span class="text-xl">💳</span>

                            <span class="font-semibold text-sm">
                                Online Payment
                            </span>

                        </label>


                        <!-- {{-- Online Payment --}}
                        <label
                            class="flex items-center gap-2 border border-gray-200 rounded-md px-4 py-4 cursor-pointer hover:border-orange-400 hover:bg-orange-50 transition">

                            <input type="radio" name="payment_method" value="online"
                                class="w-4 h-4 accent-orange-500 flex-shrink-0">

                            <span class="text-xl">🖥️</span>

                            <span class="font-semibold text-sm">
                                Online Payment
                            </span>

                        </label> -->

                    </div>


                    {{-- Place Order --}}
                    <div class="flex justify-center mt-6">

                        <button
                            type="submit"
                            class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-12 py-3 rounded-md transition"
                        >
                            Place Order
                        </button>

                    </div>

                </div>

                {{-- Bank Transfer Details --}}
                <div id="bankTransferDetails"
                    class="hidden mt-5 p-5 border border-orange-200 rounded-lg bg-orange-50">

                    <h4 class="font-bold text-lg mb-4">
                        Bank Transfer Details
                    </h4>

                    <div class="space-y-2 text-sm">
                        <p>
                            <strong>Bank Name:</strong> ABC Bank
                        </p>

                        <p>
                            <strong>Account Name:</strong> Food Palace
                        </p>

                        <p>
                            <strong>Account Number:</strong> 1234567890
                        </p>

                        <p>
                            <strong>Branch:</strong> Colombo
                        </p>
                    </div>

                    <p class="mt-4 text-sm text-gray-600">
                        Please complete the bank transfer using the above details.
                        Keep your payment receipt for verification.
                    </p>

                </div>

            </div>

            <!-- RIGHT PANEL -->
            <div class="w-full lg:w-[380px] flex-shrink-0">
                <h2 class="text-2xl font-bold mb-6">
                    Order Summary
                </h2>
                <!-- <div class="mb-6">
                    <p class="text-orange-500">
                        {{ ucwords(str_replace('_', ' ', $type)) }}
                    </p>
                </div>     -->

                @include('order.ordersummary')

                <hr />

            </div>

        </div>
  </form>  
  <!-- Payment Gateway Popup -->
<!-- <div
    id="paymentGatewayModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50"
>
    <div class="bg-white rounded-xl w-full max-w-md p-6 shadow-xl">

        <div class="flex justify-between items-center mb-5">
            <h2 class="text-xl font-bold">
                Select Payment Gateway
            </h2>

            <button
                type="button"
                id="closePaymentModal"
                class="text-gray-500 hover:text-red-500 text-xl"
            >
                ✕
            </button>
        </div>

        <p class="text-sm text-gray-500 mb-5">
            Choose your preferred payment gateway
        </p> -->


        <!-- Stripe -->
        <!-- <button
            type="button"
            id="stripeGateway"
            class="w-full border border-gray-200 rounded-lg p-4 mb-3 flex items-center gap-4 hover:border-orange-500 hover:bg-orange-50 transition"
        >
            <span class="text-2xl">💳</span>

            <div class="text-left">
                <p class="font-bold">Stripe</p>
                <p class="text-sm text-gray-500">
                    Pay securely using Stripe
                </p>
            </div>
        </button> -->


        <!-- PayHere -->
        <!-- <button
            type="button"
            id="payhereGateway"
            class="w-full border border-gray-200 rounded-lg p-4 mb-3 flex items-center gap-4 hover:border-orange-500 hover:bg-orange-50 transition"
        >
            <span class="text-2xl">💳</span>

            <div class="text-left">
                <p class="font-bold">PayHere</p>
                <p class="text-sm text-gray-500">
                    Pay using PayHere
                </p>
            </div>
        </button> -->


        <!-- PayPal -->
        <!-- <button
            type="button"
            id="paypalGateway"
            class="w-full border border-gray-200 rounded-lg p-4 flex items-center gap-4 hover:border-orange-500 hover:bg-orange-50 transition"
        >
            <span class="text-2xl">💰</span>
    </form>-->
   <!-- Payment Gateway Popup -->
<div
    id="paymentGatewayModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50"
>
    <div class="bg-white rounded-xl w-full max-w-md p-6 shadow-xl">

        <div class="flex justify-between items-center mb-5">
            <h2 class="text-xl font-bold">
                Select Payment Gateway
            </h2>

            <button
                type="button"
                id="closePaymentModal"
                class="text-gray-500 hover:text-red-500 text-xl"
            >
                ✕
            </button>
        </div>

        <p class="text-sm text-gray-500 mb-5">
            Choose your preferred payment gateway
        </p>

        {{-- Stripe --}}
        @if(isset($gateways['stripe']))
        <button
            type="button"
            id="stripeGateway"
            class="w-full border border-gray-200 rounded-lg p-4 mb-3 flex items-center gap-4 hover:border-orange-500 hover:bg-orange-50 transition"
        >
            <span class="text-2xl">💳</span>
            <div class="text-left">
                <p class="font-bold">Stripe</p>
                <p class="text-sm text-gray-500">Pay securely using Stripe</p>
            </div>
        </button>
        @endif

        {{-- PayHere --}}
        @if(isset($gateways['payhere']))
        <button
            type="button"
            id="payhereGateway"
            class="w-full border border-gray-200 rounded-lg p-4 mb-3 flex items-center gap-4 hover:border-orange-500 hover:bg-orange-50 transition"
        >
            <span class="text-2xl">💳</span>
            <div class="text-left">
                <p class="font-bold">PayHere</p>
                <p class="text-sm text-gray-500">Pay using PayHere</p>
            </div>
        </button>
        @endif

        {{-- PayPal --}}
        @if(isset($gateways['paypal']))
        <button
            type="button"
            id="paypalGateway"
            class="w-full border border-gray-200 rounded-lg p-4 flex items-center gap-4 hover:border-orange-500 hover:bg-orange-50 transition"
        >
            <span class="text-2xl">💰</span>
            <div class="text-left">
                <p class="font-bold">PayPal</p>
                <p class="text-sm text-gray-500">Pay using PayPal</p>
            </div>
        </button>
        @endif

        
        
        {{-- CyberSource --}}
        @if(isset($gateways['cybersource']))
        <button
            type="button"
            id="cybersourceGateway"
            class="w-full border border-gray-200 rounded-lg p-4 mb-3 flex items-center gap-4 hover:border-orange-500 hover:bg-orange-50 transition"
        >
            <span class="text-2xl">💳</span>

            <div class="text-left">
                <p class="font-bold">CyberSource</p>
                <p class="text-sm text-gray-500">
                    Pay using CyberSource
                </p>
            </div>
        </button>
        @endif

        @if($gateways->isEmpty())
            <p class="text-center text-gray-400 text-sm py-6">
                No payment gateways available right now. Please try again later.
            </p>
        @endif

    </div>
</div>

@if(session('qr_session_id'))

    <div class="mt-4">

        <form
            action="{{ route('qr.order.place') }}"
            method="POST"
        >
            @csrf

            <button type="submit">
                Place Order
            </button>
        </form>


        <a
            href="{{ route('qr.finish') }}"
            class="btn btn-primary"
        >
            Finish & Pay
        </a>

    </div>

@endif


<script>

    const checkoutForm = document.querySelector('form[action="{{ route('order.store') }}"]');
    const cardPayment = document.getElementById('cardPayment');
    const paymentGatewayModal = document.getElementById('paymentGatewayModal');
    const closePaymentModal = document.getElementById('closePaymentModal');

    function submitGateway(gateway) {
        if (!checkoutForm || !cardPayment) return;

        // The selected gateway is sent through the same order.store endpoint,
        // together with ALL checkout fields. OrderController stores them in session
        // before redirecting to the external gateway.
        cardPayment.value = gateway;
        cardPayment.checked = true;
        checkoutForm.submit();
    }

    cardPayment?.addEventListener('change', function () {
        if (this.checked) {
            paymentGatewayModal?.classList.remove('hidden');
        }
    });

    closePaymentModal?.addEventListener('click', function () {
        paymentGatewayModal?.classList.add('hidden');
        cardPayment.checked = false;
        cardPayment.value = 'card';
    });

    document.getElementById('stripeGateway')?.addEventListener('click', function () {
        submitGateway('stripe');
    });

    document.getElementById('payhereGateway')?.addEventListener('click', function () {
        submitGateway('payhere');
    });

    
    // const payhereBtn = document.getElementById('payhereGateway');
    //     if (payhereBtn) {
    //         payhereBtn.addEventListener('click', function () {

    //             const total = {{ $total }};
    //             const type = "{{ $type }}";

    //             window.location.href =
    //                 "http://localhost:8000/payment/checkout" +
    //                 "?total=" + total +
    //                 "&type=" + encodeURIComponent(type);

    //         });
    // }

    document.getElementById('paypalGateway')?.addEventListener('click', function () {
        submitGateway('paypal');
    });

    document.getElementById('cybersourceGateway')?.addEventListener('click', function () {
        submitGateway('cybersource');
    });

    const bankTransfer = document.querySelector(
        'input[name="payment_method"][value="bank_transfer"]'
    );

    // const payhereBtn = document.getElementById('payhereGateway');
    // if (payhereBtn) {
    //     payhereBtn.addEventListener('click', function () {

    //         const total = {{ $total }};
    //         const type = "{{ $type }}";

    //         window.location.href =
    //             "http://localhost:8000/payment/checkout" +
    //             "?total=" + total +
    //             "&type=" + encodeURIComponent(type);

    //     });
    // }


    const payhereBtn = document.getElementById('payhereGateway');

        if (payhereBtn) {
            payhereBtn.addEventListener('click', function () {

                const total = {{ $total }};
                const type = "{{ $type }}";

                const checkoutUrl = "{{ url('/payment/checkout') }}";

                window.location.href =
                    checkoutUrl +
                    "?total=" + total +
                    "&type=" + encodeURIComponent(type);

            });
        }
    const bankTransferDetails = document.getElementById(
        'bankTransferDetails'
    );

    function toggleBankTransferDetails() {

        if (bankTransfer?.checked) {
            bankTransferDetails?.classList.remove('hidden');
        } else {
            bankTransferDetails?.classList.add('hidden');
        }

    }

    bankTransfer?.addEventListener('change', toggleBankTransferDetails);

    /*
    |--------------------------------------------------------------------------
    | PayHere
    |--------------------------------------------------------------------------
    */

    // const payhereBtn = document.getElementById('payhereGateway');
    // if (payhereBtn) {
    //     payhereBtn.addEventListener('click', function () {

    //         const total = {{ $total }};
    //         const type = "{{ $type }}";

    //         window.location.href =
    //             "http://localhost:8000/payment/checkout" +
    //             "?total=" + total +
    //             "&type=" + encodeURIComponent(type);

    //     });
    // }


    const payhereBtn = document.getElementById('payhereGateway');

        if (payhereBtn) {
            payhereBtn.addEventListener('click', function () {

                const total = {{ $total }};
                const type = "{{ $type }}";

                const checkoutUrl = "{{ url('/payment/checkout') }}";

                window.location.href =
                    checkoutUrl +
                    "?total=" + total +
                    "&type=" + encodeURIComponent(type);

            });
        }
    document.querySelectorAll('input[name="payment_method"]').forEach(input => {

        input.addEventListener('change', function () {
            toggleBankTransferDetails();
        });

    });

    toggleBankTransferDetails();
</script>

@endsection