@extends('qr.layout')

@section('title', 'Your Bill')
@section('header', 'Final Bill')

@section('content')

<div class="container py-3">

    {{-- ============================================ --}}
    {{-- BILL HEADER --}}
    {{-- ============================================ --}}

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-start">

                <div>
                    <span class="text-muted small text-uppercase fw-semibold">
                        Final Bill
                    </span>

                    <h3 class="fw-bold mt-1 mb-1">
                        Table {{ $session->table->table_number }}
                    </h3>

                    <p class="text-muted small mb-0">
                        {{ $session->orders->count() }}
                        {{ $session->orders->count() == 1 ? 'Order' : 'Orders' }}
                        during this visit
                    </p>
                </div>

                <div
                    class="rounded-circle d-flex align-items-center justify-content-center"
                    style="
                        width:52px;
                        height:52px;
                        background:#fff1f1;
                        font-size:24px;
                    "
                >
                    🧾
                </div>

            </div>

        </div>

    </div>


    {{-- ============================================ --}}
    {{-- ORDER DETAILS --}}
    {{-- ============================================ --}}

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <h5 class="fw-bold mb-1">
                        Order Summary
                    </h5>

                    <small class="text-muted">
                        All orders from this dining session
                    </small>
                </div>

                <span class="badge rounded-pill bg-light text-dark px-3 py-2">
                    {{ $session->orders->count() }} Rounds
                </span>

            </div>


            {{-- ORDERS --}}

            @foreach($session->orders as $order)

                <div
                    class="border rounded-4 p-3 mb-3"
                    style="background:#fcfcfc;"
                >

                    {{-- ORDER HEADER --}}

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div>

                            <div class="fw-bold">
                                {{ $order->order_number }}
                            </div>

                            <small class="text-muted">
                                {{ $order->created_at->format('d M Y • h:i A') }}
                            </small>

                        </div>

                        <div class="text-end">

                            <div class="fw-bold text-danger">
                                Rs {{ number_format($order->subtotal, 2) }}
                            </div>

                            <span class="badge rounded-pill bg-success-subtle text-success">
                                {{ ucfirst($order->status) }}
                            </span>

                        </div>

                    </div>


                    {{-- ORDER ITEMS --}}

                    <div class="border-top pt-2">

                        @foreach($order->items as $item)

                            <div class="d-flex justify-content-between align-items-center py-2">

                                <div class="d-flex align-items-center gap-2">

                                    <div
                                        class="rounded-3 d-flex align-items-center justify-content-center"
                                        style="
                                            width:36px;
                                            height:36px;
                                            background:#f1f1f1;
                                        "
                                    >
                                        🍴
                                    </div>

                                    <div>

                                        <div class="fw-semibold small">
                                            {{ $item->product->name ?? 'Item' }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $item->quantity }} ×
                                            Rs {{ number_format($item->unit_price, 2) }}
                                        </small>

                                    </div>

                                </div>

                                <div class="fw-semibold small">
                                    Rs {{ number_format($item->total_price, 2) }}
                                </div>

                            </div>

                        @endforeach

                    </div>

                </div>

            @endforeach


            {{-- ============================================ --}}
            {{-- TOTAL --}}
            {{-- ============================================ --}}

            <div
                class="rounded-4 p-4 mt-3"
                style="
                    background:linear-gradient(135deg,#7a1f1f,#a83232);
                    color:white;
                "
            >

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <small class="text-white-50">
                            Total Amount
                        </small>

                        <div class="fw-bold fs-5">
                            Amount to Pay
                        </div>

                    </div>

                    <div class="text-end">

                        <div class="fs-3 fw-bold">
                            Rs {{ number_format($session->total_amount, 2) }}
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ============================================ --}}
    {{-- PAYMENT --}}
    {{-- ============================================ --}}

    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <div class="text-center mb-4">

                <div
                    class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center"
                    style="
                        width:60px;
                        height:60px;
                        background:#fff3cd;
                        font-size:28px;
                    "
                >
                    💳
                </div>

                <h5 class="fw-bold mb-1">
                    Choose Payment Method
                </h5>

                <p class="text-muted small mb-0">
                    Pay securely for your complete dining bill
                </p>

            </div>


            {{-- CASH PAYMENT --}}

            <form
                action="{{ route('qr.pay.cash') }}"
                method="POST"
                class="mb-3"
            >

                @csrf

                <button
                    type="submit"
                    class="btn btn-outline-dark w-100 py-3 rounded-3 fw-bold"
                >

                    <span class="fs-5 me-2">
                        💵
                    </span>

                    Pay with Cash

                    <div class="small fw-normal text-muted mt-1">
                        Pay at the table
                    </div>

                </button>

            </form>


            {{-- ONLINE PAYMENT --}}

            <a
                href="{{ route('qr.pay.stripe') }}"
                class="btn btn-danger w-100 py-3 rounded-3 fw-bold"
            >

                <span class="fs-5 me-2">
                    💳
                </span>

                Pay Online Now

                <div class="small fw-normal text-white-50 mt-1">
                    Secure online payment
                </div>

            </a>

        </div>

    </div>


    {{-- ============================================ --}}
    {{-- BACK TO MENU --}}
    {{-- ============================================ --}}

    <div class="text-center mb-4">

        <a
            href="{{ route('qr.menu') }}"
            class="text-decoration-none fw-semibold"
            style="color:#7a1f1f;"
        >

            ← Back to Menu

        </a>

        <div class="text-muted small mt-2">
            Want to order something else? You can continue ordering.
        </div>

    </div>

</div>

@endsection