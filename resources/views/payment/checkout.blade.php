<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
</head>
<body style="text-align:center; font-family: Arial; margin-top: 50px;">
    <h2>Pay Rs. {{ $amount }}</h2>
    <script src="https://www.payhere.lk/lib/payhere.js"></script>
    <button onclick="pay()" style="padding:10px 20px; font-size:16px;">Pay Now</button>
    <script>
        payhere.onCompleted = function (orderId) {
            console.log("Payment completed. OrderID:" + orderId);
        };
        payhere.onDismissed = function () {
            console.log("Payment dismissed");
            window.location.href = "{{ route('payment.cancel', ['order_id' => $order_id]) }}";
        };
        payhere.onError = function (error) {
            console.log("Error:" + error);
            window.location.href = "{{ route('payment.cancel', ['order_id' => $order_id]) }}";
        };
        function pay() {
            // var payment = {
            //     sandbox: true,
            //     merchant_id: "{{ $merchant_id }}",
            //     return_url: "{{ route('payment.success', ['order_id' => $order_id]) }}",
            //     cancel_url: "{{ route('payment.cancel', ['order_id' => $order_id]) }}",
            //     notify_url: "{{ route('payhere.notify') }}",
            //     order_id: "{{ $order_id }}",
            //     items: "Restaurant Order",
            //     amount: "{{ $amount }}",
            //     currency: "{{ $currency }}",
            //     hash: "{{ $hash }}",
            //     first_name: "Saman",
            //     last_name: "Perera",
            //     email: "samanp@gmail.com",
            //     phone: "0771234567",
            //     address: "No.1, Galle Road",
            //     city: "Colombo",
            //     country: "Sri Lanka",
            // };
            var payment = {
                sandbox: @json($sandbox),
                merchant_id: "{{ $merchant_id }}",
                return_url: "{{ route('payment.success', ['order_id' => $order_id]) }}",
                cancel_url: "{{ route('payment.cancel', ['order_id' => $order_id]) }}",
                // notify_url: "{{ route('payhere.notify') }}",
                notify_url: "{{ $notify_url }}",
                order_id: "{{ $order_id }}",
                items: "Restaurant Order",
                amount: "{{ $amount }}",
                currency: "{{ $currency }}",
                hash: "{{ $hash }}",
                first_name: "Saman",
                last_name: "Perera",
                email: "samanp@gmail.com",
                phone: "0771234567",
                address: "No.1, Galle Road",
                city: "Colombo",
                country: "Sri Lanka",
            };
            payhere.startPayment(payment);
        }
    </script>
</body>
</html>