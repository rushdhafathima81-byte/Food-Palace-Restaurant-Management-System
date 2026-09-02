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
    public function storeCheckoutData(Request $request, string $type): void
    {
        $data = [
            'customer_name' => $request->input('customer_name'),
            'phone_number' => $request->input('phone_number'),
            'email' => $request->input('email'),
            'order_type' => $type,
            'number_of_guests' => $request->input('number_of_guests'),
            'table_number' => $request->input('table_number'),
            'pickup_time' => $request->input('pickup_time'),
            'delivery_address' => $request->input('delivery_address'),
            'delivery_instructions' => $request->input('delivery_instructions'),
            'reservation_date' => $request->input('reservation_date'),
            'reservation_time' => $request->input('reservation_time'),
            'notes' => $request->input('special_request') ?? $request->input('notes'),
        ];

        // Keep both keys so the data survives every gateway redirect.
        session()->put('pending_order', $data);
        session()->put('order_type', $type);
    }

    public function pendingData(): array
    {
        return session()->get('pending_order', []);
    }

    public function createFromSession(
        OrderSummaryService $summaryService,
        string $paymentMethod,
        string $paymentStatus = 'pending',
        string $orderStatus = 'pending',
        array $paymentData = []
    ): Order {
        $data = $this->pendingData();
        $type = $data['order_type'] ?? session()->get('order_type');
        $cart = session()->get('cart', []);

        if (!$type) {
            throw new \RuntimeException('Order type is missing.');
        }

        if (empty($cart)) {
            throw new \RuntimeException('Your cart is empty.');
        }

        $summary = $summaryService->calculate($cart, $type);

        // return DB::transaction(function () use (
        $order = DB::transaction(function () use (
            $data,
            $cart,
            $summary,
            $type,
            $paymentMethod,
            $paymentStatus,
            $orderStatus,
            $paymentData
        ) {
            if (!empty($paymentData['transaction_id'])) {
                $existingPayment = Payment::where(
                    'transaction_id',
                    $paymentData['transaction_id']
                )->first();

                if ($existingPayment) {
                    return $existingPayment->order()->firstOrFail();
                }
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $data['customer_name'] ?? null,
                'phone_number' => $data['phone_number'] ?? null,
                'order_type' => $type,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
                'status' => $orderStatus,

                'number_of_guests' => $data['number_of_guests'] ?? null,
                'table_number' => $data['table_number'] ?? null,
                'pickup_time' => $data['pickup_time'] ?? null,
                'delivery_address' => $data['delivery_address'] ?? null,
                'delivery_instructions' => $data['delivery_instructions'] ?? null,
                'reservation_date' => $data['reservation_date'] ?? null,
                'reservation_time' => $data['reservation_time'] ?? null,

                'subtotal' => $summary['subtotal'],
                'discount' => $summary['discount'],
                'delivery_fee' => $summary['deliveryFee'],
                'service_charge' => $summary['serviceCharge'],
                'tax' => $summary['tax'],
                'total' => $summary['total'],
                'notes' => $data['notes'] ?? null,
            ]);

            // foreach ($cart as $item) {
            //     if (!isset($item['menu_item_id'])) {
            //         throw new \RuntimeException(
            //             'Cart item is missing menu_item_id.'
            //         );
            //     }

            //     $order->items()->create([
            //         'menu_item_id' => $item['menu_item_id'],
            //         'name' => $item['name'],
            //         'price' => $item['price'],
            //         'quantity' => $item['qty'],
            //         'total' => $item['price'] * $item['qty'],
            //     ]);
            // }
            foreach ($cart as $cartKey => $item) {

                // New cart structure has menu_item_id.
                // Old cart structure uses the array key as the menu item ID.
                $menuItemId = $item['menu_item_id'] ?? $cartKey;

                if (!$menuItemId) {
                    throw new \RuntimeException(
                        'Cart item is missing menu_item_id.'
                    );
                }

                $order->items()->create([
                    'menu_item_id' => (int) $menuItemId,
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'total' => $item['price'] * $item['qty'],
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => $paymentMethod,
                'payment_gateway' => $paymentData['payment_gateway'] ?? $paymentMethod,
                'transaction_id' => $paymentData['transaction_id'] ?? null,
                'receipt' => $paymentData['receipt'] ?? null,
                'amount' => $summary['total'],
                'currency' => $paymentData['currency'] ?? 'LKR',
                'status' => $paymentStatus,
                'paid_at' => $paymentStatus === 'paid' ? now() : null,
            ]);

            return $order;
        });

        //         // Send order confirmation SMS after the order is successfully created.
        // if (!empty($order->phone_number)) {
        //     try {
        //         app(SmsService::class)->send(
        //             $order->phone_number,
        //             // "Food Palace: Your order #{$order->id} has been received successfully."
        //             "Food Palace: Your order #{$order->id} has been received. Total: LKR " .number_format($order->total, 2) . "."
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
