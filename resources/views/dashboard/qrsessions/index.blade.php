@extends('dashboard.layouts.app')

@section('content')

<div class="row">
    <div class="col-sm-12">

        <div class="card">

            {{-- HEADER --}}
            <div class="card-header">
                <div class="header-title">
                    <h4 class="card-title mb-0">
                        QR Dine-in Sessions
                    </h4>
                </div>
            </div>

            <div class="card-body">

                {{-- SUCCESS --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- ERROR --}}
                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif


                {{-- TABLE --}}
                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Table</th>
                                <th>Ordered Items</th>
                                <th>Rounds Ordered</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th width="200">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($sessions as $session)

                                <tr>

                                    {{-- TABLE --}}
                                    <td>
                                        <strong>
                                            Table {{ $session->table->table_number ?? '-' }}
                                        </strong>
                                    </td>


                                    {{-- ORDERED ITEMS --}}
                                    <td style="min-width: 280px;">

                                        @forelse($session->orders as $order)

                                            {{-- ORDER NUMBER --}}
                                            <div class="mb-2">

                                                <div class="d-flex justify-content-between align-items-center">

                                                    <strong class="text-primary">
                                                        {{ $order->order_number }}
                                                    </strong>

                                                    <small class="text-muted">
                                                        {{ $order->created_at->format('h:i A') }}
                                                    </small>

                                                </div>


                                                {{-- ITEMS --}}
                                                @forelse($order->items as $item)

                                                    <div class="d-flex justify-content-between align-items-center border-bottom py-1">

                                                        <div>

                                                            <span class="fw-semibold">
                                                                {{ $item->product->name ?? 'Unknown Item' }}
                                                            </span>

                                                            <small class="text-muted">
                                                                × {{ $item->quantity }}
                                                            </small>

                                                        </div>

                                                        <span class="text-muted small">
                                                            Rs {{ number_format($item->total_price, 2) }}
                                                        </span>

                                                    </div>

                                                @empty

                                                    <small class="text-muted">
                                                        No items
                                                    </small>

                                                @endforelse

                                            </div>

                                        @empty

                                            <span class="text-muted">
                                                No orders yet
                                            </span>

                                        @endforelse

                                    </td>


                                    {{-- ROUNDS --}}
                                    <td>
                                        <span class="badge bg-info">
                                            {{ $session->orders->count() }}
                                        </span>
                                    </td>


                                    {{-- TOTAL --}}
                                    <td>
                                        <strong>
                                            Rs {{ number_format($session->total_amount, 2) }}
                                        </strong>
                                    </td>


                                    {{-- SESSION STATUS --}}
                                    <td>

                                        @if($session->status === 'active')

                                            <span class="badge bg-success">
                                                Active
                                            </span>

                                        @elseif($session->status === 'completed')

                                            <span class="badge bg-primary">
                                                Completed
                                            </span>

                                        @else

                                            <span class="badge bg-secondary">
                                                {{ ucfirst(str_replace('_', ' ', $session->status)) }}
                                            </span>

                                        @endif

                                    </td>


                                    {{-- PAYMENT --}}
                                    <td>

                                        @if($session->payment_status === 'pending_cash')

                                            <span class="badge bg-warning text-dark">
                                                Waiting for Cash
                                            </span>

                                        @elseif($session->payment_status === 'paid')

                                            <span class="badge bg-success">
                                                Paid
                                            </span>

                                        @else

                                            <span class="badge bg-secondary">
                                                {{ ucfirst(str_replace('_', ' ', $session->payment_status ?? 'Not Paid')) }}
                                            </span>

                                        @endif

                                    </td>


                                    {{-- ACTION --}}
                                    <td>

                                        @if($session->payment_status === 'pending_cash')

                                            <form
                                                action="{{ route('admin.qrsessions.confirmCash', $session->id) }}"
                                                method="POST"
                                            >

                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-success"
                                                >
                                                    ✓ Confirm Cash Received
                                                </button>

                                            </form>

                                        @else

                                            <span class="text-muted small">
                                                —
                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td
                                        colspan="7"
                                        class="text-center text-muted py-5"
                                    >
                                        No active dine-in sessions
                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- PAGINATION --}}
                <div class="d-flex justify-content-center mt-3">

                    {{ $sessions->links() }}

                </div>

            </div>

        </div>

    </div>
</div>

@endsection