<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use App\Models\PayhereSetting;
use App\Services\OrderService;
use App\Services\OrderSummaryService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * PayHere Checkout
     */
    public function checkout(
        Request $request,
        OrderService $orderService,
        OrderSummaryService $summaryService
    ) {
        /*
        |--------------------------------------------------------------------------
        | PayHere Settings
        |--------------------------------------------------------------------------
        */

        $setting = PayhereSetting::firstOrCreate([]);

        if (! $setting->is_enabled) {
            abort(403, 'PayHere payment is currently unavailable.');
        }

        $merchantId = $setting->merchant_id;
        $merchantSecret = $setting->merchant_secret;
        $sandbox = $setting->sandbox_mode;

        /*
        |--------------------------------------------------------------------------
        | Get Pending Order Data
        |--------------------------------------------------------------------------
        */

        $pending = $orderService->pendingData();

        /*
        |--------------------------------------------------------------------------
        | Order Type
        |--------------------------------------------------------------------------
        */

        $type = $pending['order_type']
            ?? session('order_type')
            ?? $request->query('type');

        /*
        |--------------------------------------------------------------------------
        | Save Order Type to Session
        |--------------------------------------------------------------------------
        */

        if ($type) {
            session([
                'order_type' => $type
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Get Cart
        |--------------------------------------------------------------------------
        */

        $cart = session()->get('cart', []);

        /*
        |--------------------------------------------------------------------------
        | Validate Order Information
        |--------------------------------------------------------------------------
        */

        if (! $type) {
            return back()->with(
                'error',
                'Order type is missing.'
            );
        }

        if (empty($cart)) {
            return back()->with(
                'error',
                'Your cart is empty.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Calculate Order Summary
        |--------------------------------------------------------------------------
        */

        $summary = $summaryService->calculate(
            $cart,
            $type
        );

        $amount = number_format(
            $summary['total'],
            2,
            '.',
            ''
        );

        $currency = 'LKR';

        /*
        |--------------------------------------------------------------------------
        | Generate PayHere Order ID
        |--------------------------------------------------------------------------
        */

        $orderId = 'ORDER_' .
            now()->format('YmdHis') .
            '_' .
            random_int(100, 999);

        /*
        |--------------------------------------------------------------------------
        | Create Local Order
        |--------------------------------------------------------------------------
        |
        | PayHere is an online payment method.
        | orders.payment_method = online
        | payments.payment_gateway = payhere
        |
        */

        $order = $orderService->createFromSession(
            $summaryService,
            'online',
            'pending',
            'pending',
            [
                'payment_method' => 'online',
                'payment_gateway' => 'payhere',
                'transaction_id' => $orderId,
                'currency' => $currency,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Generate PayHere Hash
        |--------------------------------------------------------------------------
        */

        $hash = strtoupper(
            md5(
                $merchantId .
                $orderId .
                $amount .
                $currency .
                strtoupper(md5($merchantSecret))
            )
        );

         // ===== TEMP DEBUG (test முடிஞ்சதும் delete பண்ணுங்க) =====
        \Illuminate\Support\Facades\Log::info('PAYHERE DEBUG', [
            'merchant_id' => $merchantId,
            'sandbox'     => $sandbox,
            'order_id'    => $orderId,
            'amount'      => $amount,
            'currency'    => $currency,
            'secret_len'  => strlen($merchantSecret ?? ''),
            'host'        => request()->getHost(),
        ]);
        // ===== END DEBUG =====


        /*
        |--------------------------------------------------------------------------
        | Store PayHere Information in Session
        |--------------------------------------------------------------------------
        */

        session([
            'payhere_order_id' => $orderId,
            'payhere_local_order_id' => $order->id,
            'order_type' => $type,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Return PayHere Checkout Page
        |--------------------------------------------------------------------------
        */

        return view('payment.checkout', [
            'merchant_id' => $merchantId,
            'order_id' => $orderId,
            'amount' => $amount,
            'currency' => $currency,
            'hash' => $hash,
            'sandbox' => $sandbox,
            'notify_url' => config('services.payhere.notify_url'),
            'user' => auth()->user(),
        ]);
    }


    /**
     * PayHere Notify URL
     *
     * PayHere server calls this method after payment.
     */
    public function notify(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Get PayHere Response Data
        |--------------------------------------------------------------------------
        */

        $merchantId = $request->input('merchant_id');
        $orderId = $request->input('order_id');
        $amount = $request->input('payhere_amount');
        $currency = $request->input('payhere_currency');
        $statusCode = $request->input('status_code');
        $md5sig = $request->input('md5sig');

        /*
        |--------------------------------------------------------------------------
        | Get PayHere Settings
        |--------------------------------------------------------------------------
        */

        $setting = PayhereSetting::first();

        if (! $setting) {
            return response(
                'Payment settings not found',
                400
            );
        }

        $merchantSecret = $setting->merchant_secret;

        /*
        |--------------------------------------------------------------------------
        | Generate Local MD5 Signature
        |--------------------------------------------------------------------------
        */

        $localMd5sig = strtoupper(
            md5(
                $merchantId .
                $orderId .
                $amount .
                $currency .
                $statusCode .
                strtoupper(md5($merchantSecret))
            )
        );

        /*
        |--------------------------------------------------------------------------
        | Verify Payment
        |--------------------------------------------------------------------------
        */

        if (
            $localMd5sig === $md5sig &&
            (int) $statusCode === 2
        ) {

            /*
            |--------------------------------------------------------------------------
            | Find Payment
            |--------------------------------------------------------------------------
            */

            $payment = Payment::where(
                'transaction_id',
                $orderId
            )->first();

            if ($payment) {

                /*
                |--------------------------------------------------------------------------
                | Update Payment
                |--------------------------------------------------------------------------
                */

                $payment->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);

                /*
                |--------------------------------------------------------------------------
                | Update Order
                |--------------------------------------------------------------------------
                */

                if ($payment->order) {
                    $payment->order->update([
                        'payment_status' => 'paid',
                        'status' => 'confirmed',
                    ]);
                }

            } else {

                /*
                |--------------------------------------------------------------------------
                | Payment Record Not Found
                |--------------------------------------------------------------------------
                |
                | Try to find the order directly.
                |
                */

                $order = Order::where(
                    'transaction_id',
                    $orderId
                )->first();

                if ($order) {
                    $order->update([
                        'payment_status' => 'paid',
                        'status' => 'confirmed',
                    ]);
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PayHere Requires OK Response
        |--------------------------------------------------------------------------
        */

        return response('OK', 200);
    }


    /**
     * PayHere Success
     */
    public function success(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Get Local Order ID
        |--------------------------------------------------------------------------
        |
        | Prefer the order_id from the query string.
        | Fall back to session value.
        |
        */

        $localOrderId = $request->query('order_id')
            ?? session('payhere_local_order_id');

        /*
        |--------------------------------------------------------------------------
        | Find Order
        |--------------------------------------------------------------------------
        */

        $order = $localOrderId
            ? Order::find($localOrderId)
            : null;

        /*
        |--------------------------------------------------------------------------
        | Show Success Page
        |--------------------------------------------------------------------------
        */

        return view('payment.success', [
            'order' => $order,
        ]);
    }


    /**
     * PayHere Cancel
     */
    public function cancel(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Get Local Order ID
        |--------------------------------------------------------------------------
        */

        $localOrderId = session(
            'payhere_local_order_id'
        );

        $order = $localOrderId
            ? Order::find($localOrderId)
            : null;

        /*
        |--------------------------------------------------------------------------
        | Clear PayHere Session
        |--------------------------------------------------------------------------
        */

        session()->forget([
            'payhere_order_id',
            'payhere_local_order_id',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Show Cancel Page
        |--------------------------------------------------------------------------
        */

        return view('payment.cancel', [
            'order' => $order,
        ]);
    }
}