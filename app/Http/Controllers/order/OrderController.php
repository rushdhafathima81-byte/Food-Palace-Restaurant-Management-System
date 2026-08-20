<?php

namespace App\Http\Controllers\order;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use App\Services\OrderSummaryService;

class OrderController extends Controller
{
    public function store(
        Request $request,
        OrderSummaryService $orderSummaryService
    ) {
        $request->validate([
            'payment_method' => 'required|in:cash_on_delivery,card,online,paypal,payhere',
            'type' => 'required|in:dine_in,take_away,home_delivery,table_reservation',
        ]);

        $paymentMethod = $request->payment_method;
        $type = $request->type;

        /*
        |--------------------------------------------------------------------------
        | Cash on Delivery
        |--------------------------------------------------------------------------
        */

        if ($paymentMethod === 'cash_on_delivery') {

            // Existing order save logic can be added here later.

            return redirect()
                ->route('order.success')
                ->with(
                    'success',
                    'Order placed successfully.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Card Payment - Stripe
        |--------------------------------------------------------------------------
        */

        if ($paymentMethod === 'card') {

            $cart = session()->get('cart', []);

            if (empty($cart)) {
                return back()->with(
                    'error',
                    'Your cart is empty.'
                );
            }

            $summary = $orderSummaryService->calculate(
                $cart,
                $type
            );

            return redirect()->route('stripe.checkout', [
                'total' => $summary['total'],
                'type' => $type,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Online Payment
        |--------------------------------------------------------------------------
        */

        if ($paymentMethod === 'online') {

            return back()->with(
                'error',
                'Online payment is not available yet.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | PayPal Payment
        |--------------------------------------------------------------------------
        */
        // paypal Payment 

        if ($paymentMethod === 'paypal') {

            $cart = session()->get('cart', []);

            if (empty($cart)) {
                return back()->with(
                    'error',
                    'Your cart is empty.'
                );
            }

            return redirect()->route('paypal.checkout', [
                'type' => $type,
            ]);
        }
 
        // Payhear Payment 
    if ($paymentMethod === 'payhere') {

    $cart = session()->get('cart', []);

    if (empty($cart)) {
        return back()->with(
            'error',
            'Your cart is empty.'
        );
    }

    return redirect()->route('payhere.checkout', [
        'type' => $type,
    ]);
}


        /*
        |--------------------------------------------------------------------------
        | Invalid Payment Method
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'error',
            'Invalid payment method.'
        );
    }
}