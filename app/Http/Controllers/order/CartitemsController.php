<?php

namespace App\Http\Controllers\order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;
use App\Models\SpecialOffer;

class CartitemsController extends Controller
{
        // public function cartitems($id)
        // {
        //     // Current Product
        //     $product = MenuItem::with('category')->findOrFail($id);

        //     // Products in the same category
        //     $relatedProducts = MenuItem::where('category_id', $product->category_id)
        //         ->where('id', '!=', $product->id)
        //         ->where('status', 1)
        //         ->take(4)
        //         ->get();

        //     // All Menu Items (for @foreach($menuItems as $item))
        //     $menuItems = MenuItem::where('status', 1)->get();

            
        //     // Cart Summary
        //     $cart = session()->get('cart', []);

        //     $subtotal = 0;

        //     foreach ($cart as $item) {
        //         $subtotal += $item['price'] * $item['qty'];
        //     }

        //     $deliveryFee = 200;
        //     $serviceCharge = 50;
        //     $tax = 0;

        //     $total = $subtotal + $deliveryFee + $serviceCharge + $tax;

        //     return view('order.cartitems', compact(
        //         'product',
        //         'relatedProducts',
        //         'menuItems',
        //         'cart',          // ← add this

        //         'subtotal',
        //         'deliveryFee',
        //         'serviceCharge',
        //         'tax',
        //         'total'
        //     ));
        // }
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
            $summary = $this->calculateSummary($cart, $type);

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


        // public function add(Request $request, $id)
        //     {
        //         $cart = session()->get('cart', []);

        //         $qty = $request->input('qty', 1);

        //         if (isset($cart[$id])) {

        //             $cart[$id]['qty'] = ($cart[$id]['qty'] ?? 0) + $qty;

        //         } else {

        //             $product = MenuItem::findOrFail($id);

        //             $cart[$id] = [
        //                 'name'  => $product->name,
        //                 'price' => $product->price,
        //                 'qty'   => $qty,
        //                 'image' => $product->image,
        //             ];
        //         }

        //         session()->put('cart', $cart);

        //     return redirect()->route('cartitems',[
        //             'id'=>$id
        //         ]);
        //     }

    //     public function add(Request $request, $id)
    // {
    //     $cart = session()->get('cart', []);

    //     $qty = $request->input('qty', 1);

    //     if (isset($cart[$id])) {
    //         $cart[$id]['qty'] = ($cart[$id]['qty'] ?? 0) + $qty;
    //     } else {
    //         $product = MenuItem::findOrFail($id);

    //         $cart[$id] = [
    //             'name'  => $product->name,
    //             'price' => $product->price,
    //             'qty'   => $qty,
    //             'image' => $product->image,
    //         ];
    //     }

    //     session()->put('cart', $cart);

    //     // ✅ AJAX request-ஆ இருந்தா JSON திருப்பி அனுப்புங்க
    //     if ($request->ajax() || $request->wantsJson()) {

    //         $subtotal = 0;
    //         foreach ($cart as $item) {
    //             $subtotal += $item['price'] * $item['qty'];
    //         }
    //         $deliveryFee = 200;
    //         $serviceCharge = 50;
    //         $total = $subtotal + $deliveryFee + $serviceCharge;

    //         return response()->json([
    //             'success'    => true,
    //             'cart_html'  => view('order.cart-items', compact('cart'))->render(),
    //             'order_summary_html' => view('order.ordersummary', [
    //             'cart' => $cart,
    //             'subtotal' => $subtotal,
    //             'deliveryFee' => $deliveryFee,
    //             'serviceCharge' => $serviceCharge,
    //             'tax' => 0,
    //             'total' => $total,
    //         ])->render(),
    //             'cart_count' => count($cart),
    //             'subtotal'   => $subtotal,
    //             'total'      => $total,
    //         ]);
    //     }

