<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class OrderdetailsController extends Controller
{
    /**
     * Display orders list.
     */
    public function list(Request $request)
    {
        $query = Order::with([
            'user',
            'payment',
        ]);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere(
                        'customer_name',
                        'like',
                        "%{$search}%"
                    )
                    ->orWhere(
                        'phone_number',
                        'like',
                        "%{$search}%"
                    );
            });
        }

        // Filter by order status
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        // Filter by order type
        if ($request->filled('order_type')) {
            $query->where(
                'order_type',
                $request->order_type
            );
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->whereHas('payment', function ($q) use ($request) {
                $q->where(
                    'status',
                    $request->payment_status
                );
            });
        }
        $totalOrders = Order::count();

        $pendingOrders = Order::where('status', 'pending')->count();

        $confirmedOrders = Order::where('status', 'confirmed')->count();

        $preparingOrders = Order::where('status', 'preparing')->count();

        $completedOrders = Order::where('status', 'completed')->count();

        $cancelledOrders = Order::where('status', 'cancelled')->count();

        $orders = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'dashboard.orders.list',
            compact('orders',
            'totalOrders',
            'pendingOrders',
            'confirmedOrders',
            'preparingOrders',
            'completedOrders',
            'cancelledOrders')
        );
    }


    /**
     * Display order details.
     */
    public function show(Order $order)
    {
        $order->load([
            'payment',
            'items.menuItem',
            'user',
        ]);

        return view(
            'dashboard.orders.show',
            compact('order')
        );
    }


    /**
     * Update order status.
     *
     * Sends SMS only when the status actually changes.
     */
    public function updateStatus(
        Request $request,
        Order $order
    ) {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'confirmed',
                    'preparing',
                    'completed',
                    'cancelled',
                ]),
            ],
        ]);

        // Store old status before updating.
        $oldStatus = $order->status;

        // Update order status.
        $order->update([
            'status' => $validated['status'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Send status SMS
        |--------------------------------------------------------------------------
        |
        | SMS is sent only when the status actually changes.
        |
        */

        if ($oldStatus !== $order->status) {
            try {

                app(SmsService::class)
                    ->sendOrderStatusUpdate(
                        $order,
                        $order->status
                    );

            } catch (\Throwable $e) {

                \Log::error(
                    'Order status SMS failed',
                    [
                        'order_id' => $order->id,
                        'status' => $order->status,
                        'phone' => $order->phone_number,
                        'error' => $e->getMessage(),
                    ]
                );
            }
        }

        return redirect()
            ->route(
                'admin.orders.show',
                $order->id
            )
            ->with(
                'success',
                'Order status updated successfully.'
            );
    }


    /**
     * Verify bank transfer payment.
     *
     * Sends order confirmation SMS only after
     * successful payment verification.
     */
    public function verifyPayment(Order $order)
    {
        /*
        |--------------------------------------------------------------------------
        | Make sure this is a bank transfer order
        |--------------------------------------------------------------------------
        */

        if ($order->payment_method !== 'bank_transfer') {
            return back()->with(
                'error',
                'Only bank transfer payments can be verified here.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Make sure payment exists
        |--------------------------------------------------------------------------
        */

        if (!$order->payment) {
            return back()->with(
                'error',
                'Payment information not found.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Make sure receipt exists
        |--------------------------------------------------------------------------
        */

        if (!$order->payment->receipt) {
            return back()->with(
                'error',
                'Bank transfer receipt has not been uploaded yet.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Prevent duplicate verification
        |--------------------------------------------------------------------------
        |
        | If payment is already paid:
        |
        | - Do not update again
        | - Do not send another SMS
        |
        */

        if ($order->payment->status === 'paid') {
            return back()->with(
                'error',
                'This bank transfer payment has already been verified.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Mark payment as paid
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($order) {

            // Update payment record.
            $order->payment->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            // Update order payment status.
            $order->update([
                'payment_status' => 'paid',
            ]);
        });


        /*
        |--------------------------------------------------------------------------
        | Send order confirmation SMS
        |--------------------------------------------------------------------------
        |
        | SMS is sent only after successful verification.
        |
        */

        try {

            app(SmsService::class)
                ->sendOrderConfirmation($order);

        } catch (\Throwable $e) {

            \Log::error(
                'Bank transfer confirmation SMS failed',
                [
                    'order_id' => $order->id,
                    'phone' => $order->phone_number,
                    'error' => $e->getMessage(),
                ]
            );
        }


        return redirect()
            ->route(
                'admin.orders.show',
                $order->id
            )
            ->with(
                'success',
                'Bank transfer payment verified successfully.'
            );
    }


    /**
     * Manually update payment status.
     *
     * If admin changes payment status to failed,
     * send a payment failed SMS.
     */
    public function updatePaymentStatus(
        Request $request,
        Order $order
    ) {
        $validated = $request->validate([
            'payment_status' => [
                'required',
                'in:pending,paid,failed',
            ],
        ]);

        if (!$order->payment) {
            return back()->with(
                'error',
                'Payment information not found.'
            );
        }

        // Store old payment status.
        $oldPaymentStatus = $order->payment->status;

        $paymentStatus = $validated['payment_status'];

        /*
        |--------------------------------------------------------------------------
        | Update payment and order inside transaction
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $order,
            $paymentStatus
        ) {

            $order->payment->update([
                'status' => $paymentStatus,

                'paid_at' => $paymentStatus === 'paid'
                    ? now()
                    : null,
            ]);

            $order->update([
                'payment_status' => $paymentStatus,
            ]);
        });


        /*
        |--------------------------------------------------------------------------
        | Payment Failed SMS
        |--------------------------------------------------------------------------
        |
        | Send only when the payment status changes TO failed.
        |
        */

        if (
            $oldPaymentStatus !== 'failed' &&
            $paymentStatus === 'failed'
        ) {
            try {

                app(SmsService::class)
                    ->sendPaymentFailed($order);

            } catch (\Throwable $e) {

                \Log::error(
                    'Payment failed SMS failed',
                    [
                        'order_id' => $order->id,
                        'phone' => $order->phone_number,
                        'error' => $e->getMessage(),
                    ]
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Payment Paid SMS
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        | Do NOT send order confirmation SMS here.
        |
        | Bank transfer confirmation is handled by verifyPayment().
        |
        | Other gateways should call sendOrderConfirmation()
        | from their actual successful payment callback.
        |
        */


        return redirect()
            ->route(
                'admin.orders.show',
                $order->id
            )
            ->with(
                'success',
                'Payment status updated successfully.'
            );
    }


    /**
     * Display order invoice.
     */
    public function invoice(Order $order)
    {
        $order->load([
            'payment',
            'items',
            'user',
        ]);

        return view(
            'dashboard.orders.invoice',
            compact('order')
        );
    }
}