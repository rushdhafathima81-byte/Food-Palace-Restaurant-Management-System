<?php

namespace App\Http\Controllers\order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\QrTable;
use App\Services\OrderService;
use App\Services\OrderSummaryService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(
        Request $request,
        OrderService $orderService,
        OrderSummaryService $orderSummaryService
    ) {
        $request->validate([
            'payment_method' => 'required|in:cash_on_delivery,bank_transfer,card,stripe,paypal,payhere,cybersource',
            'type' => 'required|in:dine_in,take_away,home_delivery,table_reservation',
            'customer_name' => 'nullable|string|max:255',
            'phone_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'number_of_guests' => 'nullable|integer|min:1|max:10',
            'table_number' => 'nullable|string|max:255',
            'pickup_time' => 'nullable|date_format:H:i',
            'delivery_address' => 'nullable|string',
            'delivery_instructions' => 'nullable|string',
            'reservation_date' => 'nullable|date',
            'reservation_time' => 'nullable|date_format:H:i',
            'special_request' => 'nullable|string',
        ]);

        $paymentMethod = $request->payment_method;
        $type = $request->type;

        /*
        |--------------------------------------------------------------------------
        | Card Payment
        |--------------------------------------------------------------------------
        */

        if ($paymentMethod === 'card') {
            return back()->with(
                'error',
                'Please select a payment gateway.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Store Checkout Data
        |--------------------------------------------------------------------------
        */

        $orderService->storeCheckoutData($request, $type);

        /*
        |--------------------------------------------------------------------------
        | Cash on Delivery / Bank Transfer
        |--------------------------------------------------------------------------
        */

        if (in_array($paymentMethod, [
            'cash_on_delivery',
            'bank_transfer'
        ], true)) {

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

            /*
            |--------------------------------------------------------------------------
            | Create Order
            |--------------------------------------------------------------------------
            */

            $order = $orderService->createFromSession(
                $orderSummaryService,
                $paymentMethod,
                'pending',
                'pending',
                [
                    'payment_gateway' => null,
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | QR Dine-in Table
            |--------------------------------------------------------------------------
            */

            $tableNumber = session('active_dining_session');

            if ($type === 'dine_in' && $tableNumber) {

                QrTable::where(
                    'table_number',
                    $tableNumber
                )->update([
                    'status' => 'available'
                ]);

                session()->forget([
                    'active_dining_session',
                    'order_type'
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Save Last Order
            |--------------------------------------------------------------------------
            */

            session([
                'last_order_id' => $order->id
            ]);

            /*
            |--------------------------------------------------------------------------
            | Clear Checkout Session
            |--------------------------------------------------------------------------
            */

            $orderService->clearCheckoutSession();

            /*
            |--------------------------------------------------------------------------
            | Clear Cart
            |--------------------------------------------------------------------------
            */

            session()->forget('cart');

            return redirect()->route('order.success');
        }

        /*
        |--------------------------------------------------------------------------
        | External Payment Gateways
        |--------------------------------------------------------------------------
        */

        return match ($paymentMethod) {

            'stripe' =>
                redirect()->route('stripe.checkout'),

            'paypal' =>
                redirect()->route('paypal.checkout'),

            'payhere' =>
                redirect()->route('payhere.checkout'),

            'cybersource' =>
                redirect()->route('cybersource.checkout'),

            default =>
                back()->with(
                    'error',
                    'Invalid payment method.'
                ),
        };
    }
}