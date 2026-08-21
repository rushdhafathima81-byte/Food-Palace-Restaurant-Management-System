@extends('dashboard.layouts.app')
@section('content')

<div class="max-w-lg mx-auto py-8">

    <h2 class="text-2xl font-extrabold mb-2">Add New Payment Gateway</h2>
    <p class="text-sm text-gray-500 mb-6">
        Add a new gateway and configure its credentials.
    </p>

    @if(session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded-md mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.payment-gateways.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="text-sm font-semibold mb-2 block">Gateway Name</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="e.g. PayHere, Stripe, PayPal"
                class="border border-gray-200 rounded-md px-3.5 py-3 w-full"
                required
            >
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="text-sm font-semibold mb-2 block">Merchant ID</label>
            <input
                type="text"
                name="merchant_id"
                value="{{ old('merchant_id') }}"
                placeholder="Enter Merchant ID (optional, add later)"
                class="border border-gray-200 rounded-md px-3.5 py-3 w-full"
            >
        </div>

        <div>
            <label class="text-sm font-semibold mb-2 block">Merchant Secret</label>
            <input
                type="password"
                name="merchant_secret"
                placeholder="Enter Merchant Secret (optional, add later)"
                class="border border-gray-200 rounded-md px-3.5 py-3 w-full"
            >
        </div>

        <div class="flex items-center gap-2.5">
            <input
                type="checkbox"
                name="sandbox_mode"
                value="1"
                checked
                class="w-4 h-4 accent-orange-500"
            >
            <span class="text-sm font-semibold">Sandbox / Test Mode</span>
        </div>

        <div class="flex gap-3 pt-4">
            <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold px-6 py-3 rounded-md transition">
                Add Gateway
            </button>
            <a href="{{ route('admin.payment-gateways.index') }}" class="px-6 py-3 rounded-md border border-gray-200 font-bold hover:bg-gray-50 transition">
                Cancel
            </a>
        </div>
    </form>

</div>

@endsection