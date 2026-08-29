<?php

namespace App\Http\Controllers\order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;

use App\Services\OrderSummaryService;


class CartitemsController extends Controller
{
        protected OrderSummaryService $orderSummaryService;

        public function __construct(OrderSummaryService $orderSummaryService)
        {
            $this->orderSummaryService = $orderSummaryService;
        }
        public function cartitems($id)
        {
            // Current Product
            $product = MenuItem::with('category')->findOrFail($id);

            // Related Products
            $relatedProducts = MenuItem::where('category_id', $product->category_id)
                ->where('id', '!=', $product->id)
                ->where('status', 1)
                ->take(4)
                ->get();

            // All Menu Items
            $menuItems = MenuItem::where('status', 1)->get();

            // Cart
            $cart = session()->get('cart', []);

            // No order type selected yet
            $type = null;

            // Calculate summary
            // $summary = $this->calculateSummary($cart, $type);
            $summary = $this->orderSummaryService->calculate($cart, $type);

            return view('order.cartitems', array_merge(
                compact(
                    'product',
                    'relatedProducts',
                    'menuItems',
                    'cart',
                    'type'
                ),
                $summary
            ));
        }


        
        public function add(Request $request, $id)
    {
        // QR table vazhiya vandha customer aa nu check pandrom
        $isDineIn = session('active_dining_session') && session('order_type') === 'dine_in';

        // QR customer illana, login pannirukkanum
        if (!$isDineIn && !auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login first.');
        }

        $cart = session()->get('cart', []);

        $qty = (int) $request->input('qty', 1);

        if ($qty < 1) {
            $qty = 1;
        }

        if (isset($cart[$id])) {

            $cart[$id]['qty'] =
                ($cart[$id]['qty'] ?? 0) + $qty;

        } else {

            $product = MenuItem::findOrFail($id);

            // $cart[$id] = [
            //     'name' => $product->name,
            //     'price' => $product->price,
            //     'qty' => $qty,
            //     'image' => $product->image,
            // ];
            $cart[$id] = [
                'menu_item_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'qty' => $qty,
                'image' => $product->image,
            ];
        }

        session()->put('cart', $cart);

        /*
        |--------------------------------------------------------------------------
        | AJAX
        |--------------------------------------------------------------------------
        */

        if ($request->ajax() || $request->wantsJson()) {

            $type = null;

            // $summary = $this->calculateSummary($cart, $type);
            $summary = $this->orderSummaryService->calculate($cart, $type);

            return response()->json([

                'success' => true,

                'cart_html' => view(
                    'order.cart-items',
                    compact('cart')
                )->render(),

                'order_summary_html' => view(
                    'order.ordersummary',
                    array_merge(
                        compact('cart', 'type'),
                        $summary
                    )
                )->render(),

                'cart_count' => count($cart),

                'subtotal' => $summary['subtotal'],

                'total' => $summary['total'],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Normal Form Submit
        |--------------------------------------------------------------------------
        */

        return redirect()->route('cartitems', [
            'id' => $id
        ]);
    }
    
    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

            unset($cart[$id]);

            session()->put('cart', $cart);
        }

        $type = null;

        // $summary = $this->calculateSummary($cart, $type);
        $summary = $this->orderSummaryService->calculate($cart, $type);

        return response()->json([

            'success' => true,

            'cart_html' => view(
                'order.cart-items',
                compact('cart')
            )->render(),

            'order_summary_html' => view(
                'order.ordersummary',
                array_merge(
                    compact('cart', 'type'),
                    $summary
                )
            )->render(),

            'cart_count' => count($cart),

            'subtotal' => $summary['subtotal'],

            'total' => $summary['total'],
        ]);
    }




    public function updateQty(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        $qty = (int) $request->input('qty', 1);

        $deleted = false;

        if (isset($cart[$id])) {

            if ($qty < 1) {

                unset($cart[$id]);

                $deleted = true;

            } else {

                $cart[$id]['qty'] = $qty;
            }

            session()->put('cart', $cart);
        }

        $type = null;

        // $summary = $this->calculateSummary($cart, $type);
        $summary = $this->orderSummaryService->calculate($cart, $type);

        $itemQty = $cart[$id]['qty'] ?? 0;

        $itemPrice = $cart[$id]['price'] ?? 0;

        return response()->json([

            'success' => true,

            'deleted' => $deleted,

            'qty' => $itemQty,

            'item_total' => $itemQty * $itemPrice,

            'subtotal' => $summary['subtotal'],

            'total' => $summary['total'],

            'cart_count' => count($cart),

            'order_summary_html' => view(
                'order.ordersummary',
                array_merge(
                    compact('cart', 'type'),
                    $summary
                )
            )->render(),
        ]);
    }


}