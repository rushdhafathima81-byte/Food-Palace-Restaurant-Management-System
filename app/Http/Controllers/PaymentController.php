<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\OrderSummaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function checkout(
        Request $request,
        OrderService $orderService,
        OrderSummaryService $summaryService
    ) {
        $merchantId = config('services.payhere.merchant_id');
        $merchantSecret = config('services.payhere.merchant_secret');

        $pending = $orderService->pendingData();
        $type = $pending['order_type'] ?? $request->query('type');
        $cart = session()->get('cart', []);

        if (!$type || empty($cart)) {
            return back()->with('error', 'Order information is missing.');
        }

public function checkout(Request $request)
{
    $setting = PayhereSetting::firstOrCreate([]);

    if (! $setting->is_enabled) {
        abort(403, 'PayHere payment is currently unavailable.');
    }
        $summary = $summaryService->calculate($cart, $type);
        $amount = number_format($summary['total'], 2, '.', '');
        $currency = 'LKR';
        $orderId = 'ORDER_' . now()->format('YmdHis') . '_' . random_int(100, 999);

        // Create the complete order before sending the customer to PayHere.
        // It remains pending until PayHere notify() confirms payment.
        $order = $orderService->createFromSession(
            $summaryService,
            'payhere',
            'pending',
            'pending',
            [
                'payment_gateway' => 'payhere',
                'transaction_id' => $orderId,
                'currency' => $currency,
            ]
        );

        $hash = strtoupper(
            md5(
                $merchantId . $orderId . $amount . $currency .
                strtoupper(md5($merchantSecret))
            )
        );
        // dd([
        //     'merchant_id' => $merchantId,
        //     'merchant_id_length' => strlen($merchantId),
        //     'order_id' => $orderId,
        //     'amount' => $amount,
        //     'currency' => $currency,
        //     'hash' => $hash,
        //     'secret_exists' => !empty($merchantSecret),
        //     'secret_length' => strlen($merchantSecret ?? ''),
        //     'sandbox' => config('services.payhere.sandbox'),
        // ]);

        // Keep the PayHere reference linked to our actual order.
        session([
            'payhere_order_id' => $orderId,
            'payhere_local_order_id' => $order->id,
        ]);

        // return view('payment.checkout', [
        //     'merchant_id' => $merchantId,
        //     'order_id' => $orderId,
        //     'amount' => $amount,
        //     'currency' => $currency,
        //     'hash' => $hash,
        //     'sandbox' => config('services.payhere.sandbox'),
        // ]);
        return view('payment.checkout', [
            'merchant_id' => $merchantId,
            'order_id' => $orderId,
            'amount' => $amount,
            'currency' => $currency,
            'hash' => $hash,
            'sandbox' => config('services.payhere.sandbox'),
            'notify_url' => config('services.payhere.notify_url'),
            'user' => auth()->user(),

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

        if ($localMd5sig === $md5sig && (int) $statusCode === 2) {
            $payment = Payment::where('transaction_id', $orderId)->first();

            if ($payment) {
                $payment->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);

                $payment->order()->update([
                    'payment_status' => 'paid',
                    'status' => 'confirmed',
                ]);
            }
        }

        return response('OK', 200);
    }

    public function success(Request $request)
    {
        $orderId = $request->query('order_id') ?? session('payhere_local_order_id');
        $order = Order::find($orderId);

        return view('payment.success', [
            'order' => $order,
        ]);
    }

    public function cancel(Request $request)
    {
        $orderId = session('payhere_local_order_id');
        $order = $orderId ? Order::find($orderId) : null;

        return view('payment.cancel', [
            'order' => $order,
        ]);
    }
}








