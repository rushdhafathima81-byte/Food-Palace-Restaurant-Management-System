<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderdetailsController extends Controller
{
    public function list()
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

        $orders = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.orders.list', compact('orders'));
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

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.orders.show', $order->id)
            ->with('success', 'Order status updated successfully.');
    }
}
