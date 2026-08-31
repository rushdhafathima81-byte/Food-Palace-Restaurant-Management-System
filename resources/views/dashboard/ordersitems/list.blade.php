@extends('dashboard.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">

        <div class="card">
            <form method="GET" action="{{ route('admin.ordersitems') }}" class="mb-3">

                <div class="row g-3">

                    {{-- Search --}}
                    <div class="input-group">

                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Order ID, customer or menu item..."
                        value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">
                        Search
                    </button>

                    @if(request()->filled('search'))
                        <a href="{{ route('admin.ordersitems') }}"
                        class="btn btn-secondary">
                            Clear
                        </a>
                    @endif
                </div>
            </form>
            <form method="GET" action="{{ route('admin.ordersitems') }}" class="mb-4">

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
                    <div class="col-md-3">

                        <label class="form-label">
                            Payment Status
                        </label>

                        <select name="payment_status"
                                class="form-control">

                            <option value="">
                                All Payment Statuses
                            </option>

                            <option value="pending"
                                {{ request('payment_status') == 'pending' ? 'selected' : '' }}>
                                Pending
                            </option>

                            <option value="paid"
                                {{ request('payment_status') == 'paid' ? 'selected' : '' }}>
                                Paid
                            </option>

                            <option value="failed"
                                {{ request('payment_status') == 'failed' ? 'selected' : '' }}>
                                Failed
                            </option>

                        </select>

                    </div>

                </div>

                <div class="mt-3">

                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('admin.ordersitems') }}"
                    class="btn btn-secondary">
                        Clear
                    </a>

                </div>

            </form>  

            <div class="card-header">
                <h4 class="card-title mb-0">
                    Order Items
                </h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Menu Item</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($orderItems as $index => $item)

                                <tr>
                                    <td>
                                        {{ $orderItems->firstItem() + $index }}
                                    </td>

                                    <td>
                                        #{{ $item->order_id }}
                                    </td>

                                    <td>
                                        {{ $item->order->customer_name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $item->name }}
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
                                    <td>
                                        <a href="{{ route('admin.orders.show', $item->order_id) }}"
                                            class="btn btn-sm btn-primary">
                                                View Order
                                        </a>
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8"
                                        class="text-center text-muted">
                                        No order items found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="d-flex justify-content-center mt-4">

                    {{ $orderItems->links() }}

                </div>

            </div>

        </div>

    </div>
</div>

@endsection