<?php

namespace App\Http\Controllers\order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class BankTransferController extends Controller
{
    public function uploadReceipt(Request $request, Order $order)
    {
        $request->validate([
            'receipt' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Make sure this order belongs to the logged-in user
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Make sure this is a bank transfer payment
        if ($order->payment_method !== 'bank_transfer') {
            return back()->with('error', 'This order is not a bank transfer order.');
        }

        if (!$order->payment) {
            return back()->with('error', 'Payment information not found.');
        }

        $file = $request->file('receipt');

        $filename = time() . '_' . $order->id . '.' . $file->getClientOriginalExtension();

        $file->storeAs(
            'payment-receipts',
            $filename,
            'public'
        );

        $order->payment->update([
            'receipt' => $filename,
        ]);

        return back()->with(
            'success',
            'Bank transfer receipt uploaded successfully.'
        );
    }
}