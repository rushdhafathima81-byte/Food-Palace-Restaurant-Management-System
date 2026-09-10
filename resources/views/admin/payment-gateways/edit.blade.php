@extends('dashboard.layouts.app')

@section('content')

<div class="container-fluid py-4">

{{-- Header --}}
<div class="mb-4">

    <div class="d-flex align-items-center gap-3 mb-2">

        <div
            class="d-flex align-items-center justify-content-center rounded-circle bg-primary-subtle"
            style="width:48px;height:48px;"
        >
            <i class="fa-solid fa-credit-card text-primary fs-5"></i>
        </div>

        <div>
            <h2 class="fw-bold mb-0">
                {{ ucfirst($gateway) }} Settings
            </h2>

            <p class="text-muted small mb-0">
                Configure your {{ ucfirst($gateway) }} payment credentials.
            </p>
        </div>

    </div>

</div>


{{-- Validation Errors --}}
@if($errors->any())

    <div class="alert alert-danger border-0 shadow-sm mb-4">

        <div class="d-flex gap-2">

            <i class="fa-solid fa-circle-exclamation mt-1"></i>

            <div>
                <strong class="small">
                    Please fix the following errors:
                </strong>

                <ul class="mb-0 mt-2 small">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        </div>

    </div>

@endif


{{-- Success Message --}}
@if(session('success'))

    <div class="alert alert-success border-0 shadow-sm mb-4">

        <i class="fa-solid fa-circle-check me-2"></i>

        <span class="small fw-semibold">
            {{ session('success') }}
        </span>

    </div>

@endif


{{-- Error Message --}}
@if(session('error'))

    <div class="alert alert-danger border-0 shadow-sm mb-4">

        <i class="fa-solid fa-circle-exclamation me-2"></i>

        <span class="small fw-semibold">
            {{ session('error') }}
        </span>

    </div>

@endif


