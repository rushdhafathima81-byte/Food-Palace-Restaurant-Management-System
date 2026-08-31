@extends('dashboard.layouts.app')

@section('content')

<div class="row">

    <div class="col-sm-12">

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h4 class="card-title mb-0">
                    Payments
                </h4>

            </div>

            <div class="card-body">

                {{-- Search & Filters --}}
                <form method="GET"
                      action="{{ route('admin.payments') }}"
                      class="mb-4">

                    <div class="row g-3">

                        {{-- Search --}}
                        <div class="col-md-4">

                            <label class="form-label">
                                Search
                            </label>

                            <input
                                type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="Order ID, customer or transaction ID"
                            >

                        </div>


                        {{-- Payment Method --}}
                        <div class="col-md-3">

                            <label class="form-label">
                                Payment Method
                            </label>

                            <select name="payment_method"
                                    class="form-control">

                                <option value="">
                                    All Payment Methods
                                </option>

                                <option value="cash_on_delivery"
                                    {{ request('payment_method') == 'cash_on_delivery' ? 'selected' : '' }}>
                                    Cash on Delivery
                                </option>

                                <option value="bank_transfer"
                                    {{ request('payment_method') == 'bank_transfer' ? 'selected' : '' }}>
                                    Bank Transfer
                                </option>

                                <option value="stripe"
                                    {{ request('payment_method') == 'stripe' ? 'selected' : '' }}>
                                    Stripe
                                </option>

                                <option value="paypal"
                                    {{ request('payment_method') == 'paypal' ? 'selected' : '' }}>
                                    PayPal
                                </option>

                                <option value="payhere"
                                    {{ request('payment_method') == 'payhere' ? 'selected' : '' }}>
                                    PayHere
                                </option>

                                <option value="cybersource"
                                    {{ request('payment_method') == 'cybersource' ? 'selected' : '' }}>
                                    CyberSource
                                </option>

                            </select>

                        </div>


                        {{-- Payment Status --}}
                        <div class="col-md-3">

                            <label class="form-label">
                                Payment Status
                            </label>

                            <select name="status"
                                    class="form-control">

                                <option value="">
                                    All Statuses
                                </option>

                                <option value="pending"
                                    {{ request('status') == 'pending' ? 'selected' : '' }}>
                                    Pending
                                </option>

                                <option value="paid"
                                    {{ request('status') == 'paid' ? 'selected' : '' }}>
                                    Paid
                                </option>

                                <option value="failed"
                                    {{ request('status') == 'failed' ? 'selected' : '' }}>
                                    Failed
                                </option>

                            </select>

                        </div>


                        {{-- Buttons --}}
                        <div class="col-md-2 d-flex align-items-end gap-2">

                            <button type="submit"
                                    class="btn btn-primary">
                                Search
                            </button>

                            <a href="{{ route('admin.payments') }}"
                               class="btn btn-secondary">
                                Reset
                            </a>

                        </div>

                    </div>

                </form>


                {{-- Payment Table --}}
                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead>

                            <tr>
                                <th>#</th>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Payment Method</th>
                                <th>Gateway</th>
                                <th>Transaction ID</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Paid At</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                            @forelse($payments as $index => $payment)

                                <tr>

                                    <td>
                                        {{ $payments->firstItem() + $index }}
                                    </td>

                                    <td>
                                        #{{ $payment->order_id }}
                                    </td>

                                    <td>
                                        {{ $payment->order->customer_name ?? '-' }}
                                    </td>

                                    <td>
                                        {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                                    </td>

                                    <td>
                                        {{ $payment->payment_gateway ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $payment->transaction_id ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $payment->currency ?? 'LKR' }}
                                        {{ number_format($payment->amount, 2) }}
                                    </td>

                                    <td>

                                        @if($payment->status === 'paid')

                                            <span class="badge bg-success">
                                                Paid
                                            </span>

                                        @elseif($payment->status === 'pending')

                                            <span class="badge bg-warning">
                                                Pending
                                            </span>

                                        @elseif($payment->status === 'failed')

                                            <span class="badge bg-danger">
                                                Failed
                                            </span>

                                        @else

                                            <span class="badge bg-secondary">
                                                {{ ucfirst($payment->status) }}
                                            </span>

                                        @endif

                                    </td>

                                    <td>
                                        {{ $payment->paid_at
                                            ? $payment->paid_at->format('d M Y, h:i A')
                                            : '-' }}
                                    </td>

                                    <td>

                                        <a href="{{ route('admin.orders.show', $payment->order_id) }}"
                                           class="btn btn-sm btn-primary">
                                            View Order
                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="10"
                                        class="text-center text-muted">

                                        No payments found.

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Pagination --}}
                <div class="d-flex justify-content-center mt-4">

                    {{ $payments->links() }}

                </div>

            </div>

        </div>

    </div>

</div>

@endsection