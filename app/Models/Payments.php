<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    protected $fillable = [
        'order_id',
        
        'order_type',
        'payment_method',
        'payment_status',
        'status',
        'subtotal',
        'discount',
        'delivery_fee',
        'service_charge',
        'tax',
        'total',
        'notes',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}