<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invoice - Order #{{ $order->id }}</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f5f5;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .invoice-container {
            max-width: 900px;
            margin: auto;
            background: #fff;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.08);
        }

        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #f28c28;
            padding-bottom: 25px;
            margin-bottom: 25px;
        }

        .restaurant-name {
            font-size: 30px;
            font-weight: bold;
            color: #f28c28;
            margin-bottom: 8px;
        }

        .restaurant-info {
            font-size: 14px;
            line-height: 1.6;
            color: #666;
        }

        .invoice-title {
            text-align: right;
        }

        .invoice-title h1 {
            margin: 0;
            font-size: 32px;
            color: #333;
        }

        .invoice-title p {
            margin: 6px 0;
            font-size: 14px;
            color: #666;
        }

        .section {
            margin-bottom: 25px;
        }

        .section-title {
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 12px;
            color: #333;
        }

        .details-wrapper {
            display: flex;
            justify-content: space-between;
            gap: 40px;
        }

        .details-box {
            width: 50%;
        }

        .details-box p {
            margin: 6px 0;
            font-size: 14px;
        }

        .details-box strong {
            display: inline-block;
            min-width: 120px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th {
            background: #f28c28;
            color: #fff;
            padding: 12px;
            font-size: 14px;
            text-align: left;
        }

        table td {
            padding: 11px 12px;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        table th:nth-child(3),
        table th:nth-child(4),
        table th:nth-child(5),
        table td:nth-child(3),
        table td:nth-child(4),
        table td:nth-child(5) {
            text-align: right;
        }

        .summary {
            width: 350px;
            margin-left: auto;
            margin-top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 7px 0;
            font-size: 14px;
        }

        .summary-total {
            border-top: 2px solid #333;
            margin-top: 8px;
            padding-top: 12px;
            font-size: 18px;
            font-weight: bold;
        }

        .payment-box {
            border: 1px solid #ddd;
            padding: 18px;
            margin-top: 20px;
        }

        .payment-box p {
            margin: 7px 0;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }

        .status-paid {
            background: #d1fae5;
            color: #065f46;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .status-other {
            background: #e5e7eb;
            color: #374151;
        }

        .notes {
            margin-top: 20px;
            padding: 15px;
            background: #f9f9f9;
            border-left: 4px solid #f28c28;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            border-top: 1px solid #ddd;
            margin-top: 35px;
            padding-top: 20px;
            font-size: 13px;
            color: #777;
        }

        .print-button {
            text-align: center;
            margin-bottom: 20px;
        }

        .print-button button {
            background: #f28c28;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .print-button button:hover {
            background: #d97706;
        }

        @media print {

            body {
                background: #fff;
                padding: 0;
            }

            .invoice-container {
                box-shadow: none;
                max-width: 100%;
                padding: 20px;
            }

            .print-button {
                display: none;
            }
        }

        @media (max-width: 700px) {

            body {
                padding: 10px;
            }

            .invoice-container {
                padding: 20px;
            }

            .invoice-header,
            .details-wrapper {
                flex-direction: column;
            }

            .invoice-title {
                text-align: left;
                margin-top: 20px;
            }

            .details-box {
                width: 100%;
            }

            .summary {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="print-button">
        <button onclick="window.print()">
            Print Bill
        </button>
    </div>


    <div class="invoice-container">

        {{-- Header --}}
        <div class="invoice-header">

            <div>
                <div class="restaurant-name">
                    Food Palace
                </div>

                <div class="restaurant-info">
                    Restaurant &amp; Food Service<br>
                    Sri Lanka<br>
                    Phone: +94 XX XXX XXXX
                </div>
            </div>


            <div class="invoice-title">

                <h1>INVOICE</h1>

                <p>
                    <strong>Invoice #:</strong>
                    {{ $order->id }}
                </p>

                <p>
                    <strong>Date:</strong>
                    {{ $order->created_at->format('d M Y') }}
                </p>

                <p>
                    <strong>Time:</strong>
                    {{ $order->created_at->format('h:i A') }}
                </p>

            </div>

        </div>


        {{-- Customer + Order Details --}}
        <div class="section">

            <div class="details-wrapper">

                {{-- Customer --}}
                <div class="details-box">

                    <div class="section-title">
                        Customer Details
                    </div>

                    <p>
                        <strong>Name:</strong>
                        {{ $order->customer_name ?? '-' }}
                    </p>

                    <p>
                        <strong>Phone:</strong>
                        {{ $order->phone_number ?? '-' }}
                    </p>

                    <p>
                        <strong>Address:</strong>
                        {{ $order->address ?? '-' }}
                    </p>

                    <p>
                        <strong>City:</strong>
                        {{ $order->city ?? '-' }}
                    </p>

                    @if($order->user)
                        <p>
                            <strong>Email:</strong>
                            {{ $order->user->email }}
                        </p>
                    @endif

                </div>


                {{-- Order --}}
                <div class="details-box">

                    <div class="section-title">
                        Order Details
                    </div>

                    <p>
                        <strong>Order ID:</strong>
                        #{{ $order->id }}
                    </p>

                    <p>
                        <strong>Order Type:</strong>
                        {{ ucwords(str_replace('_', ' ', $order->order_type)) }}
                    </p>

                    <p>
                        <strong>Status:</strong>
                        {{ ucfirst($order->status) }}
                    </p>

                    @if($order->number_of_guests)
                        <p>
                            <strong>Guests:</strong>
                            {{ $order->number_of_guests }}
                        </p>
                    @endif

                    @if($order->table_number)
                        <p>
                            <strong>Table:</strong>
                            {{ $order->table_number }}
                        </p>
                    @endif

                    @if($order->pickup_time)
                        <p>
                            <strong>Pickup:</strong>
                            {{ $order->pickup_time }}
                        </p>
                    @endif

                    @if($order->reservation_date)
                        <p>
                            <strong>Reservation:</strong>
                            {{ $order->reservation_date }}
                        </p>
                    @endif

                    @if($order->reservation_time)
                        <p>
                            <strong>Time:</strong>
                            {{ $order->reservation_time }}
                        </p>
                    @endif

                </div>

            </div>

        </div>


        {{-- Delivery Information --}}
        @if($order->delivery_address || $order->delivery_instructions)

            <div class="section">

                <div class="section-title">
                    Delivery Information
                </div>

                @if($order->delivery_address)
                    <p style="font-size: 14px;">
                        <strong>Address:</strong>
                        {{ $order->delivery_address }}
                    </p>
                @endif

                @if($order->delivery_instructions)
                    <p style="font-size: 14px;">
                        <strong>Instructions:</strong>
                        {{ $order->delivery_instructions }}
                    </p>
                @endif

            </div>

        @endif


        {{-- Ordered Items --}}
        <div class="section">

            <div class="section-title">
                Ordered Items
            </div>

            <table>

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Item</th>
                        <th>Price</th>
                        <th>Qty</th>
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

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" style="text-align:center;">
                                No items found.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Price Summary --}}
        <div class="summary">

            <div class="summary-row">

                <span>Subtotal</span>

                <strong>
                    Rs. {{ number_format($order->subtotal, 2) }}
                </strong>

            </div>


            <div class="summary-row">

                <span>Discount</span>

                <strong>
                    Rs. {{ number_format($order->discount, 2) }}
                </strong>

            </div>


            <div class="summary-row">

                <span>Delivery Fee</span>

                <strong>
                    Rs. {{ number_format($order->delivery_fee, 2) }}
                </strong>

            </div>


            <div class="summary-row">

                <span>Service Charge</span>

                <strong>
                    Rs. {{ number_format($order->service_charge, 2) }}
                </strong>

            </div>


            <div class="summary-row">

                <span>Tax</span>

                <strong>
                    Rs. {{ number_format($order->tax, 2) }}
                </strong>

            </div>


            <div class="summary-row summary-total">

                <span>
                    Grand Total
                </span>

                <span>
                    Rs. {{ number_format($order->total, 2) }}
                </span>

            </div>

        </div>


        {{-- Payment Details --}}
        <div class="payment-box">

            <div class="section-title">
                Payment Details
            </div>

            @if($order->payment)

                <p>
                    <strong>Payment Method:</strong>

                    {{ ucwords(
                        str_replace(
                            '_',
                            ' ',
                            $order->payment->payment_method
                        )
                    ) }}
                </p>

                <p>
                    <strong>Payment Gateway:</strong>

                    {{ $order->payment->payment_gateway ?? '-' }}
                </p>

                <p>
                    <strong>Transaction ID:</strong>

                    {{ $order->payment->transaction_id ?? '-' }}
                </p>

                <p>
                    <strong>Amount:</strong>

                    Rs. {{ number_format($order->payment->amount, 2) }}
                </p>

                <p>
                    <strong>Currency:</strong>

                    {{ $order->payment->currency ?? 'LKR' }}
                </p>

                <p>
                    <strong>Status:</strong>

                    @if($order->payment->status === 'paid')

                        <span class="status status-paid">
                            Paid
                        </span>

                    @elseif($order->payment->status === 'pending')

                        <span class="status status-pending">
                            Pending
                        </span>

                    @elseif($order->payment->status === 'failed')

                        <span class="status status-failed">
                            Failed
                        </span>

                    @else

                        <span class="status status-other">
                            {{ ucfirst($order->payment->status) }}
                        </span>

                    @endif

                </p>

                @if($order->payment->paid_at)

                    <p>
                        <strong>Paid At:</strong>

                        {{ $order->payment->paid_at->format('d M Y, h:i A') }}
                    </p>

                @endif

            @else

                <p>
                    No payment information available.
                </p>

            @endif

        </div>


        {{-- Notes --}}
        @if($order->notes)

            <div class="notes">

                <strong>Order Notes:</strong>

                <div style="margin-top: 6px;">
                    {{ $order->notes }}
                </div>

            </div>

        @endif


        {{-- Footer --}}
        <div class="footer">

            <strong>Thank you for ordering from Food Palace!</strong>

            <br>

            We appreciate your business.

        </div>

    </div>

</body>

</html>