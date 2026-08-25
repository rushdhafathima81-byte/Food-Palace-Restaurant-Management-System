@extends('main.layouts.app')

@section('content')
<div class="max-w-2xl mx-auto py-16 px-6 text-center">
    <div class="bg-white border border-gray-200 rounded-xl p-8 shadow-sm">
        <div class="text-5xl mb-4">✅</div>
        <h1 class="text-3xl font-bold mb-3">Order Placed Successfully</h1>

        @if($order)
            <p class="text-gray-600 mb-2">
                Order #{{ $order->id }} has been received.
            </p>
            <p class="text-gray-500 mb-6">
                Payment method: {{ ucwords(str_replace('_', ' ', $order->payment_method)) }}
            </p>
        @endif

        <a href="{{ route('home') }}"
           class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-3 rounded-md">
            Continue Shopping
        </a>
    </div>
</div>
@endsection
