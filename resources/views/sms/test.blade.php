@extends('dashboard.layouts.app')

@section('content')

<div class="container-fluid py-4">


<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Send Test SMS</h2>
        <p class="text-muted mb-0">
            Send a test notification using your SMS gateway.
        </p>
    </div>

    <a href="{{ route('admin.settings.sms') }}" class="btn btn-outline-secondary">
        <i class="fas fa-cog me-1"></i>
        SMS Settings
    </a>
</div>

<!-- Alerts -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">

    <div class="col-lg-8 col-xl-7">

        <div class="card border-0 shadow-sm">

            <!-- Card Header -->
            <div class="card-header bg-white border-0 py-4 px-4">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 me-3">
                        <i class="fas fa-sms fa-lg"></i>
                    </div>

                    <div>
                        <h5 class="mb-1 fw-bold">SMS Notification</h5>
                        <small class="text-muted">
                            Test your SMS notification before using it in production.
                        </small>
                    </div>
                </div>
            </div>

            <div class="card-body px-4 pb-4">

                <form action="{{ route('sms.send') }}" method="POST">
                    @csrf

                    <!-- Mobile Number -->
                    <div class="mb-4">
                        <label for="mobile" class="form-label fw-semibold">
                            Mobile Number
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="fas fa-phone text-muted"></i>
                            </span>

                            <input
                                type="text"
                                name="mobile"
                                id="mobile"
                                class="form-control"
                                placeholder="94712345678"
                                required
                            >
                        </div>

                        <small class="text-muted">
                            Enter the number in Sri Lankan international format.
                        </small>
                    </div>

                    <!-- Notification Type -->
                    <div class="mb-4">
                        <label for="notification_type" class="form-label fw-semibold">
                            Notification Type
                        </label>

                        <select
                            name="notification_type"
                            id="notification_type"
                            class="form-select"
                            onchange="fillMessage()"
                            required
                        >
                            <option value="">-- Select Notification Type --</option>
                            <option value="Order Confirmation">Order Confirmation</option>
                            <option value="Payment Confirmation">Payment Confirmation</option>
                            <option value="Order Accepted">Order Accepted</option>
                            <option value="Order Preparing">Order Preparing</option>
                            <option value="Order Ready">Order Ready</option>
                            <option value="Order Delivered">Order Delivered</option>
                            <option value="Table Reservation Confirmation">
                                Table Reservation Confirmation
                            </option>
                            <option value="OTP Verification">OTP Verification</option>
                            <option value="Cancellation Notification">
                                Cancellation Notification
                            </option>
                        </select>
                    </div>

                    <!-- Message -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <label for="message" class="form-label fw-semibold">
                                Message
                            </label>

                            <small class="text-muted">
                                <span id="charCount">0</span> / 160
                            </small>
                        </div>

                        <textarea
                            name="message"
                            id="message"
                            class="form-control"
                            rows="5"
                            maxlength="160"
                            placeholder="Select a notification type to generate a message..."
                            required
                        ></textarea>
                    </div>

                    <!-- Info -->
                    <div class="alert alert-info border-0 small">
                        <i class="fas fa-info-circle me-2"></i>
                        This form sends a real test SMS using your configured SMS gateway.
                    </div>

                    <!-- Submit -->
                    <div class="d-flex justify-content-end gap-2">

                        <button
                            type="reset"
                            class="btn btn-light border"
                            onclick="resetMessage()"
                        >
                            <i class="fas fa-redo me-1"></i>
                            Reset
                        </button>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-paper-plane me-1"></i>
                            Send Test SMS
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
```

</div>

<script>

    const templates = {
        "Order Confirmation":
            "Your order #1025 has been confirmed. Thank you for ordering with us!",

        "Payment Confirmation":
            "Payment for order #1025 was successful. Amount: LKR 2500.",

        "Order Accepted":
            "Your order #1025 has been accepted and is being processed.",

        "Order Preparing":
            "Your order #1025 is now being prepared.",

        "Order Ready":
            "Your order #1025 is ready for pickup. Thank you!",

        "Order Delivered":
            "Your order #1025 has been delivered. Enjoy your meal!",

        "Table Reservation Confirmation":
            "Your table reservation has been confirmed. Reservation ID: #501.",

        "OTP Verification":
            "Your OTP code is 123456. Do not share this with anyone.",

        "Cancellation Notification":
            "Your order #1025 has been cancelled."
    };

    function fillMessage() {

        const type = document.getElementById('notification_type').value;
        const message = templates[type] || '';

        document.getElementById('message').value = message;

        updateCharacterCount();
    }

    function updateCharacterCount() {

        const message = document.getElementById('message');

        document.getElementById('charCount').textContent =
            message.value.length;
    }

    function resetMessage() {

        setTimeout(() => {
            document.getElementById('charCount').textContent = '0';
        }, 10);
    }

    document.getElementById('message').addEventListener(
        'input',
        updateCharacterCount
    );

</script>

@endsection
