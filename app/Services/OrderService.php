<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\SmsService;

class OrderService
{
    /**
     * Store checkout data in session.
     */
    public function storeCheckoutData(
        Request $request,
        string $type
    ): void {
        $data = [
            'customer_name' => $request->input('customer_name'),
            'phone_number' => $request->input('phone_number'),
            'email' => $request->input('email'),

            'order_type' => $type,

            'number_of_guests' => $request->input('number_of_guests'),
            'table_number' => $request->input('table_number'),

            'pickup_time' => $request->input('pickup_time'),

            'delivery_address' => $request->input('delivery_address'),

            'delivery_instructions' => $request->input(
                'delivery_instructions'
            ),

            'reservation_date' => $request->input(
                'reservation_date'
            ),

            'reservation_time' => $request->input(
                'reservation_time'
            ),

            'notes' => $request->input('special_request')
                ?? $request->input('notes'),
        ];

        /*
        |--------------------------------------------------------------------------
        | Keep checkout data in session
        |--------------------------------------------------------------------------
        */

        session()->put(
            'pending_order',
            $data
        );

        session()->put(
            'order_type',
            $type
        );
    }


    /**
     * Get pending checkout data.
     */
    public function pendingData(): array
    {
        return session()->get(
            'pending_order',
            []
        );
    }


    /**
     * Create Order + Order Items + Payment.
     */
    public function createFromSession(
        OrderSummaryService $summaryService,
        string $paymentMethod,
        string $paymentStatus = 'pending',
        string $orderStatus = 'pending',
        array $paymentData = []
    ): Order {
        /*
        |--------------------------------------------------------------------------
        | Get Session Data
        |--------------------------------------------------------------------------
        */

        $data = $this->pendingData();

        $type = $data['order_type']
            ?? session()->get('order_type');

        $cart = session()->get(
            'cart',
            []
        );

        /*
        |--------------------------------------------------------------------------
        | Validate Order Type
        |--------------------------------------------------------------------------
        */

        if (! $type) {
            throw new \RuntimeException(
                'Order type is missing.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Cart
        |--------------------------------------------------------------------------
        */

        if (empty($cart)) {
            throw new \RuntimeException(
                'Your cart is empty.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Calculate Summary
        |--------------------------------------------------------------------------
        */

        $summary = $summaryService->calculate(
            $cart,
            $type
        );

        /*
        |--------------------------------------------------------------------------
        | Database Transaction
        |--------------------------------------------------------------------------
        */

        $order = DB::transaction(
            function () use (
                $data,
                $cart,
                $summary,
                $type,
                $paymentMethod,
                $paymentStatus,
                $orderStatus,
                $paymentData
            ) {

                /*
                |--------------------------------------------------------------------------
                | Prevent Duplicate Payment
                |--------------------------------------------------------------------------
                */

                if (
                    ! empty(
                        $paymentData['transaction_id']
                    )
                ) {

                    $existingPayment = Payment::where(
                        'transaction_id',
                        $paymentData['transaction_id']
                    )->first();

                    if ($existingPayment) {
                        return $existingPayment
                            ->order()
                            ->firstOrFail();
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | Create Order
                |--------------------------------------------------------------------------
                |
                | IMPORTANT:
                | PayHere uses payment_method = online
                |
                */

                $order = Order::create([
                    'user_id' => Auth::id(),

                    'customer_name' =>
                        $data['customer_name'] ?? null,

                    'phone_number' =>
                        $data['phone_number'] ?? null,

                    'order_type' => $type,

                    'payment_method' =>
                        $paymentData['payment_method']
                        ?? $paymentMethod,

                    'payment_status' =>
                        $paymentStatus,

                    'status' =>
                        $orderStatus,

                    'number_of_guests' =>
                        $data['number_of_guests'] ?? null,

                    'table_number' =>
                        $data['table_number'] ?? null,

                    'pickup_time' =>
                        $data['pickup_time'] ?? null,

                    'delivery_address' =>
                        $data['delivery_address'] ?? null,

                    'delivery_instructions' =>
                        $data['delivery_instructions'] ?? null,

                    'reservation_date' =>
                        $data['reservation_date'] ?? null,

                    'reservation_time' =>
                        $data['reservation_time'] ?? null,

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

                    'notes' =>
                        $data['notes'] ?? null,
                ]);


                /*
                |--------------------------------------------------------------------------
                | Create Order Items
                |--------------------------------------------------------------------------
                */

                foreach (
                    $cart as $cartKey => $item
                ) {

                    /*
                    | New cart structure:
                    | menu_item_id
                    |
                    | Old cart structure:
                    | array key = menu item ID
                    */

                    $menuItemId =
                        $item['menu_item_id']
                        ?? $cartKey;


                    if (! $menuItemId) {
                        throw new \RuntimeException(
                            'Cart item is missing menu_item_id.'
                        );
                    }


                    $order->items()->create([
                        'menu_item_id' =>
                            (int) $menuItemId,

                        'name' =>
                            $item['name'],

                        'price' =>
                            $item['price'],

                        'quantity' =>
                            $item['qty'],

                        'total' =>
                            $item['price']
                            * $item['qty'],
                    ]);
                }


                /*
                |--------------------------------------------------------------------------
                | Create Payment
                |--------------------------------------------------------------------------
                |
                | PayHere:
                |
                | payment_method = online
                | payment_gateway = payhere
                |
                */

                Payment::create([
                    'order_id' =>
                        $order->id,

                    'payment_method' =>
                        $paymentData['payment_method']
                        ?? $paymentMethod,

                    'payment_gateway' =>
                        $paymentData['payment_gateway']
                        ?? $paymentMethod,

                    'transaction_id' =>
                        $paymentData['transaction_id']
                        ?? null,

                    'receipt' =>
                        $paymentData['receipt']
                        ?? null,

                    'amount' =>
                        $summary['total'],

                    'currency' =>
                        $paymentData['currency']
                        ?? 'LKR',

                    'status' =>
                        $paymentStatus,

                    'paid_at' =>
                        $paymentStatus === 'paid'
                            ? now()
                            : null,
                ]);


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
        | Send Order Confirmation SMS
        |--------------------------------------------------------------------------
        */

        // SMS sending can be enabled when required.
        //
        // if (!empty($order->phone_number)) {
        //     try {
        //         app(SmsService::class)->send(
        //             $order->phone_number,
        //             "Food Palace: Your order #{$order->id} has been received. Total: LKR "
        //             . number_format($order->total, 2) . "."
        //         );
        //     } catch (\Throwable $e) {
        //         \Log::error('Order confirmation SMS failed', [
        //             'order_id' => $order->id,
        //             'phone' => $order->phone_number,
        //             'error' => $e->getMessage(),
        //         ]);
        //     }
        // }

        return $order;
    }


    /**
     * Clear checkout session.
     */
    public function clearCheckoutSession(): void
    {
        session()->forget([
            'cart',
            'order_type',
            'pending_order',
            'paypal_order_id',
            'paypal_order_type',
        ]);
    }
}

