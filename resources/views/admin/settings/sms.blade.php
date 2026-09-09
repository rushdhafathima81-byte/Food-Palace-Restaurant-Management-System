@extends('dashboard.layouts.app')

@section('content')

<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="mb-4">
        <h2 class="fw-bold mb-1">SMS Gateway Settings</h2>
        <p class="text-muted mb-0">
            Configure your Notify.lk SMS gateway credentials.
        </p>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    <!-- Error Messages -->
    @if($errors->any())
        <div class="alert alert-danger shadow-sm">
            <div class="fw-semibold mb-2">
                <i class="fas fa-exclamation-circle me-2"></i>
                Please fix the following errors:
            </div>

            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row justify-content-center">

        <div class="col-lg-8 col-xl-7">

            <div class="card border-0 shadow-sm">

                <!-- Card Header -->
                <div class="card-header bg-white border-0 px-4 py-4">

                    <div class="d-flex align-items-center justify-content-between">

                        <div class="d-flex align-items-center">

                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3">
                                <i class="fas fa-sms fa-lg"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-1">
                                    Notify.lk Configuration
                                </h5>

                                <small class="text-muted">
                                    Enter your SMS gateway credentials below.
                                </small>
                            </div>

                        </div>

                        <!-- Enable / Disable Toggle -->
                        <div class="text-end">

                            <label class="form-label fw-semibold mb-1 d-block">
                                SMS Gateway
                            </label>

                            <div class="form-check form-switch d-flex align-items-center justify-content-end">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    role="switch"
                                    id="sms_enabled"
                                    name="sms_enabled"
                                    value="1"
                                    form="smsSettingsForm"
                                    {{ old('sms_enabled', $sms_enabled ?? false) ? 'checked' : '' }}
                                    style="width: 3rem; height: 1.5rem; cursor: pointer;"
                                >

                                <label
                                    class="form-check-label ms-2 fw-semibold"
                                    for="sms_enabled"
                                    id="smsStatusLabel"
                                >
                                    {{ old('sms_enabled', $sms_enabled ?? false) ? 'Enabled' : 'Disabled' }}
                                </label>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Form -->
                <div class="card-body px-4 pb-4">

                    <form
                        id="smsSettingsForm"
                        action="{{ route('admin.settings.sms.update') }}"
                        method="POST"
                    >

                        @csrf

                        <!-- User ID -->
                        <div class="mb-4">

                            <label for="notify_user_id"
                                   class="form-label fw-semibold">
                                Notify.lk User ID
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-light">
                                    <i class="fas fa-user text-muted"></i>
                                </span>

                                <input
                                    type="text"
                                    name="notify_user_id"
                                    id="notify_user_id"
                                    class="form-control"
                                    value="{{ old('notify_user_id', $user_id) }}"
                                    placeholder="Enter your Notify.lk User ID"
                                    required
                                >

                            </div>

                            <small class="text-muted">
                                Your Notify.lk account User ID.
                            </small>

                        </div>

                        <!-- API Key -->
                        <div class="mb-4">

                            <label for="notify_api_key"
                                   class="form-label fw-semibold">
                                Notify.lk API Key
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-light">
                                    <i class="fas fa-key text-muted"></i>
                                </span>

                                <input
                                    type="password"
                                    name="notify_api_key"
                                    id="notify_api_key"
                                    class="form-control"
                                    value="{{ old('notify_api_key', $api_key) }}"
                                    placeholder="Enter your Notify.lk API Key"
                                    required
                                >

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="toggleApiKey()"
                                >
                                    <i class="fas fa-eye" id="apiKeyIcon"></i>
                                </button>

                            </div>

                            <small class="text-muted">
                                Keep your API key private and secure.
                            </small>

                        </div>

                        <!-- Sender ID -->
                        <div class="mb-4">

                            <label for="notify_sender_id"
                                   class="form-label fw-semibold">
                                Sender ID
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-light">
                                    <i class="fas fa-paper-plane text-muted"></i>
                                </span>

                                <input
                                    type="text"
                                    name="notify_sender_id"
                                    id="notify_sender_id"
                                    class="form-control"
                                    value="{{ old('notify_sender_id', $sender_id) }}"
                                    placeholder="Enter Sender ID"
                                    required
                                >

                            </div>

                            <small class="text-muted">
                                The sender name that will appear in SMS messages.
                            </small>

                        </div>

                        <!-- Security Notice -->
                        <div class="alert alert-warning border-0 small mb-4">

                            <div class="d-flex">

                                <i class="fas fa-shield-alt me-2 mt-1"></i>

                                <div>
                                    <strong>Security Notice</strong>
                                    <br>
                                    Do not share your Notify.lk API key with anyone.
                                    It can be used to send SMS from your account.
                                </div>

                            </div>

                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.settings.sms') }}"
                               class="btn btn-light border">

                                <i class="fas fa-times me-1"></i>
                                Cancel

                            </a>

                            <button type="submit"
                                    class="btn btn-primary px-4">

                                <i class="fas fa-save me-1"></i>
                                Save Settings

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

function toggleApiKey()
{
    const input = document.getElementById('notify_api_key');
    const icon = document.getElementById('apiKeyIcon');

    if (input.type === 'password') {

        input.type = 'text';

        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');

    } else {

        input.type = 'password';

        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');

    }
}


// Enable / Disable status text
document.addEventListener('DOMContentLoaded', function () {

    const toggle = document.getElementById('sms_enabled');
    const label = document.getElementById('smsStatusLabel');

    toggle.addEventListener('change', function () {

        if (this.checked) {
            label.textContent = 'Enabled';
            label.classList.remove('text-muted');
            label.classList.add('text-success');
        } else {
            label.textContent = 'Disabled';
            label.classList.remove('text-success');
            label.classList.add('text-muted');
        }

    });

});

</script>

@endsection