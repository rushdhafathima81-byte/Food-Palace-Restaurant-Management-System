@extends('dashboard.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <div class="header-title">
                    <h4 class="card-title mb-0">
                        QR Order Bill
                    </h4>
                </div>

                <button
                    onclick="window.print()"
                    class="btn btn-sm btn-primary"
                >
                    Print Bill
                </button>

            </div>

            <div class="card-body">

                {{-- BILL HEADER --}}
                <div class="row mb-4">

                    <div class="col-md-6">
                        <h5>
                            Table:
                            {{ $order->session->table->table_number ?? '-' }}
                        </h5>

                        <p class="mb-1">
                            <strong>Order No:</strong>
                            {{ $order->order_number }}
                        </p>

                        <p class="mb-1">
                            <strong>Date:</strong>
                            {{ $order->created_at?->format('d M Y') }}
                        </p>

                        <p class="mb-1">
                            <strong>Time:</strong>
                            {{ $order->created_at?->format('h:i A') }}
                        </p>
                    </div>

                    <div class="col-md-6 text-md-end">

                        @php
                            $paymentMethod =
                                $order->session->payment_method
                                ?? $order->payment_method
                                ?? null;

                            $paymentStatus =
                                $order->session->payment_status
                                ?? $order->payment_status
                                ?? null;
                        @endphp

                        <p class="mb-2">
                            <strong>Payment Method:</strong>

                            @if($paymentMethod)
                                {{ ucfirst($paymentMethod) }}
                            @else
                                Not Paid
                            @endif
                        </p>

                        <p class="mb-2">
                            <strong>Payment Status:</strong>

                            @if($paymentStatus === 'paid')

                                <span class="badge bg-success">
                                    Paid
                                </span>

                            @elseif($paymentStatus === 'pending_cash')

                                <span class="badge bg-warning text-dark">
                                    Cash Pending
                                </span>

                            @else

                                <span class="badge bg-secondary">
                                    {{ $paymentStatus
                                        ? ucfirst(str_replace('_', ' ', $paymentStatus))
                                        : 'Pending'
                                    }}
                                </span>

                            @endif

                        </p>

                    </div>

                </div>


                {{-- ITEMS --}}
                <div class="table-responsive">

                    <table class="table table-bordered">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Food Item</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($order->items as $item)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>

                                    <td>
                                        {{ $item->product->name ?? 'Unknown Product' }}
                                    </td>

                                    <td class="text-center">
                                        {{ $item->quantity }}
                                    </td>

                                    <td class="text-end">
                                        Rs {{ number_format($item->unit_price, 2) }}
                                    </td>

                                    <td class="text-end">
                                        Rs {{ number_format($item->total_price, 2) }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        No items found
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                        <tfoot>

                            <tr>
                                <th colspan="4" class="text-end">
                                    Order Total
                                </th>

                                <th class="text-end">
                                    Rs {{ number_format($order->total_amount, 2) }}
                                </th>
                            </tr>

                        </tfoot>

                    </table>

                </div>


                {{-- PAYMENT DETAILS --}}
                <div class="row mt-4">

                    <div class="col-md-6">

                        @if($paymentMethod)

                            <div class="card border">

                                <div class="card-body">

                                    <h6 class="mb-3">
                                        Payment Details
                                    </h6>

                                    <p class="mb-1">
                                        <strong>Method:</strong>
                                        {{ ucfirst($paymentMethod) }}
                                    </p>

                                    <p class="mb-0">
                                        <strong>Status:</strong>

                                        {{ $paymentStatus
                                            ? ucfirst(str_replace('_', ' ', $paymentStatus))
                                            : 'Pending'
                                        }}
                                    </p>

                                </div>

                            </div>

                        @endif

                    </div>

                </div>


                {{-- BACK BUTTON --}}
                <div class="mt-4">

                    <a
                        href="{{ route('admin.qr.order.history') }}"
                        class="btn btn-secondary"
                    >
                        ← Back to Order History
                    </a>

                </div>

            </div>

        </div>

    </div>
</div>


{{-- PRINT CSS --}}
<style>

@media print {

    body * {
        visibility: hidden;
    }

    .card,
    .card * {
        visibility: visible;
    }

    .card {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }

    button,
    a {
        display: none !important;
    }

}

</style>

@endsection