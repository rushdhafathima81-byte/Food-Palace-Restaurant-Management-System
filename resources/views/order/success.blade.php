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

        @if(
            isset($order) &&
            $order->payment_method === 'bank_transfer' &&
            $order->payment &&
            !$order->payment->receipt
        )

            <div class="mt-6 p-6 border border-orange-200 rounded-lg bg-orange-50">

                <h3 class="text-lg font-bold mb-2">
                    Upload Bank Transfer Receipt
                </h3>

                <p class="text-sm text-gray-600 mb-4">
                    Please upload your bank transfer receipt so our admin can verify
                    your payment.
                </p>

                <form
                    action="{{ route('bank-transfer.receipt', $order->id) }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf

                    <input
                        type="file"
                        name="receipt"
                        accept=".jpg,.jpeg,.png,.pdf"
                        required
                        class="block w-full border border-gray-300 rounded-md p-2 mb-4"
                    >

                    @error('receipt')
                        <p class="text-red-500 text-sm mb-3">
                            {{ $message }}
                        </p>
                    @enderror

                    <button
                        type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-6 py-3 rounded-md"
                    >
                        Upload Receipt
                    </button>

                </form>

            </div>

        @endif

        @if($order->payment?->receipt)

            <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">

                <p class="font-semibold text-green-700">
                    Receipt uploaded successfully.
                </p>

                <p class="text-sm text-gray-600 mt-1">
                    Your payment is currently being verified by the admin.
                </p>

            </div>

        @endif

        <a href="{{ route('home') }}"
           class="inline-block bg-orange-500 hover:bg-orange-600 text-white font-semibold px-6 py-3 rounded-md">
            Continue Shopping
        </a>
    </div>
</div>
@endsection
