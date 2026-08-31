<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderitemsdetailsController extends Controller
{
    // public function list()
    // {
    //     $orderItems = OrderItem::with(['order', 'menuItem'])
    //         ->latest()
    //         ->paginate(10);

    //     return view('dashboard.ordersitems.list', compact('orderItems'));
    // }

    public function list(Request $request)
    {
        $query = OrderItem::with(['order', 'menuItem']);

        // Search
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                // Search Order ID
                $q->where('order_id', 'like', "%{$search}%")

                    // Search Menu Item
                    ->orWhere('name', 'like', "%{$search}%")

                    // Search Customer Name
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where(
                            'customer_name',
                            'like',
                            "%{$search}%"
                        );
                    });
            });
        }

        // Filter by Order Type
        if ($request->filled('order_type')) {

            $query->whereHas('order', function ($q) use ($request) {
                $q->where('order_type', $request->order_type);
            });
        }

        // Filter by Order Status
        if ($request->filled('status')) {

            $query->whereHas('order', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        // Filter by Payment Status
        if ($request->filled('payment_status')) {

            $query->whereHas('order', function ($q) use ($request) {
                $q->where('payment_status', $request->payment_status);
            });
        }

        $orderItems = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();


        return view('dashboard.orderitems.list', compact('orderItems'));

        );

    }
}