<!-- <!DOCTYPE html>
<html>
<head>
    <title>Payment Successful</title>
</head>

<body>

<h1>Payment Successful!</h1>

<p>Your payment was completed successfully.</p>

<a href="/">
    Back to Home
</a>

</body>
</html> -->

<!DOCTYPE html>
<html>
<head>
    <title>Payment Success</title>
</head>
<body style="text-align:center; font-family: Arial; margin-top: 50px;">

    <h1 style="color: green;">✅ Payment Successful!</h1>

    @if($order)
        <p><strong>Order ID:</strong> {{ $order->order_id }}</p>
        <p><strong>Total:</strong> Rs. {{ $order->total }}</p>
        <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
        <p><strong>Order Status:</strong> {{ ucfirst($order->status) }}</p>

        @if($order->payment_status !== 'paid')
            <p style="color: orange;">
                ⚠️ Status "paid" ஆக update ஆக, notify_url callback வரணும்
                (ngrok setup பண்ணிருந்தா தான் இது நடக்கும்).
            </p>
        @endif
    @else
        <p>Order details கிடைக்கலை.</p>
    @endif

    <br>
    <a href="{{ route('checkout') }}">← Back to Checkout</a>

</body>
</html>