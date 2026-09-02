<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Services\SmsService;


class OrderdetailsController extends Controller
{
    
    public function list(Request $request)
    {
        $query = Order::with(['user', 'payment']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                ->orWhere('customer_name', 'like', "%{$search}%")
                ->orWhere('phone_number', 'like', "%{$search}%");
            });
        }

        // Filter by Order Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by Order Type
        if ($request->filled('order_type')) {
            $query->where('order_type', $request->order_type);
        }

        // Filter by Payment Status
        if ($request->filled('payment_status')) {
            $query->whereHas('payment', function ($q) use ($request) {
                $q->where('status', $request->payment_status);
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

            

        return view('dashboard.orders.list', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'confirmedOrders',
            'preparingOrders',
            'completedOrders',
            'cancelledOrders'
        ));
    }

    public function show(Order $order)
    {
        $order->load(['payment', 'items.menuItem', 'user']);

        return view('dashboard.orders.show', compact('order'));
    }

    // public function updateStatus(Request $request, Order $order)
    // {
    //     $validated = $request->validate([
    //         'status' => [
    //             'required',
    //             Rule::in([
    //                 'pending',
    //                 'processing',
    //                 'preparing',
    //                 'ready',
    //                 'completed',
    //                 'cancelled',
    //             ]),
    //         ],
    //     ]);

    //     $order->update([
    //         'status' => $validated['status'],
    //     ]);

    //     return redirect()
    //         ->route('admin.orders.show', $order->id)
    //         ->with('success', 'Order status updated successfully.');
    // }
    // public function updateStatus(Request $request, Order $order)
    // {
    //     $validated = $request->validate([
    //         'status' => [
    //             'required',
    //             Rule::in([
    //                 'pending',
    //                 'confirmed',
    //                 'preparing',
    //                 'completed',
    //                 'cancelled',
    //             ]),
    //         ],
    //     ]);

    //     $order->update([
    //         'status' => $validated['status'],
    //     ]);

    //     return redirect()
    //         ->route('admin.orders.show', $order->id)
    //         ->with('success', 'Order status updated successfully.');
    // }

    public function updateStatus(Request $request, Order $order)
    {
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

        $oldStatus = $order->status;

        $order->update([
            'status' => $validated['status'],
        ]);

        // Send SMS only when the status actually changes.
        if (
            $oldStatus !== $order->status &&
            !empty($order->phone_number)
        ) {
            try {
                $message = match ($order->status) {

                    'confirmed' =>
                        "Food Palace: Your order #{$order->id} has been confirmed.",

                    'preparing' =>
                        "Food Palace: Your order #{$order->id} is now being prepared.",

                    'completed' =>
                        "Food Palace: Your order #{$order->id} has been completed. Thank you!",

                    'cancelled' =>
                        "Food Palace: Your order #{$order->id} has been cancelled.",

                    default => null,
                };

                if ($message) {
                    app(SmsService::class)->send(
                        $order->phone_number,
                        $message
                    );
                }

            } catch (\Throwable $e) {
                \Log::error('Order status SMS failed', [
                    'order_id' => $order->id,
                    'status' => $order->status,
                    'phone' => $order->phone_number,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'Order status updated successfully.');
    }

    // public function verifyPayment(Order $order)
    // {
    //     // Make sure this order is a bank transfer order
    //     if ($order->payment_method !== 'bank_transfer') {
    //         return back()->with(
    //             'error',
    //             'Only bank transfer payments can be verified here.'
    //         );
    //     }

    //     // Make sure payment information exists
    //     if (!$order->payment) {
    //         return back()->with(
    //             'error',
    //             'Payment information not found.'
    //         );
    //     }

    //     // Make sure receipt has been uploaded
    //     if (!$order->payment->receipt) {
    //         return back()->with(
    //             'error',
    //             'Bank transfer receipt has not been uploaded yet.'
    //         );
    //     }

    //     DB::transaction(function () use ($order) {

    //         // Update payment record
    //         $order->payment->update([
    //             'status' => 'paid',
    //             'paid_at' => now(),
    //         ]);

    //         // Update order payment status
    //         $order->update([
    //             'payment_status' => 'paid',
    //         ]);
    //     });

    //     try {
    //         if (!empty($order->phone_number)) {
    //             app(SmsService::class)->send(
    //                 $order->phone_number,
    //                 "Food Palace: Your order #{$order->id} has been received. Total: LKR " .
    //                 number_format($order->total, 2) . "."
    //             );
    //         }
    //     } catch (\Throwable $e) {
    //         \Log::error('Bank transfer confirmation SMS failed', [
    //             'order_id' => $order->id,
    //             'phone' => $order->phone_number,
    //             'error' => $e->getMessage(),
    //         ]);
    //     }

    //     return redirect()
    //         ->route('admin.orders.show', $order->id)
    //         ->with(
    //             'success',
    //             'Bank transfer payment verified successfully.'
    //         );
    // }
    public function verifyPayment(Order $order)
    {
        // Make sure this order is a bank transfer order
        if ($order->payment_method !== 'bank_transfer') {
            return back()->with(
                'error',
                'Only bank transfer payments can be verified here.'
            );
        }

        // Make sure payment information exists
        if (!$order->payment) {
            return back()->with(
                'error',
                'Payment information not found.'
            );
        }

        // Make sure receipt has been uploaded
        if (!$order->payment->receipt) {
            return back()->with(
                'error',
                'Bank transfer receipt has not been uploaded yet.'
            );
        }

        // IMPORTANT:
        // Prevent duplicate verification and duplicate SMS.
        if ($order->payment->status === 'paid') {
            return back()->with(
                'error',
                'This bank transfer payment has already been verified.'
            );
        }

        DB::transaction(function () use ($order) {

            // Update payment record
            $order->payment->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            // Update order payment status
            $order->update([
                'payment_status' => 'paid',
            ]);
        });

        // Send confirmation SMS only after successful verification
        try {
            if (!empty($order->phone_number)) {

                app(SmsService::class)->send(
                    $order->phone_number,
                    "Food Palace: Your order #{$order->id} has been received. Total: LKR " .
                    number_format($order->total, 2) . "."
                );
            }

        } catch (\Throwable $e) {

            \Log::error('Bank transfer confirmation SMS failed', [
                'order_id' => $order->id,
                'phone' => $order->phone_number,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with(
                'success',
                'Bank transfer payment verified successfully.'
            );
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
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

        DB::transaction(function () use ($order, $validated) {

            $paymentStatus = $validated['payment_status'];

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

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success','Payment status updated successfully.');
    }

    public function invoice(Order $order)
    {
        $order->load([
            'payment',
            'items',
            'user',
        ]);

        return view('dashboard.orders.invoice', compact('order'));
    }
}