{{-- Main Card --}}
<div class="row justify-content-center">

    <div class="col-12 col-lg-7 col-xl-6">

        <div class="card border-0 shadow-sm">

            {{-- Card Header --}}
            <div class="card-header bg-white border-bottom p-4">

                <div class="d-flex align-items-center justify-content-between">

                    <div>
                        <h5 class="fw-bold mb-1">
                            <i class="fa-solid fa-gear text-primary me-2"></i>
                            Gateway Configuration
                        </h5>

                        <p class="text-muted small mb-0">
                            Enter the credentials required to connect this gateway.
                        </p>
                    </div>

                    <span class="badge bg-primary-subtle text-primary px-3 py-2">
                        {{ ucfirst($gateway) }}
                    </span>

                </div>

            </div>


            {{-- Form --}}
            <div class="card-body p-4">

                <form
                    action="{{ route('payment-gateways.update', $gateway) }}"
                    method="POST"
                >

                    @csrf
                    @method('PUT')


                    {{-- PAYHERE --}}
                    @if($gateway === 'payhere')

                        <div class="mb-4">

                            <label
                                for="merchant_id"
                                class="form-label fw-semibold small"
                            >
                                <i class="fa-solid fa-id-card text-primary me-1"></i>
                                Merchant ID
                            </label>

                            <input
                                type="text"
                                id="merchant_id"
                                name="merchant_id"
                                value="{{ old('merchant_id', $setting->merchant_id) }}"
                                placeholder="Enter Merchant ID"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="mb-4">

                            <label
                                for="merchant_secret"
                                class="form-label fw-semibold small"
                            >
                                <i class="fa-solid fa-key text-primary me-1"></i>
                                Merchant Secret
                            </label>

                            <input
                                type="password"
                                id="merchant_secret"
                                name="merchant_secret"
                                placeholder="{{ $setting->merchant_secret
                                    ? '•••••••• (leave blank to keep current)'
                                    : 'Enter Merchant Secret' }}"
                                class="form-control"
                            >

                            @if($setting->merchant_secret)
                                <div class="form-text">
                                    Leave blank to keep the existing secret.
                                </div>
                            @endif

                        </div>

                    @endif


                    {{-- STRIPE --}}
                    @if($gateway === 'stripe')

                        <div class="mb-4">

                            <label
                                for="publishable_key"
                                class="form-label fw-semibold small"
                            >
                                <i class="fa-solid fa-key text-primary me-1"></i>
                                Publishable Key
                            </label>

                            <input
                                type="text"
                                id="publishable_key"
                                name="publishable_key"
                                value="{{ old('publishable_key', $setting->publishable_key) }}"
                                placeholder="Enter Publishable Key"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="mb-4">

                            <label
                                for="secret_key"
                                class="form-label fw-semibold small"
                            >
                                <i class="fa-solid fa-lock text-primary me-1"></i>
                                Secret Key
                            </label>

                            <input
                                type="password"
                                id="secret_key"
                                name="secret_key"
                                placeholder="{{ $setting->secret_key
                                    ? '•••••••• (leave blank to keep current)'
                                    : 'Enter Secret Key' }}"
                                class="form-control"
                            >

                            @if($setting->secret_key)
                                <div class="form-text">
                                    Leave blank to keep the existing secret.
                                </div>
                            @endif

                        </div>


                        <div class="mb-4">

                            <label
                                for="webhook_secret"
                                class="form-label fw-semibold small"
                            >
                                <i class="fa-solid fa-shield-halved text-primary me-1"></i>
                                Webhook Secret
                            </label>

                            <input
                                type="password"
                                id="webhook_secret"
                                name="webhook_secret"
                                placeholder="{{ $setting->webhook_secret
                                    ? '•••••••• (leave blank to keep current)'
                                    : 'Enter Webhook Secret' }}"
                                class="form-control"
                            >

                            @if($setting->webhook_secret)
                                <div class="form-text">
                                    Leave blank to keep the existing secret.
                                </div>
                            @endif

                        </div>

                    @endif


                    {{-- PAYPAL --}}
                    @if($gateway === 'paypal')

                        <div class="mb-4">

                            <label
                                for="client_id"
                                class="form-label fw-semibold small"
                            >
                                <i class="fa-solid fa-user-shield text-primary me-1"></i>
                                Client ID
                            </label>

                            <input
                                type="text"
                                id="client_id"
                                name="client_id"
                                value="{{ old('client_id', $setting->client_id) }}"
                                placeholder="Enter Client ID"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="mb-4">

                            <label
                                for="client_secret"
                                class="form-label fw-semibold small"
                            >
                                <i class="fa-solid fa-lock text-primary me-1"></i>
                                Client Secret
                            </label>

                            <input
                                type="password"
                                id="client_secret"
                                name="client_secret"
                                placeholder="{{ $setting->client_secret
                                    ? '•••••••• (leave blank to keep current)'
                                    : 'Enter Client Secret' }}"
                                class="form-control"
                            >

                            @if($setting->client_secret)
                                <div class="form-text">
                                    Leave blank to keep the existing secret.
                                </div>
                            @endif

                        </div>

                    @endif


                    {{-- CYBERSOURCE --}}
                    @if($gateway === 'cybersource')

                        <div class="mb-4">

                            <label
                                for="merchant_id"
                                class="form-label fw-semibold small"
                            >
                                <i class="fa-solid fa-id-card text-primary me-1"></i>
                                Merchant ID
                            </label>

                            <input
                                type="text"
                                id="merchant_id"
                                name="merchant_id"
                                value="{{ old('merchant_id', $setting->merchant_id) }}"
                                placeholder="Enter Merchant ID"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="mb-4">

                            <label
                                for="api_key"
                                class="form-label fw-semibold small"
                            >
                                <i class="fa-solid fa-key text-primary me-1"></i>
                                API Key
                            </label>

                            <input
                                type="text"
                                id="api_key"
                                name="api_key"
                                value="{{ old('api_key', $setting->api_key) }}"
                                placeholder="Enter API Key"
                                class="form-control"
                            >

                        </div>


                        <div class="mb-4">

                            <label
                                for="shared_secret"
                                class="form-label fw-semibold small"
                            >
                                <i class="fa-solid fa-lock text-primary me-1"></i>
                                Shared Secret
                            </label>

                            <input
                                type="password"
                                id="shared_secret"
                                name="shared_secret"
                                placeholder="{{ $setting->shared_secret
                                    ? '•••••••• (leave blank to keep current)'
                                    : 'Enter Shared Secret' }}"
                                class="form-control"
                            >

                            @if($setting->shared_secret)
                                <div class="form-text">
                                    Leave blank to keep the existing secret.
                                </div>
                            @endif

                        </div>

                    @endif


                    {{-- Security Notice --}}
                    <div class="alert alert-light border rounded-3 mb-4">

                        <div class="d-flex gap-2">

                            <i class="fa-solid fa-shield-halved text-primary mt-1"></i>

                            <div>
                                <div class="fw-semibold small">
                                    Keep your credentials secure
                                </div>

                                <div class="text-muted" style="font-size:12px;">
                                    Never share your API keys or secret credentials publicly.
                                </div>
                            </div>

                        </div>

                    </div>


                    {{-- Buttons --}}
                    <div class="d-flex justify-content-between align-items-center pt-3 border-top">

                        <a
                            href="{{ route('payment-gateways.index') }}"
                            class="btn btn-outline-secondary px-4"
                        >
                            <i class="fa-solid fa-arrow-left me-1"></i>
                            Cancel
                        </a>


                        <button
                            type="submit"
                            class="btn btn-primary px-4"
                        >
                            <i class="fa-solid fa-floppy-disk me-1"></i>
                            Save Credentials
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

</div>

@endsection
