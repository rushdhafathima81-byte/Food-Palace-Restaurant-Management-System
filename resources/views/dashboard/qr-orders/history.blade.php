@extends('dashboard.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">

        <div class="card">

            {{-- HEADER --}}
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="header-title">
                    <h4 class="card-title mb-0">
                        QR Order History
                    </h4>
                </div>
            </div>

            

            <div class="card-body">

                {{-- SUCCESS MESSAGE --}}

                {{-- SEARCH & FILTER --}}
<form method="GET" action="{{ url()->current() }}" class="mb-4">

    <div class="row g-2">

        {{-- Search --}}
        <div class="col-md-4">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                class="form-control"
                placeholder="Search order number or table..."
            >
        </div>

        {{-- Order Status --}}
        <div class="col-md-2">
            <select name="order_status" class="form-select">

                <option value="">All Order Status</option>

                <option value="placed"
                    {{ request('order_status') == 'placed' ? 'selected' : '' }}>
                    Placed
                </option>

                <option value="payment_pending"
                    {{ request('order_status') == 'payment_pending' ? 'selected' : '' }}>
                    Payment Pending
                </option>

                <option value="completed"
                    {{ request('order_status') == 'completed' ? 'selected' : '' }}>
                    Completed
                </option>

            </select>
        </div>

        {{-- Payment Method --}}
        <div class="col-md-2">
            <select name="payment_method" class="form-select">

                <option value="">All Payment Methods</option>

                <option value="cash"
                    {{ request('payment_method') == 'cash' ? 'selected' : '' }}>
                    Cash
                </option>

                <option value="card"
                    {{ request('payment_method') == 'card' ? 'selected' : '' }}>
                    Card
                </option>

                <option value="stripe"
                    {{ request('payment_method') == 'stripe' ? 'selected' : '' }}>
                    Stripe
                </option>

                <option value="payhere"
                    {{ request('payment_method') == 'payhere' ? 'selected' : '' }}>
                    PayHere
                </option>

                <option value="online"
                    {{ request('payment_method') == 'online' ? 'selected' : '' }}>
                    Online
                </option>

            </select>
        </div>

        {{-- Payment Status --}}
        <div class="col-md-2">
            <select name="payment_status" class="form-select">

                <option value="">All Payment Status</option>

                <option value="paid"
                    {{ request('payment_status') == 'paid' ? 'selected' : '' }}>
                    Paid
                </option>

                <option value="pending_cash"
                    {{ request('payment_status') == 'pending_cash' ? 'selected' : '' }}>
                    Cash Pending
                </option>

            </select>
        </div>

        {{-- Buttons --}}
        <div class="col-md-2 d-flex gap-2">

            <button type="submit" class="btn btn-primary flex-fill">
                Search
            </button>

            <a
                href="{{ url()->current() }}"
                class="btn btn-outline-secondary"
            >
                Reset
            </a>

        </div>

    </div>

</form>
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- ERROR MESSAGE --}}
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif


                {{-- ORDER HISTORY TABLE --}}
                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Table</th>
                                <th>Order No</th>
                                <th>Order Items</th>
                                <!-- <th>Total</th> -->
                                <th>Payment Method</th>
                                <th>Payment Status</th>
                                <th>Order Status</th>
                                <th>Date & Time</th>
                                <th width="120">Bill</th>
                            </tr>
                        </thead>

                        <tbody>

                        @forelse($orders as $order)

                            <tr>

                                {{-- NUMBER --}}
                                <td>
                                    {{ $loop->iteration + (($orders->currentPage() - 1) * $orders->perPage()) }}
                                </td>


                                {{-- TABLE --}}
                                <td>
                                    <strong>
                                        Table
                                        {{ $order->session->table->table_number ?? '-' }}
                                    </strong>
                                </td>


                                {{-- ORDER NUMBER --}}
                                <td>
                                    <span class="fw-bold">
                                        {{ $order->order_number }}
                                    </span>
                                </td>


                               {{-- ORDER ITEMS --}}
