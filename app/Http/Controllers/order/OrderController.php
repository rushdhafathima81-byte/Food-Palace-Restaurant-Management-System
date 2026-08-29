<?php

namespace App\Http\Controllers\order;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\Order;
use App\Models\QrTable;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request, OrderService $orderService)
    {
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
        | Cash on Delivery
        |--------------------------------------------------------------------------
        */

        if ($paymentMethod === 'cash_on_delivery') {

            $cart = session()->get('cart', []);

            if (empty($cart)) {
                return back()->with(
                    'error',
                    'Your cart is empty.'
                );
            }

            $summary = $orderSummaryService->calculate($cart, $type);

            $tableNumber = session('active_dining_session');

            $order = Order::create([
                'user_id' => auth()->id(), // guest ah irundha null
                'order_type' => $type,
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
                'status' => 'pending',
                'subtotal' => $summary['subtotal'],
                'total' => $summary['total'],
                'notes' => $tableNumber
                    ? 'QR Table Session: ' . $tableNumber
                    : null,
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

            // Dine-in QR order na, table-a thirumba "available" ku maathunga
            if ($type === 'dine_in' && $tableNumber) {
                QrTable::where('table_number', $tableNumber)
                    ->update(['status' => 'available']);

                session()->forget(['active_dining_session', 'order_type']);
            }

            session()->forget('cart');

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
            return back()->with('error', 'Please select a payment gateway.');
        }

        $orderService->storeCheckoutData($request, $type);

        // COD and bank transfer do not need an external gateway redirect.
        if (in_array($paymentMethod, ['cash_on_delivery', 'bank_transfer'], true)) {
            // $order = $orderService->createFromSession(
            //     app(\App\Services\OrderSummaryService::class),
            //     $paymentMethod,
            //     'pending',
            //     'pending',
            //     ['payment_gateway' => $paymentMethod]
            // );
            $order = $orderService->createFromSession(
                app(\App\Services\OrderSummaryService::class),
                $paymentMethod,
                'pending',
                'pending',
                [
                    'payment_gateway' => null,
                ]
            );

            session(['last_order_id' => $order->id]);

            $orderService->clearCheckoutSession();
            session(['last_order_id' => $order->id]);

            return redirect()->route('order.success');
        }

        return match ($paymentMethod) {
            'stripe' => redirect()->route('stripe.checkout'),
            'paypal' => redirect()->route('paypal.checkout'),
            'payhere' => redirect()->route('payhere.checkout'),
            'cybersource' => redirect()->route('cybersource.checkout'),
            default => back()->with('error', 'Invalid payment method.'),
        };
    }
}
