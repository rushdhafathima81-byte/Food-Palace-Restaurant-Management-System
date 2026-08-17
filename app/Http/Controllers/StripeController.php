<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\StripeClient;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\OrderSummaryService;
use App\Models\Payment;


class StripeController extends Controller
{
   public function checkout(Request $request)
{
    $stripe = new StripeClient(
        config('services.stripe.secret')
    );

    $total = (float) $request->total;
    $type = $request->type;

    // Validate order type
    if (!in_array($type, [
        'dine_in',
        'take_away',
        'home_delivery',
        'table_reservation'
    ])) {
        return back()->with('error', 'Invalid order type.');
    }

    $session = $stripe->checkout->sessions->create([
        'line_items' => [
            [
                'price_data' => [
                    'currency' => 'lkr',

                    'product_data' => [
                        'name' => 'Food Palace Order',
                    ],

                    'unit_amount' => (int) ($total * 100),
                ],

                'quantity' => 1,
            ],
        ],

        'mode' => 'payment',

        // IMPORTANT
        'metadata' => [
            'order_type' => $type,
        ],

        'success_url' => route('stripe.success')
            . '?session_id={CHECKOUT_SESSION_ID}',

        'cancel_url' => route('stripe.cancel'),
    ]);

    return redirect($session->url);
}
    // public function success(Request $request)
    // {
    //     return view('stripe.success', [
    //         'sessionId' => $request->session_id
    //     ]);
    // }
    public function success(Request $request)
{
    $stripe = new StripeClient(
        config('services.stripe.secret')
    );

    $session = $stripe->checkout->sessions->retrieve(
        $request->session_id
    );

    if ($session->payment_status === 'paid') {

        $cart = session()->get('cart', []);

        // Get order type from Stripe metadata
        $type = $session->metadata->order_type ?? null;

        // Make sure order type exists
        if (!$type) {
            return back()->with(
                'error',
                'Order type is missing.'
            );
        }

        $summary = app(OrderSummaryService::class)
            ->calculate($cart, $type);

        // DB::transaction(function () use (
        //     $cart,
        //     $summary,
        //     $type
        DB::transaction(function () use (
            $cart,
            $summary,
            $type,
            $session

        ) {

            $order = Order::create([
                'user_id' => Auth::id(),

                'order_type' => $type,

                'payment_method' => 'card',

                'payment_status' => 'paid',

                'status' => 'confirmed',

                'subtotal' => $summary['subtotal'],

                'discount' => $summary['discount'],

                'delivery_fee' => $summary['deliveryFee'],

                'service_charge' => $summary['serviceCharge'],

                'tax' => $summary['tax'],

                'total' => $summary['total'],
            ]);

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'card',
                'transaction_id' => $session->id,
                'amount' => $summary['total'],
                'currency' => 'LKR',
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            foreach ($cart as $item) {

                $order->items()->create([
                    'menu_item_id' => $item['menu_item_id'],
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'total' => $item['price'] * $item['qty'],
                ]);
            }
        });

        session()->forget('cart');
        session()->forget('order_type');
    }

    return view('stripe.success', [
        'sessionId' => $request->session_id
    ]);
}

    public function cancel()
    {
        return view('stripe.cancel');
    }
}