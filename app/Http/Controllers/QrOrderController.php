<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Models\QrTable;
use App\Models\QrSession;
use App\Models\QrOrder;
use App\Models\QrOrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Stripe\StripeClient;

class QrOrderController extends Controller
{
    public function checkIn($tableNumber)
    {
        $table = QrTable::where('table_number', $tableNumber)->firstOrFail();

        $session = QrSession::where('qr_table_id', $table->id)
            ->where('status', 'active')
            ->latest()
            ->first();

        if (!$session) {
            $session = QrSession::create([
                'qr_table_id'    => $table->id,
                'session_token'  => (string) Str::uuid(),
                'status'         => 'active',
                'total_amount'   => 0,
                'payment_status' => 'unpaid',
                'opened_at'      => now(),
            ]);

            $table->update(['status' => 'occupied']);
        }

        session([
            'qr_session_id' => $session->id,
            'qr_table_number' => $table->table_number,
        ]);

        return redirect()->route('qr.menu');
    }

    private function activeSession(): ?QrSession
    {
        $sessionId = session('qr_session_id');

        if (!$sessionId) {
            return null;
        }

        return QrSession::with('table')
            ->where('id', $sessionId)
            ->where('status', 'active')
            ->first();
    }

  public function menu()
{
    $session = $this->activeSession();

    if (!$session) {
        return redirect()->route('menu');
    }

    // Get existing restaurant menu items
    // status = 1 means available
    $products = MenuItem::with('category')
        ->where('status', 1)
        ->get();

    // Group by category
    $categories = $products->groupBy(function ($product) {
        return $product->category->name ?? 'Other';
    });

    // Current QR cart
    $cart = session('qr_cart', []);

    // Previous orders in this QR session
    $orders = QrOrder::with('items.product')
        ->where('qr_session_id', $session->id)
        ->latest()
        ->get();

    return view('qr.menu', compact(
        'session',
        'categories',
        'cart',
        'orders'
    ));
}
   public function addToCart(Request $request)
{
    $request->validate([
        'product_id' => 'required|integer',
        'qty' => 'required|integer|min:1',
    ]);

    $this->activeSession();

    $product = MenuItem::findOrFail($request->product_id);

    $cart = session('qr_cart', []);

    if (isset($cart[$product->id])) {

        $cart[$product->id]['qty'] += $request->qty;

    } else {

        $cart[$product->id] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
            'qty' => $request->qty,
        ];
    }

    session(['qr_cart' => $cart]);

    return redirect()
        ->route('qr.menu')
        ->with('success', $product->name . ' added to cart.');
}
    public function updateCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'qty'        => 'required|integer|min:0',
        ]);

        $cart = session('qr_cart', []);

        if ($request->qty <= 0) {
            unset($cart[$request->product_id]);
        } elseif (isset($cart[$request->product_id])) {
            $cart[$request->product_id]['qty'] = (int) $request->qty;
        }

        session(['qr_cart' => $cart]);

        return back();
    }

    public function removeFromCart(Request $request)
    {
        $cart = session('qr_cart', []);
        unset($cart[$request->product_id]);
        session(['qr_cart' => $cart]);

        return back();
    }

    public function placeOrder()
    {
        $session = $this->activeSession();

        if (!$session) {
            return redirect()->route('menu')
                ->with('error', 'Your dining session has ended. Please scan the QR code again.');
        }

        $cart = session('qr_cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Please add at least one item before placing an order.');
        }

        DB::transaction(function () use ($cart, $session) {

            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['qty'];
            }

            $order = QrOrder::create([
                'qr_session_id' => $session->id,
                'order_number'  => 'QR-' . now()->format('ymd') . '-' . strtoupper(Str::random(5)),
                'subtotal'      => $subtotal,
                'status'        => 'placed',
            ]);

            foreach ($cart as $item) {
                QrOrderItem::create([
                    'qr_order_id' => $order->id,
                    'product_id'  => $item['product_id'],
                    'quantity'    => $item['qty'],
                    'unit_price'  => $item['price'],
                    'total_price' => $item['price'] * $item['qty'],
                ]);
            }

            $session->increment('total_amount', $subtotal);
        });

        session()->forget('qr_cart');

        return redirect()->route('qr.menu')
            ->with('success', 'Order placed! You can keep ordering, or tap "Finish & Pay" when you\'re done.');
    }

    public function bill()
    {
        $session = $this->activeSession();

        if (!$session) {
            return redirect()->route('menu')
                ->with('error', 'No active dining session found.');
        }

        $session->load(['table', 'orders.items.product']);

        if ($session->total_amount <= 0) {
            return redirect()->route('qr.menu')
                ->with('error', 'You haven\'t ordered anything yet.');
        }

        return view('qr.bill', ['session' => $session]);
    }

    public function payCash()
    {
        $session = $this->activeSession();

        if (!$session || $session->total_amount <= 0) {
            return redirect()->route('qr.menu')->with('error', 'No bill to pay.');
        }

        $session->update([
            'payment_method' => 'cash',
            'payment_status' => 'pending_cash',
            'status'         => 'payment_pending',
        ]);

        return view('qr.cash-pending', ['session' => $session]);
    }

    public function payOnlineStripe()
    {
        $session = $this->activeSession();

        if (!$session || $session->total_amount <= 0) {
            return redirect()->route('qr.menu')->with('error', 'No bill to pay.');
        }

        $stripe = new StripeClient(config('services.stripe.secret'));

        $checkout = $stripe->checkout->sessions->create([
            'line_items' => [[
                'price_data' => [
                    'currency'     => 'lkr',
                    'product_data' => [
                        'name' => 'Table ' . $session->table->table_number . ' — Dine-in Bill',
                    ],
                    'unit_amount' => (int) round($session->total_amount * 100),
                ],
                'quantity' => 1,
            ]],
            'mode'        => 'payment',
            'metadata'    => ['qr_session_id' => $session->id],
            'success_url' => route('qr.pay.stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'  => route('qr.pay.stripe.cancel'),
        ]);

        return redirect()->away($checkout->url);
    }

    public function stripeSuccess(Request $request)
    {
        $stripe = new StripeClient(config('services.stripe.secret'));
        $checkout = $stripe->checkout->sessions->retrieve($request->session_id);

        if ($checkout->payment_status !== 'paid') {
            return redirect()->route('qr.pay.stripe.cancel');
        }

        $session = QrSession::with('table')->findOrFail($checkout->metadata->qr_session_id);

        $this->markSessionPaid($session, 'card');

        return view('qr.paid', ['session' => $session]);
    }

    public function stripeCancel()
    {
        return redirect()->route('qr.bill')
            ->with('error', 'Payment was cancelled. You can try again.');
    }

    public function markSessionPaid(QrSession $session, string $method): void
    {
        $session->update([
            'payment_method' => $method,
            'payment_status' => 'paid',
            'status'         => 'completed',
            'closed_at'      => now(),
        ]);

        $session->table?->update(['status' => 'available']);
    }
}