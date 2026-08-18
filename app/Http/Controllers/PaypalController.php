<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderSummaryService;

use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaypalController extends Controller
{
    /**
     * Create PayPal Order
     */
    public function checkout(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Get Order Type
        |--------------------------------------------------------------------------
        */

        $type = $request->type;

        /*
        |--------------------------------------------------------------------------
        | Validate Order Type
        |--------------------------------------------------------------------------
        */

        if (!in_array($type, [
            'dine_in',
            'take_away',
            'home_delivery',
            'table_reservation'
        ])) {

            return back()->with(
                'error',
                'Invalid order type.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Get Cart
        |--------------------------------------------------------------------------
        */

        $cart = session()->get('cart', []);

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

        $summary = app(OrderSummaryService::class)
            ->calculate(
                $cart,
                $type
            );


        /*
        |--------------------------------------------------------------------------
        | PayPal Client
        |--------------------------------------------------------------------------
        */

        $provider = new PayPalClient();

        $provider->setApiCredentials(
            config('paypal')
        );

        $provider->getAccessToken();


        /*
        |--------------------------------------------------------------------------
        | Create Purchase Unit
        |--------------------------------------------------------------------------
        */

        $purchaseUnit = [

            'reference_id' => 'ORDER-' . time(),

            'description' => 'Food Palace Order',

            'amount' => [

                'currency_code' => 'USD',

                'value' => number_format(
                    $summary['total'],
                    2,
                    '.',
                    ''
                ),
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | Create PayPal Order
        |--------------------------------------------------------------------------
        */

        $paypalOrder = [

            'intent' => 'CAPTURE',

            'purchase_units' => [
                $purchaseUnit
            ],

            'application_context' => [

                'brand_name' => 'Food Palace',

                'locale' => 'en-US',

                'user_action' => 'PAY_NOW',

                'return_url' => route(
                    'paypal.success'
                ),

                'cancel_url' => route(
                    'paypal.cancel'
                ),
            ],
        ];


        /*
        |--------------------------------------------------------------------------
        | Send Order To PayPal
        |--------------------------------------------------------------------------
        */

        $response = $provider->createOrder(
            $paypalOrder
        );


        /*
        |--------------------------------------------------------------------------
        | Check PayPal Response
        |--------------------------------------------------------------------------
        */

        if (
            isset($response['id']) &&
            isset($response['status']) &&
            $response['status'] === 'CREATED'
        ) {

            /*
            |--------------------------------------------------------------------------
            | Find Approval URL
            |--------------------------------------------------------------------------
            */

            foreach ($response['links'] as $link) {

                if ($link['rel'] === 'approve') {

                    /*
                    |--------------------------------------------------------------------------
                    | Save PayPal Information In Session
                    |--------------------------------------------------------------------------
                    */

                    session([
                        'paypal_order_type' => $type,
                        'paypal_order_id' => $response['id'],
                    ]);


                    /*
                    |--------------------------------------------------------------------------
                    | Redirect Customer To PayPal
                    |--------------------------------------------------------------------------
                    */

                    return redirect()->away(
                        $link['href']
                    );
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | PayPal Order Creation Failed
        |--------------------------------------------------------------------------
        */

        return back()->with(
            'error',
            'Unable to create PayPal payment.'
        );
    }


    /**
     * PayPal Success / Return URL
     */
    public function success(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Get PayPal Order ID
        |--------------------------------------------------------------------------
        */

        $paypalOrderId = $request->token;

        if (!$paypalOrderId) {

            return redirect()
                ->route('checkout')
                ->with(
                    'error',
                    'PayPal order ID is missing.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | PayPal Client
        |--------------------------------------------------------------------------
        */

        $provider = new PayPalClient();

        $provider->setApiCredentials(
            config('paypal')
        );

        $provider->getAccessToken();


        /*
        |--------------------------------------------------------------------------
        | Capture PayPal Payment
        |--------------------------------------------------------------------------
        */

        $response = $provider->capturePaymentOrder(
            $paypalOrderId
        );


        /*
        |--------------------------------------------------------------------------
        | Check Payment Status
        |--------------------------------------------------------------------------
        */

        if (
            !isset($response['status']) ||
            $response['status'] !== 'COMPLETED'
        ) {

            return redirect()
                ->route('checkout')
                ->with(
                    'error',
                    'PayPal payment was not completed.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Get Cart
        |--------------------------------------------------------------------------
        */

        $cart = session()->get(
            'cart',
            []
        );

        if (empty($cart)) {

            return redirect()
                ->route('home')
                ->with(
                    'error',
                    'Cart is empty.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Get Order Type
        |--------------------------------------------------------------------------
        */

        $type = session()->get(
            'paypal_order_type'
        );

        if (!$type) {

            return redirect()
                ->route('checkout')
                ->with(
                    'error',
                    'Order type is missing.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Calculate Order Summary
        |--------------------------------------------------------------------------
        */

        $summary = app(
            OrderSummaryService::class
        )->calculate(
            $cart,
            $type
        );


        /*
        |--------------------------------------------------------------------------
        | Create Order + Payment + Order Items
        |--------------------------------------------------------------------------
        */

        $order = DB::transaction(
            function () use (
                $cart,
                $summary,
                $type,
                $paypalOrderId
            ) {

                /*
                |--------------------------------------------------------------------------
                | Create Order
                |--------------------------------------------------------------------------
                */

                $order = Order::create([

                    'user_id' => Auth::id(),

                    'order_type' => $type,

                    'payment_method' => 'paypal',

                    'payment_status' => 'paid',

                    'status' => 'confirmed',

                    'subtotal' =>
                        $summary['subtotal'],

                    'discount' =>
                        $summary['discount'],

                    'delivery_fee' =>
                        $summary['deliveryFee'],

                    'service_charge' =>
                        $summary['serviceCharge'],

                    'tax' =>
                        $summary['tax'],

                    'total' =>
                        $summary['total'],
                ]);


                /*
                |--------------------------------------------------------------------------
                | Create Payment
                |--------------------------------------------------------------------------
                */

                Payment::create([

                    'order_id' =>
                        $order->id,

                    'payment_method' =>
                        'paypal',

                    'transaction_id' =>
                        $paypalOrderId,

                    'amount' =>
                        $summary['total'],

                    'currency' =>
                        'USD',

                    'status' =>
                        'paid',

                    'paid_at' =>
                        now(),
                ]);


                /*
                |--------------------------------------------------------------------------
                | Create Order Items
                |--------------------------------------------------------------------------
                */

                foreach ($cart as $item) {

                    $order->items()->create([

                        'menu_item_id' =>
                            $item['menu_item_id'],

                        'name' =>
                            $item['name'],

                        'price' =>
                            $item['price'],

                        'quantity' =>
                            $item['qty'],

                        'total' =>
                            $item['price'] *
                            $item['qty'],
                    ]);
                }


                /*
                |--------------------------------------------------------------------------
                | Return Order
                |--------------------------------------------------------------------------
                */

                return $order;
            }
        );


        /*
        |--------------------------------------------------------------------------
        | Clear Session
        |--------------------------------------------------------------------------
        */

        session()->forget('cart');

        session()->forget(
            'order_type'
        );

        session()->forget(
            'paypal_order_type'
        );

        session()->forget(
            'paypal_order_id'
        );


        /*
        |--------------------------------------------------------------------------
        | Success Page
        |--------------------------------------------------------------------------
        */

        return view(
            'paypal.success',
            [
                'order' => $order,

                'paypalOrderId' =>
                    $paypalOrderId,
            ]
        );
    }


    /**
     * PayPal Cancel
     */
    public function cancel()
    {
        return view(
            'paypal.cancel'
        );
    }
}