<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QrOrder;
use Illuminate\Http\Request;

class QrOrderHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = QrOrder::with([
            'session.table',
            'items.product',
        ]);

        // SEARCH: Order Number / Table Number
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('order_number', 'like', "%{$search}%")

                  ->orWhereHas('session.table', function ($tableQuery) use ($search) {

                      $tableQuery->where(
                          'table_number',
                          'like',
                          "%{$search}%"
                      );

                  });

            });
        }

        // ORDER STATUS FILTER
        if ($request->filled('order_status')) {

            $query->where(
                'status',
                $request->order_status
            );
        }

        // PAYMENT METHOD FILTER
        if ($request->filled('payment_method')) {

            $paymentMethod = $request->payment_method;

            $query->where(function ($q) use ($paymentMethod) {

                $q->where('payment_method', $paymentMethod)

                  ->orWhereHas('session', function ($sessionQuery) use ($paymentMethod) {

                      $sessionQuery->where(
                          'payment_method',
                          $paymentMethod
                      );

                  });

            });
        }

        // PAYMENT STATUS FILTER
        if ($request->filled('payment_status')) {

            $paymentStatus = $request->payment_status;

            $query->where(function ($q) use ($paymentStatus) {

                $q->where('payment_status', $paymentStatus)

                  ->orWhereHas('session', function ($sessionQuery) use ($paymentStatus) {

                      $sessionQuery->where(
                          'payment_status',
                          $paymentStatus
                      );

                  });

            });
        }

        $orders = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view(
            'dashboard.qr-orders.history',
            compact('orders')
        );
    }

    public function bill(QrOrder $order)
    {
        $order->load([
            'session.table',
            'items.product',
        ]);

        return view(
            'dashboard.qr-orders.bill',
            compact('order')
        );
    }
}