<?php

namespace App\Http\Controllers\order;

use App\Http\Controllers\Controller;
use App\Services\CyberSourceService;
use App\Services\OrderSummaryService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CyberSourceController extends Controller
{
    public function checkout(
        Request $request,
        OrderSummaryService $orderSummaryService,
        OrderService $orderService
    ) {
        $user = Auth::user();

        $pending = $orderService->pendingData();
        $type = $pending['order_type'] ?? $request->type;

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->back()
                ->with('error', 'Your cart is empty.');
        }

        $summary = $orderSummaryService->calculate(
            $cart,
            $type
        );

        $params = [
            'access_key' => config('services.cybersource.access_key'),
            'profile_id' => config('services.cybersource.profile_id'),

            'transaction_uuid' => (string) Str::uuid(),

            'signed_field_names' =>
                'access_key,profile_id,transaction_uuid,signed_field_names,' .
                'unsigned_field_names,signed_date_time,locale,transaction_type,' .
                'reference_number,amount,currency,payment_method,' .
                'bill_to_forename,bill_to_surname,bill_to_address_line1,' .
                'bill_to_address_city,bill_to_address_state,bill_to_address_country,' .
                'bill_to_address_postal_code,bill_to_email',

            'unsigned_field_names' => '',

            'signed_date_time' => gmdate('Y-m-d\TH:i:s\Z'),

            'locale' => 'en',

            'transaction_type' => 'sale',

            'reference_number' => 'ORDER-' . time(),

            'amount' => number_format(
                $summary['total'],
                2,
                '.',
                ''
            ),

            'currency' => 'LKR',

            'payment_method' => 'card',

            'bill_to_forename' => $user->firstname ?? '',

            'bill_to_surname' => $user->lastname ?? '',

            'bill_to_address_line1' => '',
            'bill_to_address_city' => '',
            'bill_to_address_state' => '',
            'bill_to_address_country' => 'LK',
            'bill_to_address_postal_code' => '',

            'bill_to_email' => $user->email,
        ];

        // Save the complete checkout information as a pending order before
        // redirecting to CyberSource. A CyberSource callback/notification can
        // later update this pending payment to paid.
        $orderService->createFromSession(
            $orderSummaryService,
            'cybersource',
            'pending',
            'pending',
            [
                'payment_gateway' => 'cybersource',
                'transaction_id' => $params['reference_number'],
                'currency' => 'LKR',
            ]
        );

        $signature = CyberSourceService::sign($params);

        return view('cybersource.checkout', [
            'params' => $params,
            'signature' => $signature,
        ]);
    }
}