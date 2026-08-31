<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentdetailsController extends Controller
{
    public function list(Request $request)
    {
        $query = Payment::with('order');

        // Search
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('transaction_id', 'like', "%{$search}%")
                    ->orWhere('payment_method', 'like', "%{$search}%")
                    ->orWhereHas('order', function ($orderQuery) use ($search) {
                        $orderQuery->where('id', 'like', "%{$search}%")
                            ->orWhere('customer_name', 'like', "%{$search}%");
                    });
            });
        }

        // Payment Status
        if ($request->filled('status')) {

            $query->where('status', $request->status);
        }

        // Payment Method
        if ($request->filled('payment_method')) {

            $query->where(
                'payment_method',
                $request->payment_method
            );
        }

        $payments = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'dashboard.payment.list',
            compact('payments')
        );
    }
}