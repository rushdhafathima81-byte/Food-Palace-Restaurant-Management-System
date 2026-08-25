<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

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
}