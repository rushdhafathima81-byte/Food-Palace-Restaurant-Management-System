<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;
use App\Models\QrSession;
use App\Models\QrOrder;
use App\Models\QrOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QrOrderController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | QR CHECK IN
    |--------------------------------------------------------------------------
    */

    public function checkIn(RestaurantTable $table)
    {
        // Check whether this table already has an active QR session
        $session = QrSession::where('table_id', $table->id)
            ->where('status', 'active')
            ->first();

        // Create new session if there is no active session
        if (!$session) {

            $session = QrSession::create([
                'table_id' => $table->id,
                'session_token' => Str::uuid(),
                'status' => 'active',
                'started_at' => now(),
            ]);

            $table->update([
                'status' => 'occupied',
            ]);
        }

        // Save session ID in browser session
        session([
            'qr_session_id' => $session->id,
        ]);

        return redirect()->route('menu');
    }


    /*
    |--------------------------------------------------------------------------
    | PLACE QR ORDER
    |--------------------------------------------------------------------------
    */

    public function placeOrder(Request $request)
    {
        $sessionId = session('qr_session_id');

        if (!$sessionId) {
            return redirect()
                ->route('menu')
                ->with('error', 'Please scan the table QR code first.');
        }

        $session = QrSession::where('id', $sessionId)
            ->where('status', 'active')
            ->first();

        if (!$session) {
            return redirect()
                ->route('menu')
                ->with('error', 'Dining session is not active.');
        }

        /*
        |--------------------------------------------------------------------------
        | Example cart structure
        |--------------------------------------------------------------------------
        |
        | We assume cart is stored in Laravel session:
        |
        | cart = [
        |     product_id => [
        |         'quantity' => 2,
        |         'price' => 500
        |     ]
        | ]
        |
        */

        $cart = session('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Your cart is empty.');
        }

        DB::transaction(function () use ($cart, $session) {

            $total = 0;

            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            // Create QR order
            $order = QrOrder::create([
                'qr_session_id' => $session->id,
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            // Create QR order items
            foreach ($cart as $productId => $item) {

                QrOrderItem::create([
                    'qr_order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }
        });

        // Clear cart after successful order
        session()->forget('cart');

        return redirect()
            ->route('menu')
            ->with('success', 'Order placed successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | FINISH & PAY
    |--------------------------------------------------------------------------
    */

    // public function finish()
    // {
    //     $sessionId = session('qr_session_id');

    //     if (!$sessionId) {
    //         return redirect()->route('menu');
    //     }

    //     $session = QrSession::with([
    //         'table',
    //         'orders.items.product'
    //     ])->find($sessionId);

    //     if (!$session) {
    //         return redirect()
    //             ->route('menu')
    //             ->with('error', 'Dining session not found.');
    //     }

    //     $total = $session->orders->sum('total_amount');

    //     if ($total <= 0) {
    //         return redirect()
    //             ->route('menu')
    //             ->with('error', 'No orders found.');
    //     }

    //     $session->update([
    //         'status' => 'payment_pending',
    //     ]);

    //     return view('qr.final-bill', compact(
    //         'session',
    //         'total'
    //     ));
    // }

    public function finish()
{
    $sessionId = session('qr_session_id');

    if (!$sessionId) {

        return redirect()
            ->route('menu')
            ->with('error', 'No active dining session.');
    }

    $session = QrSession::with([
        'table',
        'orders.items.product'
    ])->findOrFail($sessionId);

    // ALL orders total
    $total = $session->orders->sum('total_amount');

    if ($total <= 0) {

        return redirect()
            ->route('menu')
            ->with('error', 'No orders found.');
    }

    return view(
        'qr.final-bill',
        compact('session', 'total')
    );
}


public function cashPayment()
{
    $sessionId = session('qr_session_id');

    $session = QrSession::findOrFail($sessionId);

    $total = $session->orders->sum('total_amount');

    $payment = Payment::create([
        'qr_session_id' => $session->id,
        'amount' => $total,
        'method' => 'cash',
        'status' => 'pending',
    ]);

    return view(
        'qr.cash-pending',
        compact('session', 'total')
    );
}


}