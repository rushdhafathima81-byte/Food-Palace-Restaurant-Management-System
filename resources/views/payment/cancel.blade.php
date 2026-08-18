<!-- <!DOCTYPE html>
<html>
<head>
    <title>Payment Cancelled</title>
</head>

<body>

<h1>Payment Cancelled</h1>

<p>Your payment was cancelled.</p>

<a href="/payment">
    Try Again
</a>

</body>
</html> -->


<!DOCTYPE html>
<html>
<head>
    <title>Payment Cancelled</title>
</head>
<body style="text-align:center; font-family: Arial; margin-top: 50px;">

    <h1 style="color: red;">❌ Payment Cancelled</h1>

    @if($order)
        <p><strong>Order ID:</strong> {{ $order->order_id }}</p>
        <p><strong>Total:</strong> Rs. {{ $order->total }}</p>
        <p>உங்க payment முடிக்கப்படலை. மறுபடியும் try பண்ணலாம்.</p>
    @endif

    <br>
    <a href="{{ route('checkout') }}">← Try Again</a>

</body>
</html>