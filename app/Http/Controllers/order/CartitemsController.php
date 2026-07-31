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

        return redirect()->route('cartitems',[
                'id'=>$id
            ]);
        }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {

            unset($cart[$id]);

            session()->put('cart', $cart);
        }


    
    // $product = MenuItem::with('category')->findOrFail($id);

    // $relatedProducts = MenuItem::where('category_id', $product->category_id)
    //     ->where('id', '!=', $product->id)
    //     ->where('status', 1)
    //     ->take(4)
    //     ->get();

    // $menuItems = MenuItem::where('status', 1)->get();

    

        return response()->json([
            'success' => true,
            'cart_html' => view('order.cart-items', compact('cart'))->render(),
            'cart_count' => count($cart)
        ]);
    }

}