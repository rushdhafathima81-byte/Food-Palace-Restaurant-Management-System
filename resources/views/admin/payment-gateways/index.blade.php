@extends('dashboard.layouts.app')

@section('content')

<div class="container-fluid py-4">


{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">
            <i class="fa-solid fa-credit-card text-primary me-2"></i>
            Payment Gateways
        </h2>

        <p class="text-muted mb-0">
            Manage which payment methods your customers can use at checkout.
        </p>
    </div>
</div>


{{-- Payment Gateway Cards --}}
<div class="row g-4">

    @forelse($gateways as $slug => $setting)

        <div class="col-12 col-md-6 col-xl-4">

            <div class="card border-0 shadow-sm h-100">

                {{-- Card Header --}}
                <div class="card-header bg-white border-bottom p-4">

                    <div class="d-flex align-items-center justify-content-between">

                        <div class="d-flex align-items-center gap-3">

                            {{-- Gateway Icon --}}
                            <div
                                class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                style="width:50px;height:50px;"
                            >
                                @if($slug === 'payhere')
                                    <i class="fa-solid fa-mobile-screen-button text-primary fs-5"></i>
                                @elseif($slug === 'stripe')
                                    <i class="fa-brands fa-stripe text-primary fs-4"></i>
                                @elseif($slug === 'paypal')
                                    <i class="fa-brands fa-paypal text-primary fs-5"></i>
                                @elseif($slug === 'cybersource')
                                    <i class="fa-solid fa-shield-halved text-primary fs-5"></i>
                                @else
                                    <i class="fa-solid fa-credit-card text-primary fs-5"></i>
                                @endif
                            </div>

                            <div>
                                <h5 class="fw-bold mb-1">
                                    {{ ucfirst($slug) }}
                                </h5>

                                <small class="text-muted">
                                    Payment Gateway
                                </small>
                            </div>

                        </div>


                        {{-- Status Badge --}}
                        @if($setting->isReadyToShow())

                            <span class="badge bg-success-subtle text-success px-3 py-2">
                                <i class="fa-solid fa-circle-check me-1"></i>
                                Live
                            </span>

                        @elseif($setting->is_enabled)

                            <span class="badge bg-warning-subtle text-warning px-3 py-2">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                Incomplete
                            </span>

                        @else

                            <span class="badge bg-secondary-subtle text-secondary px-3 py-2">
                                Disabled
                            </span>

                        @endif

                    </div>

                </div>


                {{-- Card Body --}}
                <div class="card-body p-4">

                    {{-- Status Description --}}
                    <div class="mb-4">

                        @if($setting->isReadyToShow())

                            <div class="d-flex align-items-center text-success">
                                <i class="fa-solid fa-circle-check me-2"></i>

                                <span class="small fw-semibold">
                                    Live on website
                                </span>
                            </div>

                        @elseif($setting->is_enabled)

                            <div class="d-flex align-items-center text-warning">
                                <i class="fa-solid fa-triangle-exclamation me-2"></i>

                                <span class="small fw-semibold">
                                    Enabled, but credentials are incomplete
                                </span>
                            </div>

                        @else

                            <div class="d-flex align-items-center text-muted">
                                <i class="fa-solid fa-eye-slash me-2"></i>

                                <span class="small fw-semibold">
                                    Hidden from customers
                                </span>
                            </div>

                        @endif

                    </div>


                    {{-- Warning --}}
                    @if(! $setting->isReadyToShow() && ! $setting->is_enabled)

                        <div class="alert alert-danger py-2 px-3 small mb-4">
                            <i class="fa-solid fa-triangle-exclamation me-2"></i>
                            Credentials are incomplete. Please add the credentials first.
                        </div>

                    @endif


                    {{-- Gateway Information --}}
                    <div class="bg-light rounded p-3 mb-4">

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">
                                Gateway
                            </span>

                            <span class="fw-semibold small">
                                {{ ucfirst($slug) }}
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">
                                Website Status
                            </span>

                            <span class="fw-semibold small">
                                {{ $setting->isReadyToShow() ? 'Available' : 'Unavailable' }}
                            </span>
                        </div>

                    </div>


                    {{-- Actions --}}
                    <div class="d-flex align-items-center gap-2">

                        {{-- Edit --}}
                        <a
                            href="{{ route('payment-gateways.edit', $slug) }}"
                            class="btn btn-primary flex-grow-1"
                        >
                            <i class="fa-solid fa-pen-to-square me-1"></i>
                            Edit
                        </a>


                        {{-- Toggle --}}
                        <form
                            action="{{ route('payment-gateways.toggle', $slug) }}"
                            method="POST"
                        >

                            @csrf

                            <button
                                type="submit"
                                class="btn {{ $setting->is_enabled ? 'btn-success' : 'btn-outline-secondary' }}"
                                title="{{ $setting->is_enabled ? 'Disable Gateway' : 'Enable Gateway' }}"
                            >

                                @if($setting->is_enabled)
                                    <i class="fa-solid fa-toggle-on me-1"></i>
                                    Enabled
                                @else
                                    <i class="fa-solid fa-toggle-off me-1"></i>
                                    Disabled
                                @endif

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    @empty

        {{-- Empty State --}}
        <div class="col-12">

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center py-5">

                    <i class="fa-solid fa-credit-card text-muted fs-1 mb-3"></i>

                    <h5 class="fw-bold">
                        No Payment Gateways Found
                    </h5>

                    <p class="text-muted mb-0">
                        No payment gateway settings are currently available.
                    </p>

                </div>

            </div>

        </div>

    @endforelse

</div>

</div>

@endsection
