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
            'payment_method' => 'required|in:cash_on_delivery,card,online',
        ]);

        $paymentMethod = $request->payment_method;

        /*
        |--------------------------------------------------------------------------
        | Cash on Delivery
        |--------------------------------------------------------------------------
        */
        if ($paymentMethod === 'cash_on_delivery') {

            // Existing order save logic will be added later

            return redirect()
                ->route('order.success')
                ->with('success', 'Order placed successfully.');
        }


        /*
        |--------------------------------------------------------------------------
        | Card Payment - Stripe
        |--------------------------------------------------------------------------
        */
        if ($paymentMethod === 'card') {

        //         $cart = session()->get('cart', []);

        //         $type = $request->type;

        //         // Save order type for Stripe success
        //         session()->put('order_type', $type);

        //         $summary = $orderSummaryService->calculate(
        //             $cart,
        //             $type
        //         );

        //         return redirect()->route('stripe.checkout', [
        //             'total' => $summary['total'],
        //             'type' => $type,]);
        // }

        if ($paymentMethod === 'card') {

            $cart = session()->get('cart', []);

            $type = $request->type;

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

            // Online payment gateway will be added later

            return back()
                ->with('error', 'Online payment is not available yet.');
        }
    }
}