@extends('dashboard.layouts.app')

@section('content')

<div class="max-w-md mx-auto py-6 px-4">

    {{-- Header --}}
    <div class="mb-5">
        <h2 class="text-xl font-bold text-gray-900">
            {{ ucfirst($gateway) }} Settings
        </h2>

        <p class="mt-1 text-xs text-gray-500">
            Configure your {{ ucfirst($gateway) }} credentials.
        </p>
    </div>


    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
            <ul class="list-disc list-inside text-xs text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3">
            <p class="text-xs font-medium text-green-700">
                {{ session('success') }}
            </p>
        </div>
    @endif


    {{-- Error Message --}}
    @if(session('error'))
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
            <p class="text-xs font-medium text-red-700">
                {{ session('error') }}
            </p>
        </div>
    @endif


    {{-- Settings Card --}}
    <div class="bg-white border border-gray-200 rounded-lg shadow-sm">

        <div class="px-5 py-5">

            <form
                action="{{ route('admin.payment-gateways.update', $gateway) }}"
                method="POST"
                class="space-y-4"
            >

                @csrf
                @method('PUT')


                {{-- PAYHERE --}}
                @if($gateway === 'payhere')

                    <div>
                        <label
                            for="merchant_id"
                            class="block text-xs font-semibold text-gray-700 mb-1.5"
                        >
                            Merchant ID
                        </label>

                        <input
                            type="text"
                            id="merchant_id"
                            name="merchant_id"
                            value="{{ old('merchant_id', $setting->merchant_id) }}"
                            placeholder="Enter Merchant ID"
                            class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-sm
                                   focus:border-orange-500 focus:ring-1 focus:ring-orange-500
                                   outline-none transition"
                            required
                        >
                    </div>


                    <div>
                        <label
                            for="merchant_secret"
                            class="block text-xs font-semibold text-gray-700 mb-1.5"
                        >
                            Merchant Secret
                        </label>

                        <input
                            type="password"
                            id="merchant_secret"
                            name="merchant_secret"
                            placeholder="{{ $setting->merchant_secret
                                ? '•••••••• (leave blank to keep current)'
                                : 'Enter Merchant Secret' }}"
                            class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-sm
                                   focus:border-orange-500 focus:ring-1 focus:ring-orange-500
                                   outline-none transition"
                        >
                    </div>

                @endif


                {{-- STRIPE --}}
                @if($gateway === 'stripe')

                    <div>
                        <label
                            for="publishable_key"
                            class="block text-xs font-semibold text-gray-700 mb-1.5"
                        >
                            Publishable Key
                        </label>

                        <input
                            type="text"
                            id="publishable_key"
                            name="publishable_key"
                            value="{{ old('publishable_key', $setting->publishable_key) }}"
                            placeholder="Enter Publishable Key"
                            class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-sm
                                   focus:border-orange-500 focus:ring-1 focus:ring-orange-500
                                   outline-none transition"
                            required
                        >
                    </div>


                    <div>
                        <label
                            for="secret_key"
                            class="block text-xs font-semibold text-gray-700 mb-1.5"
                        >
                            Secret Key
                        </label>

                        <input
                            type="password"
                            id="secret_key"
                            name="secret_key"
                            placeholder="{{ $setting->secret_key
                                ? '•••••••• (leave blank to keep current)'
                                : 'Enter Secret Key' }}"
                            class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-sm
                                   focus:border-orange-500 focus:ring-1 focus:ring-orange-500
                                   outline-none transition"
                        >
                    </div>


                    <div>
                        <label
                            for="webhook_secret"
                            class="block text-xs font-semibold text-gray-700 mb-1.5"
                        >
                            Webhook Secret
                        </label>

                        <input
                            type="password"
                            id="webhook_secret"
                            name="webhook_secret"
                            placeholder="{{ $setting->webhook_secret
                                ? '•••••••• (leave blank to keep current)'
                                : 'Enter Webhook Secret' }}"
                            class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-sm
                                   focus:border-orange-500 focus:ring-1 focus:ring-orange-500
                                   outline-none transition"
                        >
                    </div>

                @endif


                {{-- PAYPAL --}}
                @if($gateway === 'paypal')

                    <div>
                        <label
                            for="client_id"
                            class="block text-xs font-semibold text-gray-700 mb-1.5"
                        >
                            Client ID
                        </label>

                        <input
                            type="text"
                            id="client_id"
                            name="client_id"
                            value="{{ old('client_id', $setting->client_id) }}"
                            placeholder="Enter Client ID"
                            class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-sm
                                   focus:border-orange-500 focus:ring-1 focus:ring-orange-500
                                   outline-none transition"
                            required
                        >
                    </div>


                    <div>
                        <label
                            for="client_secret"
                            class="block text-xs font-semibold text-gray-700 mb-1.5"
                        >
                            Client Secret
                        </label>

                        <input
                            type="password"
                            id="client_secret"
                            name="client_secret"
                            placeholder="{{ $setting->client_secret
                                ? '•••••••• (leave blank to keep current)'
                                : 'Enter Client Secret' }}"
                            class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-sm
                                   focus:border-orange-500 focus:ring-1 focus:ring-orange-500
                                   outline-none transition"
                        >
                    </div>

                @endif


                {{-- CYBERSOURCE --}}
                @if($gateway === 'cybersource')

                    <div>
                        <label
                            for="merchant_id"
                            class="block text-xs font-semibold text-gray-700 mb-1.5"
                        >
                            Merchant ID
                        </label>

                        <input
                            type="text"
                            id="merchant_id"
                            name="merchant_id"
                            value="{{ old('merchant_id', $setting->merchant_id) }}"
                            placeholder="Enter Merchant ID"
                            class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-sm
                                   focus:border-orange-500 focus:ring-1 focus:ring-orange-500
                                   outline-none transition"
                            required
                        >
                    </div>


                    <div>
                        <label
                            for="api_key"
                            class="block text-xs font-semibold text-gray-700 mb-1.5"
                        >
                            API Key
                        </label>

                        <input
                            type="text"
                            id="api_key"
                            name="api_key"
                            value="{{ old('api_key', $setting->api_key) }}"
                            placeholder="Enter API Key"
                            class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-sm
                                   focus:border-orange-500 focus:ring-1 focus:ring-orange-500
                                   outline-none transition"
                        >
                    </div>


                    <div>
                        <label
                            for="shared_secret"
                            class="block text-xs font-semibold text-gray-700 mb-1.5"
                        >
                            Shared Secret
                        </label>

                        <input
                            type="password"
                            id="shared_secret"
                            name="shared_secret"
                            placeholder="{{ $setting->shared_secret
                                ? '•••••••• (leave blank to keep current)'
                                : 'Enter Shared Secret' }}"
                            class="w-full rounded-md border border-gray-300 px-3 py-2.5 text-sm
                                   focus:border-orange-500 focus:ring-1 focus:ring-orange-500
                                   outline-none transition"
                        >
                    </div>

                @endif


                {{-- SANDBOX --}}
                <!-- <div class="pt-3 border-t border-gray-100">

                    <label class="flex items-center gap-2.5 cursor-pointer">

                        <input
                            type="checkbox"
                            name="sandbox_mode"
                            value="1"
                            {{ old('sandbox_mode', $setting->sandbox_mode) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-gray-300 text-orange-500
                                   focus:ring-orange-500"
                        >

                        <div>
                            <span class="block text-xs font-semibold text-gray-700">
                                Sandbox / Test Mode
                            </span>

                            <span class="block text-[11px] text-gray-500">
                                Use test credentials and transactions.
                            </span>
                        </div>

                    </label>

                </div> -->


                {{-- BUTTONS --}}
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">

                    <a
                        href="{{ route('admin.payment-gateways.index') }}"
                        class="px-4 py-2 rounded-md border border-gray-300
                               text-xs font-semibold text-gray-700
                               hover:bg-gray-50 transition"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                       class="px-4 py-2 rounded-md border border-gray-300
                               text-xs font-semibold text-gray-700
                               hover:bg-gray-50 transition"
                    >
                       <i class="fa-solid fa-floppy-disk mr-1.5 text-gray-800"></i></i></i>
                        Save Credentials
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection