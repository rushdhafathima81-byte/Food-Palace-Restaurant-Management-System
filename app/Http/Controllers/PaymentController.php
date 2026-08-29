<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\PayhereSetting;

class PaymentController extends Controller
{



public function checkout(Request $request)
{
    $setting = PayhereSetting::firstOrCreate([]);

    if (! $setting->is_enabled) {
        abort(403, 'PayHere payment is currently unavailable.');
    }

    $merchantId = $setting->merchant_id;
    $merchantSecret = $setting->merchant_secret;   // accessor automatic decrypt பண்ணும்
    $sandbox = $setting->sandbox_mode;

    $total = $request->query('total', 0);
    $type = $request->query('type', 'online');

    $orderId = 'ORDER_' . time();
    $amount = number_format($total, 2, '.', '');
    $currency = 'LKR';

    Order::create([
        'user_id' => Auth::id(),
        'order_id' => $orderId,
        'order_type' => $type,
        'payment_method' => 'payhere',
        'payment_status' => 'pending',
        'status' => 'pending',
        'subtotal' => $amount,
        'discount' => 0,
        'delivery_fee' => 0,
        'service_charge' => 0,
        'tax' => 0,
        'total' => $amount,
    ]);

    $hash = strtoupper(
        md5(
            $merchantId . $orderId . $amount . $currency .
            strtoupper(md5($merchantSecret))
        )
    );

    return view('payment.checkout', [
        'merchant_id' => $merchantId,
        'order_id' => $orderId,
        'amount' => $amount,
        'currency' => $currency,
        'hash' => $hash,
        'sandbox' => $sandbox,
    ]);
}

    public function notify(Request $request)
    {
        $merchantId = $request->input('merchant_id');
        $orderId = $request->input('order_id');
        $amount = $request->input('payhere_amount');
        $currency = $request->input('payhere_currency');
        $statusCode = $request->input('status_code');
        $md5sig = $request->input('md5sig');

        $merchantSecret = config('services.payhere.merchant_secret');

        $localMd5sig = strtoupper(
            md5(
                $merchantId . $orderId . $amount . $currency . $statusCode .
                strtoupper(md5($merchantSecret))
            )
        );

        if ($localMd5sig === $md5sig && $statusCode == 2) {
            $order = Order::where('order_id', $orderId)->first();
            if ($order) {
                $order->payment_status = 'paid';
                $order->status = 'completed';
                $order->save();
            }
        }

        return response('OK', 200);
    }

    public function success(Request $request)
    {
        $orderId = $request->query('order_id');
        $order = Order::where('order_id', $orderId)->first();

        return view('payment.success', [
            'order' => $order,
        ]);
    }

    public function cancel(Request $request)
    {
        $orderId = $request->query('order_id');
        $order = Order::where('order_id', $orderId)->first();

        return view('payment.cancel', [
            'order' => $order,
        ]);
    }
}








