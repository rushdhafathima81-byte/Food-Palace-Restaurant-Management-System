<?php

namespace App\Http\Controllers;

use App\Services\OrderService;
use App\Services\OrderSummaryService;
use Illuminate\Http\Request;
use Stripe\StripeClient;
use App\Services\SmsService;

class StripeController extends Controller
{
    public function checkout(Request $request, OrderService $orderService, OrderSummaryService $summaryService)
    {
        $stripe = new StripeClient(config('services.stripe.secret'));

        $pending = $orderService->pendingData();
        $type = $pending['order_type'] ?? $request->query('type');
        $cart = session()->get('cart', []);

        if (!$type || empty($cart)) {
            return redirect()->route('checkout', ['type' => $type])
                ->with('error', 'Order information is missing.');
        }

        $summary = $summaryService->calculate($cart, $type);

        $session = $stripe->checkout->sessions->create([
            'line_items' => [
                [
                    'price_data' => [
                        'currency' => 'lkr',
                        'product_data' => [
                            'name' => 'Food Palace Order',
                        ],
                        'unit_amount' => (int) round($summary['total'] * 100),
                    ],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
            'metadata' => [
                'order_type' => $type,
            ],
            'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe.cancel'),
        ]);

        return redirect()->away($session->url);
    }

    public function success(
        Request $request,
        OrderService $orderService,
        OrderSummaryService $summaryService
    ) {
        $stripe = new StripeClient(config('services.stripe.secret'));

        $session = $stripe->checkout->sessions->retrieve($request->session_id);

        if ($session->payment_status !== 'paid') {
            return redirect()->route('stripe.cancel');
        }

        $order = $orderService->createFromSession(
            $summaryService,
            'stripe',
            'paid',
            'confirmed',
            [
                'payment_gateway' => 'stripe',
                'transaction_id' => $session->id,
                'currency' => 'LKR',
            ]
        );

        // Send order confirmation SMS after successful Stripe payment
        app(SmsService::class)->sendOrderConfirmation($order);

        // session(['last_order_id' => $order->id]);

        // $orderService->clearCheckoutSession();

        session(['last_order_id' => $order->id]);
        $orderService->clearCheckoutSession();
        session(['last_order_id' => $order->id]);

        return view('stripe.success', [
            'sessionId' => $request->session_id,
            'order' => $order,
        ]);
    }

    public function cancel()
    {
        return view('stripe.cancel');
    }
}
