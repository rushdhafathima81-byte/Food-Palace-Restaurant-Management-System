<?php

namespace App\Http\Controllers\order;
use App\Services\OrderSummaryService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PaymentGateway; 
use App\Models\MenuItem;

class CheckoutController extends Controller
{
    // public function checkout(Request $request)
    // {

    //     $orderType = $request->type;


    //     return view('order.checkout',[
    //         'orderType'=>$orderType,
             
    //     ]);

    // }

    public function checkout(Request $request)
{
    $orderType = $request->type;

    $gateways = PaymentGateway::where('is_enabled', true)->get()->keyBy('slug');

    return view('order.checkout',[
        'orderType' => $orderType,
        'gateways' => $gateways,
    ]);
}

    // public function index(Request $request)
    // {
    //     $type = $request->type;

    //     $user = Auth::user();

    //     $cart = session()->get('cart', []);
    //     $subtotal = collect($cart)->sum(function ($item) {
    //         return $item['price'] * $item['qty'];
    //     });

    //     $deliveryFee = ($type == 'home_delivery') ? 200 : 0;

    //     $serviceCharge = in_array($type, [
    //         'dine_in',
    //         'table_reservation'
    //     ]) ? 50 : 0;

    //     $tax = 0;

    //     $total = $subtotal + $deliveryFee + $serviceCharge + $tax;

    //     $estimatedTime = match($type){

    //         'dine_in' => '20 - 25 Minutes',

    //         'take_away' => '15 - 20 Minutes',

    //         'home_delivery' => '30 - 45 Minutes',

    //         'table_reservation' => 'Reserved',

    //         default => '-'
    //     };

    //     return view('order.checkout', compact(
    //         'type',
    //         'user',
    //         'cart',
    //         'subtotal',
    //         'deliveryFee',
    //         'serviceCharge',
    //         'tax',
    //         'total',
    //         'estimatedTime'
    //     ));
    // }
    // public function index(
    //     Request $request,
    //     OrderSummaryService $orderSummaryService
    // ) {
    //     $type = $request->type;

    //     $user = Auth::user();

    //     $cart = session()->get('cart', []);

    //     $summary = $orderSummaryService->calculate(
    //         $cart,
    //         $type
    //     );

    //     $estimatedTime = match ($type) {

    //         'dine_in' => '20 - 25 Minutes',

    //         'take_away' => '15 - 20 Minutes',

    //         'home_delivery' => '30 - 45 Minutes',

    //         'table_reservation' => 'Reserved',

    //         default => '-',
    //     };

    //     return view('order.checkout', array_merge(

    //         compact(
    //             'type',
    //             'user',
    //             'cart',
    //             'estimatedTime'
    //         ),

    //         $summary
    //     ));
    // }


    public function index(
    Request $request,
    OrderSummaryService $orderSummaryService
) {
    $type = $request->type;

    $user = Auth::user();

    $cart = session()->get('cart', []);

    $summary = $orderSummaryService->calculate(
        $cart,
        $type
    );

    $estimatedTime = match ($type) {
        'dine_in' => '20 - 25 Minutes',
        'take_away' => '15 - 20 Minutes',
        'home_delivery' => '30 - 45 Minutes',
        'table_reservation' => 'Reserved',
        default => '-',
    };

    $gateways = PaymentGateway::where('is_enabled', true)->get()->keyBy('slug');

    return view('order.checkout', array_merge(

        compact(
            'type',
            'user',
            'cart',
            'estimatedTime',
            'gateways'
        ),

        $summary
    ));
}

}