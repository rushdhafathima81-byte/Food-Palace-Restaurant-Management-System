<?php

namespace App\Http\Controllers\order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;

class CartitemsController extends Controller
{
    public function cartitems($id)
    {
        // Current Product
        $product = MenuItem::with('category')->findOrFail($id);

        // Products in the same category
        $relatedProducts = MenuItem::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', 1)
            ->take(4)
            ->get();

        // All Menu Items (for @foreach($menuItems as $item))
        $menuItems = MenuItem::where('status', 1)->get();

        
        // Cart Summary
        $cart = session()->get('cart', []);

        $subtotal = 0;

        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }

        $deliveryFee = 200;
        $serviceCharge = 50;
        $tax = 0;

        $total = $subtotal + $deliveryFee + $serviceCharge + $tax;

        return view('order.cartitems', compact(
            'product',
            'relatedProducts',
            'menuItems',
            'cart',          // ← add this

            'subtotal',
            'deliveryFee',
            'serviceCharge',
            'tax',
            'total'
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

    public function add(Request $request, $id)
{
    $cart = session()->get('cart', []);

    $qty = $request->input('qty', 1);

    if (isset($cart[$id])) {
        $cart[$id]['qty'] = ($cart[$id]['qty'] ?? 0) + $qty;
    } else {
        $product = MenuItem::findOrFail($id);

        $cart[$id] = [
            'name'  => $product->name,
            'price' => $product->price,
            'qty'   => $qty,
            'image' => $product->image,
        ];
    }

    session()->put('cart', $cart);

    // ✅ AJAX request-ஆ இருந்தா JSON திருப்பி அனுப்புங்க
    if ($request->ajax() || $request->wantsJson()) {

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['qty'];
        }
        $deliveryFee = 200;
        $serviceCharge = 50;
        $total = $subtotal + $deliveryFee + $serviceCharge;

        return response()->json([
            'success'    => true,
            'cart_html'  => view('order.cart-items', compact('cart'))->render(),
            'order_summary_html' => view('order.ordersummary', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'deliveryFee' => $deliveryFee,
            'serviceCharge' => $serviceCharge,
            'tax' => 0,
            'total' => $total,
        ])->render(),
            'cart_count' => count($cart),
            'subtotal'   => $subtotal,
            'total'      => $total,
        ]);
    }

    // Normal form submit (product details page) — பழையபடி redirect
    return redirect()->route('cartitems', ['id' => $id]);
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


public function remove(Request $request, $id)
{
    $cart = session()->get('cart', []);

    // Item இருந்தா remove பண்ணு
    if (isset($cart[$id])) {
        unset($cart[$id]);
        session()->put('cart', $cart);
    }

    // Totals கணக்கிடு
    $subtotal = 0;
    foreach ($cart as $item) {
        $subtotal += $item['price'] * $item['qty'];
    }

    $deliveryFee   = 200;
    $serviceCharge = 50;
    $total         = $subtotal + $deliveryFee + $serviceCharge;

    return response()->json([
        'success'            => true,
        'cart_html'          => view('order.cart-items', compact('cart'))->render(),
        'order_summary_html' => view('order.ordersummary', [
            'cart'          => $cart,
            'subtotal'      => $subtotal,
            'deliveryFee'   => $deliveryFee,
            'serviceCharge' => $serviceCharge,
            'tax'           => 0,
            'total'         => $total,
        ])->render(),
        'cart_count' => count($cart),
        'subtotal'   => $subtotal,
        'total'      => $total,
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

    $subtotal = 0;
    foreach ($cart as $item) {
        $subtotal += $item['price'] * $item['qty'];
    }
    $deliveryFee = 200;
    $serviceCharge = 50;
    $total = $subtotal + $deliveryFee + $serviceCharge;

    return response()->json([
        'success'    => true,
        'deleted'    => $deleted,
        'qty'        => $cart[$id]['qty'] ?? 0,
        'item_total' => ($cart[$id]['qty'] ?? 0) * ($cart[$id]['price'] ?? 0),
        'subtotal'   => $subtotal,
        'total'      => $total,
         'cart_count' => count($cart),

    'order_summary_html' => view('order.ordersummary', [
        'cart' => $cart,
        'subtotal' => $subtotal,
        'deliveryFee' => $deliveryFee,
        'serviceCharge' => $serviceCharge,
        'tax' => 0,
        'total' => $total,
    ])->render(),
    ]);
}


}