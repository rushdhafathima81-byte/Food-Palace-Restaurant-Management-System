@extends('main.layouts.app')

@section('content')

<div class="min-h-[500px] flex items-center justify-center">

    <div class="text-center">

        <div class="text-6xl mb-4">
            ❌
        </div>

        <h1 class="text-3xl font-bold text-red-500 mb-3">
            Payment Cancelled
        </h1>

        <p class="text-gray-600 mb-6">
            Your payment was cancelled.
        </p>

        <a href="{{ route('checkout') }}"
           class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-bold px-8 py-3 rounded-md">
            Back to Checkout
        </a>

    </div>

</div>

@endsection