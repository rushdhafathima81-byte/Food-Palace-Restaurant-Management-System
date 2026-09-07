@extends('dashboard.layouts.app')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Text.lk Settings</h3>
            <p class="text-muted mb-0">
                Configure SMS notifications for Food Palace.
            </p>
        </div>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please fix the following errors:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        {{-- Settings Form --}}
        <div class="col-lg-8">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-chat-left-text me-2"></i>
                        SMS Gateway Configuration
                    </h5>
                </div>

                <div class="card-body">

                    <form action="{{ route('admin.textlk.settings.update') }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        {{-- Sender ID --}}
                        <div class="mb-4">

                            <label for="sender_id" class="form-label fw-semibold">
                                Sender ID
                            </label>

                            <input
                                type="text"
                                name="sender_id"
                                id="sender_id"
                                class="form-control @error('sender_id') is-invalid @enderror"
                                value="{{ old('sender_id', $settings?->sender_id) }}"
                                placeholder="e.g. TextLKDemo"
                                maxlength="11"
                                required
                            >

                            @error('sender_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Alphanumeric sender name (max 11 characters) shown to recipients.
                            </small>

                        </div>

                        {{-- API Token --}}
                        <div class="mb-4">

                            <label for="api_token" class="form-label fw-semibold">
                                API Token
                            </label>

                            <input
                                type="password"
                                name="api_token"
                                id="api_token"
                                class="form-control @error('api_token') is-invalid @enderror"
                                value="{{ old('api_token', $settings?->api_token) }}"
                                placeholder="Enter Text.lk API Token"
                                required
                            >

                            @error('api_token')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Your Text.lk API token is used to authenticate SMS requests.
                                Found in your Text.lk dashboard under
                                <strong>Developers</strong>.
                            </small>

                        </div>

                        {{-- Enable SMS --}}
                        <div class="mb-4">

                            <div class="form-check form-switch">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    role="switch"
                                    name="enabled"
                                    id="enabled"
                                    value="1"
                                    {{ old('enabled', $settings?->enabled ?? false) ? 'checked' : '' }}
                                >

                                <label class="form-check-label fw-semibold"
                                       for="enabled">
                                    Enable SMS Notifications
                                </label>

                            </div>

                            <small class="text-muted">
                                When disabled, Food Palace will not send SMS notifications.
                            </small>

                        </div>

                        {{-- Save Button --}}
                        <div class="d-flex justify-content-end">

                            <button type="submit"
                                    class="btn btn-primary">

                                <i class="bi bi-save me-1"></i>
                                Save Settings

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>


        {{-- Information Card --}}
        <div class="col-lg-4">

            <div class="card shadow-sm border-0">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="bi bi-info-circle me-2"></i>
                        SMS Information
                    </h5>
                </div>

                <div class="card-body">

                    <p class="text-muted">
                        Text.lk is used by Food Palace to send customer
                        notifications related to orders and payments.
                    </p>

                    <hr>

                    <div class="mb-3">
                        <small class="text-muted d-block">
                            SMS Provider
                        </small>

                        <strong>Text.lk</strong>
                    </div>

                    <div class="mb-3">
                        <small class="text-muted d-block">
                            Current Status
                        </small>

                        @if($settings?->enabled)
                            <span class="badge bg-success">
                                Enabled
                            </span>
                        @else
                            <span class="badge bg-secondary">
                                Disabled
                            </span>
                        @endif
                    </div>

                    <div>
                        <small class="text-muted d-block">
                            Purpose
                        </small>

                        <span>
                            Order and payment notifications
                        </span>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

{{-- Test SMS Card --}}
<div class="card shadow-sm border-0 mt-4">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">
            <i class="bi bi-send me-2"></i>
            Test SMS
        </h5>
    </div>

    <div class="card-body">

        <p class="text-muted">
            Send a test SMS to verify that your Text.lk configuration
            is working correctly.
        </p>

        <form action="{{ route('admin.textlk.settings.test') }}"
              method="POST">

            @csrf

            <div class="row align-items-end">

                <div class="col-md-8">

                    <label for="test_phone"
                           class="form-label fw-semibold">
                        Test Phone Number
                    </label>

                    <input
                        type="text"
                        name="test_phone"
                        id="test_phone"
                        class="form-control @error('test_phone') is-invalid @enderror"
                        value="{{ old('test_phone') }}"
                        placeholder="94751234567"
                        required
                    >

                    @error('test_phone')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <small class="text-muted">
                        Enter a valid Sri Lankan mobile number with country code (94...).
                    </small>

                </div>

                <div class="col-md-4 mt-3 mt-md-0">

                    <button type="submit"
                            class="btn btn-outline-primary w-100">

                        <i class="bi bi-send me-1"></i>
                        Send Test SMS

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection