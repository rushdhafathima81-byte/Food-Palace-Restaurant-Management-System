<?php

namespace App\Http\Controllers\order;
use App\Services\OrderSummaryService;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PaymentGateway; 
use App\Models\MenuItem;
use App\Models\CybersourceSetting;
use App\Models\PayhereSetting;
use App\Models\PaypalSetting;
use App\Models\StripeSetting;

class CheckoutController extends Controller
{
    

    public function checkout(Request $request)
{
    $orderType = $request->type;

    $gateways = PaymentGateway::where('is_enabled', true)->get()->keyBy('slug');

    return view('order.checkout',[
        'orderType' => $orderType,
        'gateways' => $gateways,
    ]);
}

   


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

    $gateways = collect([
    'payhere'     => PayhereSetting::first(),
    'stripe'      => StripeSetting::first(),
    'paypal'      => PaypalSetting::first(),
    'cybersource' => CybersourceSetting::first(),
])->filter(fn ($setting) => $setting && $setting->isReadyToShow());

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