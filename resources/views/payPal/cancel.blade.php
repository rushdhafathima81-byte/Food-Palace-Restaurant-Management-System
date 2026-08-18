@extends('main.layouts.app')

@section('content')

<div class="min-h-[600px] flex items-center justify-center bg-gray-50 px-4">

```
<div class="w-full max-w-lg bg-white rounded-2xl shadow-lg p-10 text-center">

    {{-- Cancel Icon --}}
    <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-red-100 flex items-center justify-center">
        <span class="text-4xl">❌</span>
    </div>

    {{-- Title --}}
    <h1 class="text-3xl font-bold text-red-500 mb-3">
        Payment Cancelled
    </h1>

    {{-- Message --}}
    <p class="text-gray-600 text-lg mb-2">
        Your PayPal payment was cancelled.
    </p>

    <p class="text-gray-500 mb-8">
        No payment has been charged to your account.
    </p>

    {{-- Buttons --}}
    <div class="flex flex-col sm:flex-row gap-4 justify-center">

        <a href="{{ route('checkout') }}"
           class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-semibold px-7 py-3 rounded-lg transition">
            Back to Checkout
        </a>

        <a href="{{ route('home') }}"
           class="inline-block border border-gray-300 hover:bg-gray-100 text-gray-700 font-semibold px-7 py-3 rounded-lg transition">
            Back to Home
        </a>

    </div>

</div>
```

</div>

@endsection
