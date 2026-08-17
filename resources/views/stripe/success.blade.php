@extends('main.layouts.app')

@section('content')

<div class="min-h-[500px] flex items-center justify-center">

    <div class="text-center">

        <div class="text-6xl mb-4">
            ✅
        </div>

        <h1 class="text-3xl font-bold text-green-600 mb-3">
            Payment Successful!
        </h1>

        <p class="text-gray-600 mb-6">
            Your payment has been completed successfully.
        </p>

        <a href="{{ route('home') }}"
           class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-bold px-8 py-3 rounded-md">
            Continue Shopping
        </a>

    </div>

</div>

@endsection