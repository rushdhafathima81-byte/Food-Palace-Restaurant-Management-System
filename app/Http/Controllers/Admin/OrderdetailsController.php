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
        $orders = Order::with(['payment', 'items'])
            ->latest()
            ->get();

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
