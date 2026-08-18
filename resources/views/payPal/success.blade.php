@extends('main.layouts.app')

@section('content')

<div class="min-h-[600px] flex items-center justify-center bg-gray-50 px-4">

```
<div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-10 text-center">

    {{-- Success Icon --}}
    <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-green-100 flex items-center justify-center">
        <span class="text-4xl">✅</span>
    </div>

    {{-- Title --}}
    <h1 class="text-3xl font-bold text-green-600 mb-3">
        Payment Successful!
    </h1>

    {{-- Message --}}
    <p class="text-gray-600 text-lg mb-2">
        Your payment has been completed successfully.
    </p>

    <p class="text-gray-500 mb-8">
        Thank you for your order. Your payment has been received securely through PayPal.
    </p>

    {{-- Payment Status --}}
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-8">
        <div class="flex justify-between items-center">
            <span class="text-gray-600 font-medium">
                Payment Status
            </span>

            <span class="text-green-600 font-bold">
                Paid
            </span>
        </div>

        @isset($paypalOrderId)
            <div class="flex justify-between items-center mt-2">
                <span class="text-gray-600 text-sm">
                    Transaction
                </span>

                <span class="text-gray-500 text-xs">
                    {{ $paypalOrderId }}
                </span>
            </div>
        @endisset
    </div>

    {{-- Buttons --}}
    <div class="flex flex-col sm:flex-row gap-4 justify-center">

        <a href="{{ route('home') }}"
           class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-semibold px-7 py-3 rounded-lg transition">
            Continue Shopping
        </a>

        <a href="{{ route('checkout') }}"
           class="inline-block border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold px-7 py-3 rounded-lg transition">
            Back to Checkout
        </a>

    </div>

</div>
```

</div>

@endsection
