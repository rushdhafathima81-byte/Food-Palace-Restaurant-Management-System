<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use App\Services\OrderSummaryService;
use Illuminate\Http\Request;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Services\SmsService;

class PaypalController extends Controller
{
    public function checkout(
        Request $request,
        OrderService $orderService,
        OrderSummaryService $summaryService
    ) {
        $pending = $orderService->pendingData();
        $type = $pending['order_type'] ?? $request->type;
        $cart = session()->get('cart', []);

        if (!$type || empty($cart)) {
            return back()->with('error', 'Order information is missing.');
        }

        $summary = $summaryService->calculate($cart, $type);

        $provider = new PayPalClient();
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $paypalAmount = number_format($summary['total'], 2, '.', '');

        $response = $provider->createOrder([
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'reference_id' => 'ORDER-' . time(),
                'description' => 'Food Palace Order',
                'amount' => [
                    'currency_code' => 'USD',
                    'value' => $paypalAmount,
                ],
            ]],
            'application_context' => [
                'brand_name' => 'Food Palace',
                'landing_page' => 'LOGIN',
                'user_action' => 'PAY_NOW',
                'return_url' => route('paypal.success'),
                'cancel_url' => route('paypal.cancel'),
            ],
        ]);

        if (($response['status'] ?? null) !== 'CREATED' || empty($response['id'])) {
            return back()->with('error', 'Unable to create PayPal payment.');
        }

        session([
            'paypal_order_id' => $response['id'],
            'paypal_order_type' => $type,
        ]);

        foreach ($response['links'] ?? [] as $link) {
            if (($link['rel'] ?? null) === 'approve') {
                return redirect()->away($link['href']);
            }
        }

        return back()->with('error', 'PayPal approval URL was not found.');
    }

    /**
     * PayPal Success
     *
     * PayPal redirects the customer here
     * after the customer approves the payment.
     */
    public function success(
        Request $request,
        OrderService $orderService,
        OrderSummaryService $summaryService
    ) {
        /*
        |--------------------------------------------------------------------------
        | PayPal Order ID
        |--------------------------------------------------------------------------
        |
        | PayPal sends the order ID as "token"
        | when returning from the approval page.
        |
        */

        $paypalOrderId = $request->query('token');
        $sessionPaypalOrderId = session()->get('paypal_order_id');

        if (!$paypalOrderId || $paypalOrderId !== $sessionPaypalOrderId) {
            return redirect()
                ->route('checkout')
                ->with('error', 'PayPal order ID is missing.');
        }

        $provider = new PayPalClient();
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($paypalOrderId);

        if (($response['status'] ?? null) !== 'COMPLETED') {
            return redirect()
                ->route('checkout')
                ->with('error', 'PayPal payment was not completed.');
        }

        $order = $orderService->createFromSession(
            $summaryService,
            'paypal',
            'paid',
            'confirmed',
            [
                'payment_gateway' => 'paypal',
                'transaction_id' => $paypalOrderId,
                'currency' => 'USD',
            ]
        );

        // Send confirmation SMS after successful PayPal payment
        app(SmsService::class)->sendOrderConfirmation($order);

        session(['last_order_id' => $order->id]);

        $orderService->clearCheckoutSession();

        return view('paypal.success', [
            'order' => $order,
        ]);

        // session(['last_order_id' => $order->id]);

        // $orderService->clearCheckoutSession();

        // return view('paypal.success', [
        //     'order' => $order,
        // ]);
    }

    /**
     * PayPal Cancel
     */
    public function cancel()
    {
        /*
        |--------------------------------------------------------------------------
        | Remove PayPal Session Data
        |--------------------------------------------------------------------------
        */

        session()->forget([
            'paypal_order_id',
            'paypal_order_type',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Show Cancel Page
        |--------------------------------------------------------------------------
        */

        return view('paypal.cancel');
    }

    /**
     * Optional Manual Capture Endpoint
     *
     * This is not required for the redirect flow because
     * success() performs the capture.
     */
    public function capture(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Capture is handled automatically after PayPal approval.',
        ], 400);
    }
}