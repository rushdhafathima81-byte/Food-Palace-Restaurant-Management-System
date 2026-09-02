@extends('dashboard.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">

    

        <div class="card">
            <form method="GET" action="{{ route('admin.orders') }}" class="mb-3">

                <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search by Order ID, customer name or phone..."
                        value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>

                    @if(request()->filled('search'))
                        <a href="{{ route('admin.orders') }}"
                        class="btn btn-secondary">
                            Clear
                        </a>
                    @endif

                </div>

            </form>
            <form method="GET" action="{{ route('admin.orders') }}" class="mb-4">

                <div class="row g-3">

                    {{-- Order Status --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Order Status
                        </label>

                        <select name="status" class="form-control">

                            <option value="">All Statuses</option>

                            <option value="pending"
                                {{ request('status') === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="confirmed"
                                {{ request('status') === 'confirmed' ? 'selected' : '' }}>
                                Confirmed
                            </option>

                            <option value="preparing"
                                {{ request('status') === 'preparing' ? 'selected' : '' }}>
                                Preparing
                            </option>

                            <option value="completed"
                                {{ request('status') === 'completed' ? 'selected' : '' }}>
                                Completed
                            </option>

                            <option value="cancelled"
                                {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                                Cancelled
                            </option>

                        </select>

                    </div>


                    {{-- Order Type --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Order Type
                        </label>

                        <select name="order_type" class="form-control">

                            <option value="">All Order Types</option>

                            <option value="dine_in"
                                {{ request('order_type') === 'dine_in' ? 'selected' : '' }}>
                                Dine In
                            </option>

                            <option value="take_away"
                                {{ request('order_type') === 'take_away' ? 'selected' : '' }}>
                                Take Away
                            </option>

                            <option value="home_delivery"
                                {{ request('order_type') === 'home_delivery' ? 'selected' : '' }}>
                                Home Delivery
                            </option>

                            <option value="table_reservation"
                                {{ request('order_type') === 'table_reservation' ? 'selected' : '' }}>
                                Table Reservation
                            </option>

                        </select>

                    </div>


                    {{-- Payment Status --}}
                    <div class="col-md-4">

                        <label class="form-label">
                            Payment Status
                        </label>

                        <select name="payment_status" class="form-control">

                            <option value="">All Payment Statuses</option>

                            <option value="pending"
                                {{ request('payment_status') === 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="paid"
                                {{ request('payment_status') === 'paid' ? 'selected' : '' }}>
                                Paid
                            </option>

                            <option value="failed"
                                {{ request('payment_status') === 'failed' ? 'selected' : '' }}>
                                Failed
                            </option>

                        </select>

                    </div>

                </div>


                <div class="mt-3">

                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('admin.orders') }}"
                    class="btn btn-secondary">
                        Clear
                    </a>

                </div>

            </form>
            {{-- Order Statistics --}}
<div class="row g-3 mb-4">

    {{-- Total Orders --}}
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">

                    <div>
                        <p class="text-muted mb-2 small">
                            Total Orders
                        </p>

                        <h4 class="mb-0 fw-bold">
                            {{ $totalOrders }}
                        </h4>

                        <small class="text-muted">
                            All orders
                        </small>
                    </div>

                    <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center"
                         style="width: 50px; height: 50px;">
                        <i class="fas fa-shopping-bag text-primary fs-5"></i>
                    </div>

                </div>
            </div>
        </div>
    </div>


    {{-- Pending --}}
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">

                    <div>
                        <p class="text-muted mb-2 small">
                            Pending
                        </p>

                        <h4 class="mb-0 fw-bold">
                            {{ $pendingOrders }}
                        </h4>

                        <small class="text-warning">
                            Waiting
                        </small>
                    </div>

                    <div class="rounded-circle bg-warning-subtle d-flex align-items-center justify-content-center"
                         style="width: 50px; height: 50px;">
                        <i class="fas fa-clock text-warning fs-5"></i>
                    </div>

                </div>
            </div>
        </div>
    </div>


    {{-- Confirmed --}}
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">

                    <div>
                        <p class="text-muted mb-2 small">
                            Confirmed
                        </p>

                        <h4 class="mb-0 fw-bold">
                            {{ $confirmedOrders }}
                        </h4>

                        <small class="text-primary">
                            Confirmed
                        </small>
                    </div>

                    <div class="rounded-circle bg-primary-subtle d-flex align-items-center justify-content-center"
                         style="width: 50px; height: 50px;">
                        <i class="fas fa-check-circle text-primary fs-5"></i>
                    </div>

                </div>
            </div>
        </div>
    </div>


    {{-- Preparing --}}
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">

                    <div>
                        <p class="text-muted mb-2 small">
                            Preparing
                        </p>

                        <h4 class="mb-0 fw-bold">
                            {{ $preparingOrders }}
                        </h4>

                        <small class="text-info">
                            In kitchen
                        </small>
                    </div>

                    <div class="rounded-circle bg-info-subtle d-flex align-items-center justify-content-center"
                         style="width: 50px; height: 50px;">
                        <i class="fas fa-utensils text-info fs-5"></i>
                    </div>

                </div>
            </div>
        </div>
    </div>


    {{-- Completed --}}
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">

                    <div>
                        <p class="text-muted mb-2 small">
                            Completed
                        </p>

                        <h4 class="mb-0 fw-bold">
                            {{ $completedOrders }}
                        </h4>

                        <small class="text-success">
                            Delivered
                        </small>
                    </div>

                    <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center"
                         style="width: 50px; height: 50px;">
                        <i class="fas fa-check-double text-success fs-5"></i>
                    </div>

                </div>
            </div>
        </div>
    </div>


    {{-- Cancelled --}}
    <div class="col-xl-2 col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">

                    <div>
                        <p class="text-muted mb-2 small">
                            Cancelled
                        </p>

                        <h4 class="mb-0 fw-bold">
                            {{ $cancelledOrders }}
                        </h4>

                        <small class="text-danger">
                            Cancelled
                        </small>
                    </div>

                    <div class="rounded-circle bg-danger-subtle d-flex align-items-center justify-content-center"
                         style="width: 50px; height: 50px;">
                        <i class="fas fa-times-circle text-danger fs-5"></i>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>

            <div class="card-header d-flex justify-content-between flex-wrap">

                <div class="header-title">
                    <h4 class="card-title mb-0">Orders</h4>
                </div>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Order Type</th>
                                <th>Payment Method</th>
                                <th>Payment Status</th>
                                <th>Order Status</th>
                                <th>Total</th>
                                <th>Action</th>
                                <th>Created Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($orders as $order)

                                <tr>

                                    {{-- Order ID --}}
                                    <td>
                                        #{{ $order->id }}
                                    </td>

                                    {{-- Customer --}}
                                    <td>
                                        <strong>{{ $order->customer_name }}</strong>

                                        <br>

                                        <small class="text-muted">
                                            {{ $order->phone_number }}
                                        </small>
                                    </td>

                                    {{-- Order Type --}}
                                    <td>
                                        {{ ucwords(str_replace('_', ' ', $order->order_type)) }}
                                    </td>

                                    {{-- Payment Method --}}
                                    <td>

                                        @if($order->payment)

                                            {{ ucwords(str_replace('_', ' ', $order->payment->payment_method)) }}

                                            @if($order->payment->payment_gateway)
                                                <br>
                                                <small class="text-muted">
                                                    {{ $order->payment->payment_gateway }}
                                                </small>
                                            @endif

                                        @else

                                            <span class="text-muted">
                                                -
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Payment Status --}}
                                    <td>

                                        @if($order->payment)

                                            @if($order->payment->status === 'paid')

                                                <span class="badge bg-success">
                                                    Paid
                                                </span>

                                            @elseif($order->payment->status === 'pending')

                                                <span class="badge bg-warning">
                                                    Pending
                                                </span>

                                            @elseif($order->payment->status === 'failed')

                                                <span class="badge bg-danger">
                                                    Failed
                                                </span>

                                            @else

                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($order->payment->status) }}
                                                </span>

                                            @endif

                                        @else

                                            <span class="badge bg-secondary">
                                                No Payment
                                            </span>

                                        @endif

                                    </td>

                                    {{-- Order Status --}}
                                    <td>

                                        @php
                                            $status = strtolower($order->status);
                                        @endphp
                                        @if($status === 'pending')

                                            <span class="badge bg-warning">
                                                Pending
                                            </span>

                                            @elseif($status === 'confirmed')

                                                <span class="badge bg-primary">
                                                    Confirmed
                                                </span>

                                            @elseif($status === 'preparing')

                                                <span class="badge bg-info">
                                                    Preparing
                                                </span>

                                            @elseif($status === 'completed')

                                                <span class="badge bg-success">
                                                    Completed
                                                </span>

                                            @elseif($status === 'cancelled')

                                                <span class="badge bg-danger">
                                                    Cancelled
                                                </span>

                                            @else

                                            <span class="badge bg-secondary">
                                                {{ ucfirst($order->status) }}
                                            </span>

                                        @endif

                                        
                                            
                                    </td>

                                    {{-- Total --}}
                                    <td>
                                        Rs. {{ number_format($order->total, 2) }}
                                    </td>

                                    {{-- Action --}}
                                    <td>

                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                           class="btn btn-sm btn-icon text-primary"
                                           data-bs-toggle="tooltip"
                                           title="View Order">

                                            <span class="btn-inner">

                                                <svg class="icon-20"
                                                     width="20"
                                                     viewBox="0 0 24 24"
                                                     fill="none"
                                                     xmlns="http://www.w3.org/2000/svg">

                                                    <path d="M2.25 12C3.5 7.5 7.5 4.5 12 4.5C16.5 4.5 20.5 7.5 21.75 12C20.5 16.5 16.5 19.5 12 19.5C7.5 19.5 3.5 16.5 2.25 12Z"
                                                          stroke="currentColor"
                                                          stroke-width="1.5"/>

                                                    <circle cx="12"
                                                            cy="12"
                                                            r="3"
                                                            stroke="currentColor"
                                                            stroke-width="1.5"/>

                                                </svg>

                                            </span>

                                        </a>

                                    </td>

                                    {{-- Created Date --}}
                                    <td>
                                        {{ $order->created_at->format('d M Y, h:i A') }}
                                    </td>

                                    

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="9" class="text-center">

                                        No Orders Found

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="d-flex justify-content-center mt-4">

                    {{ $orders->links() }}

                </div>

            </div>

        </div>

    </div>
</div>

@endsection