<?php

namespace App\Http\Controllers\order;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItem;

class CartitemsController extends Controller
{
    public function cartitems($id)
    {

        $product = MenuItem::with('category')
                ->findOrFail($id);


        $relatedProducts = MenuItem::where(
                'category_id',
                $product->category_id
            )
            ->where('id','!=',$product->id)
            ->where('status',1)
            ->take(4)
            ->get();


        return view('order.cartitems',   
        compact(
            'product',
            'relatedProducts'
        ));

    }


}
