@extends('main.layouts.app')

@section('content')

<div class="max-w-2xl mx-auto py-10">

    <h2 class="text-2xl font-bold mb-6">
        CyberSource Payment
    </h2>

    <p class="mb-4">
        You are being redirected to CyberSource Secure Acceptance.
    </p>

    <form
        id="cybersource_payment_form"
        action="https://testsecureacceptance.cybersource.com/pay"
        method="POST"
    >

        @foreach ($params as $name => $value)
            <input
                type="hidden"
                name="{{ $name }}"
                value="{{ $value }}"
            >
        @endforeach

        <input
            type="hidden"
            name="signature"
            value="{{ $signature }}"
        >

        <button
            type="submit"
            class="px-6 py-3 bg-orange-500 text-white rounded-lg"
        >
            Continue to CyberSource
        </button>

    </form>

</div>

@endsection