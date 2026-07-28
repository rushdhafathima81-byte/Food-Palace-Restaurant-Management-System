<?php

namespace App\Http\Controllers\main;

use App\Http\Controllers\Controller;
    use App\Models\MenuItem;

class ProductdetailsController extends Controller
{

    public function productdetails($id)
    {

        $product = MenuItem::with('category')
                ->findOrFail($id);


        $relatedProducts = MenuItem::where(
                'category_id',
                $product->category_id
            )
            ->where('id','!=',$product->id)
            ->where('status',1)
            // ->take(4)
            ->get();


        return view('main.productdetails',   
        compact(
            'product',
            'relatedProducts'
        ));

    }


}

