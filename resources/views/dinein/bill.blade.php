<!DOCTYPE html>
<html lang="ta">
<head>
    <meta charset="UTF-8">
    <title>இறுதி பில் - மேசை {{ $session->table->table_number }}</title>
    <style>
        body { font-family: sans-serif; padding: 20px; max-width: 500px; margin: auto; }
        .bill-box { border: 1px solid #ddd; padding: 15px; border-radius: 8px; }
        .item-row { display: flex; justify-content: space-between; margin-bottom: 8px; }
        .total-row { display: flex; justify-content: space-between; font-weight: bold; font-size: 18px; border-top: 2px solid #333; padding-top: 10px; margin-top: 10px; }
        .pay-btn { display: block; width: 100%; padding: 12px; margin-top: 10px; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; color: white; }
        .card-btn { background-color: #28a745; }
        .cash-btn { background-color: #ffc107; color: black; }
    </style>
</head>
<body>
    <div class="bill-box">
        <h2>மேசை எண்: {{ $session->table->table_number }}</h2>
        <p>Session Ref: {{ $session->session_token }}</p>
        <hr>

        <h3>ஆர்டர்கள் விவரம்</h3>
        @foreach($session->orders as $order)
            <p><strong>ஆர்டர்: {{ $order->order_number }}</strong></p>
            @foreach($order->items as $item)
                <div class="item-row">
                    <span>{{ $item->product->name ?? 'Item' }} x {{ $item->quantity }}</span>
                    <span>Rs. {{ number_format($item->total_price, 2) }}</span>
                </div>
            @endforeach
        @endforeach

        <div class="total-row">
            <span>மொத்தத் தொகை:</span>
            <span>Rs. {{ number_format($session->total_amount, 2) }}</span>
        </div>

        <form action="{{ route('dinein.pay', $session->session_token) }}" method="POST">
            @csrf
            <button type="submit" name="payment_method" value="card" class="pay-btn card-btn">Card மூலம் செலுத்தவும்</button>
            <button type="submit" name="payment_method" value="cash" class="pay-btn cash-btn">Cash மூலம் செலுத்தவும்</button>
        </form>
    </div>
</body>
</html>