<td style="min-width: 280px;">

    @forelse($order->items as $item)

        <div class="border-bottom pb-2 mb-2">

            {{-- Product Name --}}
            <div class="d-flex justify-content-between align-items-center">

                <strong>
                    {{ $item->product->name ?? 'Unknown Product' }}
                </strong>

                <strong class="text-dark">
                    Rs {{ number_format($item->total_price, 2) }}
                </strong>

            </div>

            {{-- Quantity + Unit Price --}}
            <div class="d-flex justify-content-between mt-1">

                <small class="text-muted">
                    Qty: {{ $item->quantity }}
                </small>

                <small class="text-muted">
                    Rs {{ number_format($item->unit_price ?? ($item->total_price / max($item->quantity, 1)), 2) }}
                    × {{ $item->quantity }}
                </small>

            </div>

        </div>

    @empty

        <span class="text-muted">
            No items
        </span>

    @endforelse

</td>

<!-- 
                                {{-- TOTAL --}}
                                <td>
                                    <strong>
                                        Rs {{ number_format($order->total_amount, 2) }}
                                    </strong>
                                </td> -->


                                {{-- PAYMENT METHOD --}}
                                <td>

                                    @php
                                        $paymentMethod =
                                            $order->session->payment_method
                                            ?? $order->payment_method
                                            ?? null;
                                    @endphp

                                    @if($paymentMethod)

                                        @if(strtolower($paymentMethod) === 'cash')

                                            <span class="badge bg-warning text-dark">
                                                Cash
                                            </span>

                                        @elseif(in_array(strtolower($paymentMethod), ['card', 'stripe', 'payhere', 'online']))

                                            <span class="badge bg-info">
                                                {{ ucfirst($paymentMethod) }}
                                            </span>

                                        @else

                                            <span class="badge bg-secondary">
                                                {{ ucfirst($paymentMethod) }}
                                            </span>

                                        @endif

                                    @else

                                        <span class="text-muted">
                                            Not Paid
                                        </span>

                                    @endif

                                </td>


                                {{-- PAYMENT STATUS --}}
                                <td>

                                    @php
                                        $paymentStatus =
                                            $order->session->payment_status
                                            ?? $order->payment_status
                                            ?? null;
                                    @endphp

                                    @if($paymentStatus === 'paid')

                                        <span class="badge bg-success">
                                            Paid
                                        </span>

                                    @elseif($paymentStatus === 'pending_cash')

                                        <span class="badge bg-warning text-dark">
                                            Cash Pending
                                        </span>

                                    @elseif($paymentStatus)

                                        <span class="badge bg-secondary">
                                            {{ ucfirst(str_replace('_', ' ', $paymentStatus)) }}
                                        </span>

                                    @else

                                        <span class="text-muted">
                                            —
                                        </span>

                                    @endif

                                </td>


                                {{-- ORDER STATUS --}}
                                <td>

                                    @php
                                        $status = $order->status ?? 'unknown';
                                    @endphp

                                    @if($status === 'completed')

                                        <span class="badge bg-success">
                                            Completed
                                        </span>

                                    @elseif($status === 'placed')

                                        <span class="badge bg-primary">
                                            Placed
                                        </span>

                                    @elseif($status === 'payment_pending')

                                        <span class="badge bg-warning text-dark">
                                            Payment Pending
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>

                                    @endif

                                </td>


                                {{-- DATE --}}
                                <td>

                                    @if($order->created_at)

                                        <div>
                                            {{ $order->created_at->format('d M Y') }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $order->created_at->format('h:i A') }}
                                        </small>

                                    @else

                                        —

                                    @endif

                                </td>


                                {{-- BILL BUTTON --}}
                                <td>

                                    <a
                                        href="{{ route('admin.qr.order.bill', $order->id) }}"
                                        class="btn btn-sm btn-primary"
                                    >
                                        View Bill
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="10"
                                    class="text-center text-muted py-5"
                                >
                                    No QR order history found.
                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- PAGINATION --}}
                @if($orders->hasPages())

                    <div class="d-flex justify-content-center mt-4">

                        {{ $orders->links() }}

                    </div>

                @endif

            </div>

        </div>

    </div>
</div>

@endsection
