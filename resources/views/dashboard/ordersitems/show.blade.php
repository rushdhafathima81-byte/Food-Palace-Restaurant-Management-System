@extends('dashboard.layouts.app')

@section('content')

<div class="row">

    <div class="col-sm-12">

        {{-- Page Header --}}
        <div class="card mb-4">

            <div class="card-header d-flex justify-content-between align-items-center">

                <div class="header-title">
                    <h4 class="card-title mb-0">
                        Order #{{ $order->id }}
                    </h4>
                </div>

                <div>
                    <a href="{{ route('admin.orders') }}"
                       class="btn btn-secondary">
                        Back to Orders
                    </a>
                </div>

            </div>

        </div>


        {{-- Customer + Order Information --}}
        <div class="row">

            {{-- Customer Details --}}
            <div class="col-lg-6 mb-4">

                <div class="card h-100">

                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            Customer Details
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <strong>Name:</strong>
                            <span class="ms-2">
                                {{ $order->customer_name }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <strong>Phone:</strong>
                            <span class="ms-2">
                                {{ $order->phone_number ?? '-' }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <strong>Address:</strong>
                            <span class="ms-2">
                                {{ $order->address ?? '-' }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <strong>City:</strong>
                            <span class="ms-2">
                                {{ $order->city ?? '-' }}
                            </span>
                        </div>

                        @if($order->user)
                            <div>
                                <strong>Email:</strong>
                                <span class="ms-2">
                                    {{ $order->user->email }}
                                </span>
                            </div>
                        @endif

                    </div>

                </div>

            </div>


            {{-- Order Information --}}
            <div class="col-lg-6 mb-4">

                <div class="card h-100">

                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            Order Information
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <strong>Order Type:</strong>

                            <span class="ms-2">
                                {{ ucwords(str_replace('_', ' ', $order->order_type)) }}
                            </span>
                        </div>

                        <div class="mb-3">
                            <strong>Order Date:</strong>

                            <span class="ms-2">
                                {{ $order->created_at->format('d M Y, h:i A') }}
                            </span>
                        </div>

                        @if($order->number_of_guests)
                            <div class="mb-3">
                                <strong>Number of Guests:</strong>

                                <span class="ms-2">
                                    {{ $order->number_of_guests }}
                                </span>
                            </div>
                        @endif

                        @if($order->table_number)
                            <div class="mb-3">
                                <strong>Table Number:</strong>

                                <span class="ms-2">
                                    {{ $order->table_number }}
                                </span>
                            </div>
                        @endif

                        @if($order->pickup_time)
                            <div class="mb-3">
                                <strong>Pickup Time:</strong>

                                <span class="ms-2">
                                    {{ $order->pickup_time }}
                                </span>
                            </div>
                        @endif

                        @if($order->reservation_date)
                            <div class="mb-3">
                                <strong>Reservation Date:</strong>

                                <span class="ms-2">
                                    {{ $order->reservation_date }}
                                </span>
                            </div>
                        @endif

                        @if($order->reservation_time)
                            <div>
                                <strong>Reservation Time:</strong>

                                <span class="ms-2">
                                    {{ $order->reservation_time }}
                                </span>
                            </div>
                        @endif

                    </div>

                </div>

            </div>

        </div>


        {{-- Delivery Information --}}
        @if($order->delivery_address || $order->delivery_instructions)

            <div class="card mb-4">

                <div class="card-header">
                    <h5 class="card-title mb-0">
                        Delivery Information
                    </h5>
                </div>

                <div class="card-body">

                    @if($order->delivery_address)

                        <div class="mb-3">
                            <strong>Delivery Address:</strong>

                            <div class="mt-1">
                                {{ $order->delivery_address }}
                            </div>
                        </div>

                    @endif

                    @if($order->delivery_instructions)

                        <div>
                            <strong>Delivery Instructions:</strong>

                            <div class="mt-1">
                                {{ $order->delivery_instructions }}
                            </div>
                        </div>

                    @endif

                </div>

            </div>

        @endif


        {{-- Ordered Items --}}
        <div class="card mb-4">

            <div class="card-header">

                <h5 class="card-title mb-0">
                    Ordered Items
                </h5>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead>

                            <tr>
                                <th>#</th>
                                <th>Menu Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($order->items as $index => $item)

                                <tr>

                                    <td>
                                        {{ $index + 1 }}
                                    </td>

                                    <td>

                                        <strong>
                                            {{ $item->name }}
                                        </strong>

                                    </td>

                                    <td>
                                        Rs. {{ number_format($item->price, 2) }}
                                    </td>

                                    <td>
                                        {{ $item->quantity }}
                                    </td>

                                    <td>
                                        Rs. {{ number_format($item->total, 2) }}
                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="5"
                                        class="text-center text-muted">

                                        No items found for this order.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>


        {{-- Payment + Summary --}}
        <div class="row">

            {{-- Payment Details --}}
            <div class="col-lg-6 mb-4">

                <div class="card h-100">

                    <div class="card-header">

                        <h5 class="card-title mb-0">
                            Payment Details
                        </h5>

                    </div>

                    <div class="card-body">

                        @if($order->payment)

                            <div class="mb-3">
                                <strong>Payment Method:</strong>

                                <span class="ms-2">
                                    {{ ucwords(str_replace('_', ' ', $order->payment->payment_method)) }}
                                </span>
                            </div>

                            <div class="mb-3">
                                <strong>Payment Gateway:</strong>

                                <span class="ms-2">
                                    {{ $order->payment->payment_gateway ?? '-' }}
                                </span>
                            </div>

                            <div class="mb-3">
                                <strong>Transaction ID:</strong>

                                <span class="ms-2">
                                    {{ $order->payment->transaction_id ?? '-' }}
                                </span>
                            </div>

                            <div class="mb-3">
                                <strong>Amount:</strong>

                                <span class="ms-2">
                                    Rs. {{ number_format($order->payment->amount, 2) }}
                                </span>
                            </div>

                            <div class="mb-3">
                                <strong>Currency:</strong>

                                <span class="ms-2">
                                    {{ $order->payment->currency ?? 'LKR' }}
                                </span>
                            </div>

                            <div class="mb-3">
                                <strong>Status:</strong>

                                @if($order->payment->status === 'paid')

                                    <span class="badge bg-success ms-2">
                                        Paid
                                    </span>

                                @elseif($order->payment->status === 'pending')

                                    <span class="badge bg-warning ms-2">
                                        Pending
                                    </span>

                                @elseif($order->payment->status === 'failed')

                                    <span class="badge bg-danger ms-2">
                                        Failed
                                    </span>

                                @else

                                    <span class="badge bg-secondary ms-2">
                                        {{ ucfirst($order->payment->status) }}
                                    </span>

                                @endif

                            </div>

                            <div>
                                <strong>Paid At:</strong>

                                <span class="ms-2">
                                    {{ $order->payment->paid_at
                                        ? $order->payment->paid_at->format('d M Y, h:i A')
                                        : '-' }}
                                </span>
                            </div>

                        @else

                            <span class="text-muted">
                                No payment information available.
                            </span>

                        @endif

                    </div>

                </div>

            </div>


            {{-- Price Summary --}}
            <div class="col-lg-6 mb-4">

                <div class="card h-100">

                    <div class="card-header">

                        <h5 class="card-title mb-0">
                            Price Summary
                        </h5>

                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal</span>

                            <strong>
                                Rs. {{ number_format($order->subtotal, 2) }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Discount</span>

                            <strong>
                                Rs. {{ number_format($order->discount, 2) }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Delivery Fee</span>

                            <strong>
                                Rs. {{ number_format($order->delivery_fee, 2) }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Service Charge</span>

                            <strong>
                                Rs. {{ number_format($order->service_charge, 2) }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between mb-3">
                            <span>Tax</span>

                            <strong>
                                Rs. {{ number_format($order->tax, 2) }}
                            </strong>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-between">

                            <strong>
                                Grand Total
                            </strong>

                            <strong class="fs-5">
                                Rs. {{ number_format($order->total, 2) }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Notes --}}
        @if($order->notes)

            <div class="card mb-4">

                <div class="card-header">

                    <h5 class="card-title mb-0">
                        Order Notes
                    </h5>

                </div>

                <div class="card-body">

                    {{ $order->notes }}

                </div>

            </div>

        @endif


        <!-- {{-- Current Order Status --}}
        <div class="card mb-4">

            <div class="card-header">

                <h5 class="card-title mb-0">
                    Order Status
                </h5>

            </div>

            <div class="card-body">

                @if($order->status === 'pending')

                    <span class="badge bg-warning fs-6">
                        Pending
                    </span>

                @elseif($order->status === 'processing')

                    <span class="badge bg-info fs-6">
                        Processing
                    </span>

                @elseif($order->status === 'completed')

                    <span class="badge bg-success fs-6">
                        Completed
                    </span>

                @elseif($order->status === 'cancelled')

                    <span class="badge bg-danger fs-6">
                        Cancelled
                    </span>

                @else

                    <span class="badge bg-secondary fs-6">
                        {{ ucfirst($order->status) }}
                    </span>

                @endif

            </div>

        </div> -->
        {{-- Order Status --}}
        <div class="card mb-4">

            <div class="card-header">

                <h5 class="card-title mb-0">
                    Update Order Status
                </h5>

            </div>

            <div class="card-body">

                {{-- Success Message --}}
                @if(session('success'))

                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>

                @endif


                {{-- Validation Error --}}
                @error('status')

                    <div class="alert alert-danger">
                        {{ $message }}
                    </div>

                @enderror

                <form action="{{ route('admin.orders.status', $order->id) }}"
                    method="POST">

                    @csrf
                    @method('PATCH')

                    <div class="row align-items-end">

                        <div class="col-md-8">

                            <label class="form-label">
                                Order Status
                            </label>

                            <select name="status" class="form-control">

                                <option value="pending"
                                    {{ $order->status === 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="confirmed"
                                    {{ $order->status === 'confirmed' ? 'selected' : '' }}>
                                    Confirmed
                                </option>

                                <option value="preparing"
                                    {{ $order->status === 'preparing' ? 'selected' : '' }}>
                                    Preparing
                                </option>

                                <option value="completed"
                                    {{ $order->status === 'completed' ? 'selected' : '' }}>
                                    Completed
                                </option>

                                <option value="cancelled"
                                    {{ $order->status === 'cancelled' ? 'selected' : '' }}>
                                    Cancelled
                                </option>

                            </select>

                        </div>

                        <div class="col-md-4 mt-3 mt-md-0">

                            <button type="submit" class="btn btn-primary">
                                Update Status
                            </button>

                        </div>

                    </div>

                </form>


                

            </div>

        </div>

    </div>

</div>

@endsection