    //     // Normal form submit (product details page) — பழையபடி redirect
    //     return redirect()->route('cartitems', ['id' => $id]);
    // }
        public function add(Request $request, $id)
    {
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

            $cart[$id] = [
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

            $summary = $this->calculateSummary($cart, $type);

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

        private function calculateSummary($cart, $type = null)
    {
        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });

        /*
        |--------------------------------------------------------------------------
        | Discount
        |--------------------------------------------------------------------------
        */

        // $discount = 0;

        // // We will connect your SpecialOffer model here.
        // // For now, keep discount as 0 until the offer logic is added.
        // $discount = 0;

        $discount = 0;

        $specialOffer = SpecialOffer::where('status', 1)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();

        if ($specialOffer) {

            if ($specialOffer->discount_type === 'percentage') {

                $discount = ($subtotal * $specialOffer->discount_value) / 100;

            } elseif ($specialOffer->discount_type === 'fixed') {

                $discount = $specialOffer->discount_value;
            }

            // Prevent discount from exceeding subtotal
            $discount = min($discount, $subtotal);
        }


        /*
        |--------------------------------------------------------------------------
        | Charges
        |--------------------------------------------------------------------------
        */

        // Cart page -> no order type selected
        if (!$type) {

            $deliveryFee = 0;
            $serviceCharge = 0;

        } else {

            $deliveryFee = ($type === 'home_delivery')
                ? 200
                : 0;

            $serviceCharge = in_array($type, [
                'dine_in',
                'table_reservation'
            ])
                ? 50
                : 0;
        }


        /*
        |--------------------------------------------------------------------------
        | Tax
        |--------------------------------------------------------------------------
        */

        $tax = 0;


        /*
        |--------------------------------------------------------------------------
        | Final Total
        |--------------------------------------------------------------------------
        */

        $total = $subtotal
            - $discount
            + $deliveryFee
            + $serviceCharge
            + $tax;


        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'deliveryFee' => $deliveryFee,
            'serviceCharge' => $serviceCharge,
            'tax' => $tax,
            'total' => $total,
        ];
    }

//    public function remove($id)
// {
//     $cart = session()->get('cart', []);

//     if (isset($cart[$id])) {
//         unset($cart[$id]);
//         session()->put('cart', $cart);
//     }

//     return response()->json([
//         'success'    => true,
//         'cart_html'  => view('order.cart-items', compact('cart'))->render(),
//         'cart_count' => count($cart)
//     ]);
// }


// public function remove(Request $request, $id)
// {
//     $cart = session()->get('cart', []);

//     // Item இருந்தா remove பண்ணு
//     if (isset($cart[$id])) {
//         unset($cart[$id]);
//         session()->put('cart', $cart);
//     }

//     // Totals கணக்கிடு
//     $subtotal = 0;
//     foreach ($cart as $item) {
//         $subtotal += $item['price'] * $item['qty'];
//     }

//     $deliveryFee   = 200;
//     $serviceCharge = 50;
//     $total         = $subtotal + $deliveryFee + $serviceCharge;

//     return response()->json([
//         'success'            => true,
//         'cart_html'          => view('order.cart-items', compact('cart'))->render(),
//         'order_summary_html' => view('order.ordersummary', [
//             'cart'          => $cart,
//             'subtotal'      => $subtotal,
//             'deliveryFee'   => $deliveryFee,
//             'serviceCharge' => $serviceCharge,
//             'tax'           => 0,
//             'total'         => $total,
//         ])->render(),
//         'cart_count' => count($cart),
//         'subtotal'   => $subtotal,
//         'total'      => $total,
//     ]);

    
// }
    public function remove(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {

            unset($cart[$id]);

            session()->put('cart', $cart);
        }

        $type = null;

        $summary = $this->calculateSummary($cart, $type);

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


//     public function updateQty(Request $request, $id)
// {
//     $cart = session()->get('cart', []);
//     $qty = (int) $request->input('qty', 1);

//     $deleted = false;

//     if (isset($cart[$id])) {
//         if ($qty < 1) {
//             unset($cart[$id]);
//             $deleted = true;
//         } else {
//             $cart[$id]['qty'] = $qty;
//         }
//         session()->put('cart', $cart);
//     }

//     $subtotal = 0;
//     foreach ($cart as $item) {
//         $subtotal += $item['price'] * $item['qty'];
//     }
//     $deliveryFee = 200;
//     $serviceCharge = 50;
//     $total = $subtotal + $deliveryFee + $serviceCharge;

//     return response()->json([
//         'success'    => true,
//         'deleted'    => $deleted,
//         'qty'        => $cart[$id]['qty'] ?? 0,
//         'item_total' => ($cart[$id]['qty'] ?? 0) * ($cart[$id]['price'] ?? 0),
//         'subtotal'   => $subtotal,
//         'total'      => $total,
//          'cart_count' => count($cart),

//     'order_summary_html' => view('order.ordersummary', [
//         'cart' => $cart,
//         'subtotal' => $subtotal,
//         'deliveryFee' => $deliveryFee,
//         'serviceCharge' => $serviceCharge,
//         'tax' => 0,
//         'total' => $total,
//     ])->render(),
//     ]);
// }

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

        $summary = $this->calculateSummary($cart, $type);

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