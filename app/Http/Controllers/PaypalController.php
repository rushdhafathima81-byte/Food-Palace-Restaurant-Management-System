
Paypalccontroller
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
     * PayPal Checkout
     *
     * Creates a PayPal order and redirects
     * the customer to the PayPal approval page.
     */
    public function checkout(Request $request)
    {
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
        | PayPal Amount
        |--------------------------------------------------------------------------
        |
        | PayPal is using USD.
        | Make sure your total is already converted to USD.
        |
        */

        $paypalAmount = number_format(
            $summary['total'],
            2,
            '.',
            ''
        );

        /*
        |--------------------------------------------------------------------------
        | Purchase Unit
        |--------------------------------------------------------------------------
        */

        $purchaseUnit = [
            'reference_id' => 'ORDER-' . time(),

            'description' => 'Food Palace Order',

            'amount' => [
                'currency_code' => 'USD',
                'value' => $paypalAmount,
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

                'landing_page' => 'LOGIN',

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
            !isset($response['id']) ||
            !isset($response['status']) ||
            $response['status'] !== 'CREATED'
        ) {
            return back()->with(
                'error',
                'Unable to create PayPal payment.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Save PayPal Information In Session
        |--------------------------------------------------------------------------
        */

        session([
            'paypal_order_id' => $response['id'],

            'paypal_order_type' => $type,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Find PayPal Approval URL
        |--------------------------------------------------------------------------
        */

        $approvalUrl = null;

        if (isset($response['links'])) {

            foreach ($response['links'] as $link) {

                if (
                    isset($link['rel']) &&
                    $link['rel'] === 'approve'
                ) {
                    $approvalUrl = $link['href'];
                    break;
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Approval URL Not Found
        |--------------------------------------------------------------------------
        */

        if (!$approvalUrl) {
            return back()->with(
                'error',
                'PayPal approval URL was not found.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Redirect Customer To PayPal
        |--------------------------------------------------------------------------
        */

        return redirect()->away(
            $approvalUrl
        );
    }

    /**
     * PayPal Success
     *
     * PayPal redirects the customer here
     * after the customer approves the payment.
     */
    public function success(Request $request)
    {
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
        | Security Check
        |--------------------------------------------------------------------------
        */

        $sessionPaypalOrderId = session()->get(
            'paypal_order_id'
        );

        if (
            !$sessionPaypalOrderId ||
            $sessionPaypalOrderId !== $paypalOrderId
        ) {
            return redirect()
                ->route('checkout')
                ->with(
                    'error',
                    'Invalid PayPal order.'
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
                ->route('checkout')
                ->with(
                    'error',
                    'Your cart is empty.'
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
        | Check Capture Status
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
        | Create Order + Payment + Items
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

                    'user_id' =>
                        Auth::id(),

                    'order_type' =>
                        $type,

                    'payment_method' =>
                        'paypal',

                    'payment_status' =>
                        'paid',

                    'status' =>
                        'confirmed',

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

                return $order;
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Clear Session
        |--------------------------------------------------------------------------
        */

        session()->forget([
            'cart',
            'order_type',
            'paypal_order_type',
            'paypal_order_id',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Show Success Page
        |--------------------------------------------------------------------------
        */

        return view(
            'paypal.success',
            [
                'order' => $order,
            ]
        );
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

        return view(
            'paypal.cancel'
        );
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
            'message' =>
                'Capture is handled automatically after PayPal approval.'
        ], 400);
    }
}

























