<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;

class OrderItemsdetailsController extends Controller
{
    public function list()
    {
        $orderItems = OrderItem::with(['order', 'menuItem'])
            ->latest()
            ->paginate(10);

        return view('dashboard.orderitems.list', compact('orderItems'));
    }
}