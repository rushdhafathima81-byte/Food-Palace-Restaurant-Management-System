<?php

namespace App\Services;

use App\Models\SpecialOffer;

class OrderSummaryService
{
    public function calculate($cart, $type = null)
    {
        /*
        |--------------------------------------------------------------------------
        | Subtotal
        |--------------------------------------------------------------------------
        */

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });


        /*
        |--------------------------------------------------------------------------
        | Discount
        |--------------------------------------------------------------------------
        */

        $discount = 0;

        $specialOffer = SpecialOffer::where('status', 1)
            ->whereDate('start_date', '<=', now())
            ->whereDate('end_date', '>=', now())
            ->first();

        if ($specialOffer) {

            if ($specialOffer->discount_type === 'percentage') {

                $discount =
                    ($subtotal * $specialOffer->discount_value) / 100;

            } elseif ($specialOffer->discount_type === 'fixed') {

                $discount = $specialOffer->discount_value;
            }

            $discount = min($discount, $subtotal);
        }


        /*
        |--------------------------------------------------------------------------
        | Delivery Fee
        |--------------------------------------------------------------------------
        */

        $deliveryFee = ($type === 'home_delivery')
            ? 200
            : 0;


        /*
        |--------------------------------------------------------------------------
        | Service Charge
        |--------------------------------------------------------------------------
        */

        $serviceCharge = in_array($type, [
            'dine_in',
            'table_reservation'
        ])
            ? 50
            : 0;


        /*
        |--------------------------------------------------------------------------
        | Tax
        |--------------------------------------------------------------------------
        */

        $tax = 0;


        /*
        |--------------------------------------------------------------------------
        | Total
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
}