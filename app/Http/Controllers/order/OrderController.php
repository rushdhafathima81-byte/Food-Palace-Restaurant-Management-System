<?php

namespace App\Http\Controllers\order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:cash_on_delivery,card,online',
        ]);

        $paymentMethod = $request->payment_method;

        if ($paymentMethod === 'cash_on_delivery') {

            // Save order
            // Payment status = pending

            return redirect()
                ->route('order.success')
                ->with('success', 'Order placed successfully.');
        }

        if ($paymentMethod === 'card') {

            // Stripe card payment will be added here

        }

        if ($paymentMethod === 'online') {

            // Online payment gateway will be added here

        }
    }
}